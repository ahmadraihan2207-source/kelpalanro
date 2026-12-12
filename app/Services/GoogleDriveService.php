<?php

namespace App\Services;

use App\Http\Controllers\LayananSuratController;
use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleDriveService
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v2/userinfo';
    private const DRIVE_FILES_URL = 'https://www.googleapis.com/drive/v3/files';
    private const DRIVE_UPLOAD_URL = 'https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart';
    private const REVOKE_URL = 'https://oauth2.googleapis.com/revoke';

    /**
     * Check whether Google Drive OAuth credentials are configured.
     */
    public function isConfigured(): bool
    {
        return $this->clientId() !== '' && $this->clientSecret() !== '';
    }

    /**
     * Resolve the configured OAuth redirect URI.
     */
    public function resolveRedirectUri(): string
    {
        $configured = trim((string) config('services.google_drive.redirect_uri', ''));

        return $configured !== '' ? $configured : route('profile.google_drive.callback');
    }

    /**
     * Build the Google OAuth2 authorization URL for connecting Drive.
     */
    public function getAuthUrl(string $state, ?string $redirectUri = null): string
    {
        $params = [
            'client_id' => $this->clientId(),
            'redirect_uri' => $redirectUri ?: $this->resolveRedirectUri(),
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/drive.file https://www.googleapis.com/auth/userinfo.email',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state,
        ];

        return self::AUTH_URL . '?' . http_build_query($params);
    }

    /**
     * Exchange an OAuth authorization code for tokens and Google account email.
     *
     * @return array{success: bool, access_token?: string, refresh_token?: string|null, expires_in?: int, email?: string|null, error?: string}
     */
    public function exchangeCode(string $code, ?string $redirectUri = null): array
    {
        try {
            $tokenResponse = Http::asForm()->timeout(15)->post(self::TOKEN_URL, [
                'code' => $code,
                'client_id' => $this->clientId(),
                'client_secret' => $this->clientSecret(),
                'redirect_uri' => $redirectUri ?: $this->resolveRedirectUri(),
                'grant_type' => 'authorization_code',
            ]);

            $data = $tokenResponse->json();
            if ($tokenResponse->failed() || empty($data['access_token'])) {
                $err = is_array($data) ? ($data['error_description'] ?? $data['error'] ?? 'Gagal menukar kode otorisasi.') : 'Gagal menghubungi Google.';
                Log::warning('GoogleDriveService token exchange failed', ['error' => $err]);

                return ['success' => false, 'error' => (string) $err];
            }

            $accessToken = (string) $data['access_token'];
            $email = null;

            $userInfoResponse = Http::withToken($accessToken)->timeout(10)->get(self::USERINFO_URL);
            if ($userInfoResponse->successful()) {
                $email = $userInfoResponse->json('email');
            }

            return [
                'success' => true,
                'access_token' => $accessToken,
                'refresh_token' => $data['refresh_token'] ?? null,
                'expires_in' => (int) ($data['expires_in'] ?? 3600),
                'email' => is_string($email) ? $email : null,
            ];
        } catch (\Throwable $e) {
            Log::error('GoogleDriveService exchangeCode exception: ' . $e->getMessage());

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Return a valid access token for the user, refreshing automatically if expired.
     */
    public function getValidAccessToken(User $user): ?string
    {
        if (! $user->google_drive_access_token && ! $user->google_drive_refresh_token) {
            return null;
        }

        $isExpired = ! $user->google_drive_token_expires_at || $user->google_drive_token_expires_at->isPast();
        if (! $isExpired && $user->google_drive_access_token) {
            return $user->google_drive_access_token;
        }

        if (! $user->google_drive_refresh_token) {
            return $user->google_drive_access_token;
        }

        try {
            $response = Http::asForm()->timeout(15)->post(self::TOKEN_URL, [
                'client_id' => $this->clientId(),
                'client_secret' => $this->clientSecret(),
                'refresh_token' => $user->google_drive_refresh_token,
                'grant_type' => 'refresh_token',
            ]);

            $data = $response->json();
            if ($response->successful() && ! empty($data['access_token'])) {
                $user->update([
                    'google_drive_access_token' => (string) $data['access_token'],
                    'google_drive_token_expires_at' => now()->addSeconds(max(60, (int) ($data['expires_in'] ?? 3600) - 60)),
                ]);

                return (string) $data['access_token'];
            }
        } catch (\Throwable $e) {
            Log::error('GoogleDriveService refresh token failed: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Find or create a dedicated backup folder in the user's Google Drive.
     */
    public function ensureFolder(string $accessToken, string $folderName = 'Dokumen Warga Kelurahan Palanro'): ?string
    {
        try {
            $search = Http::withToken($accessToken)->timeout(15)->get(self::DRIVE_FILES_URL, [
                'q' => "mimeType='application/vnd.google-apps.folder' and name='" . addslashes($folderName) . "' and trashed=false",
                'fields' => 'files(id,name)',
                'spaces' => 'drive',
            ]);

            if ($search->successful()) {
                $existingId = $search->json('files.0.id');
                if (is_string($existingId) && $existingId !== '') {
                    return $existingId;
                }
            }

            $create = Http::withToken($accessToken)->timeout(15)->post(self::DRIVE_FILES_URL, [
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
            ]);

            if ($create->successful()) {
                $folderId = $create->json('id');

                return is_string($folderId) ? $folderId : null;
            }
        } catch (\Throwable $e) {
            Log::error('GoogleDriveService ensureFolder exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Upload a local file to the user's Google Drive using multipart upload.
     *
     * @return array{success: bool, file_id?: string, error?: string}
     */
    public function uploadFile(string $accessToken, string $localFilePath, string $fileName, string $mimeType, ?string $folderId = null): array
    {
        if (! is_file($localFilePath)) {
            return ['success' => false, 'error' => 'Berkas lokal tidak ditemukan.'];
        }

        $fileContent = file_get_contents($localFilePath);
        if ($fileContent === false) {
            return ['success' => false, 'error' => 'Gagal membaca berkas lokal.'];
        }

        return $this->uploadContent($accessToken, $fileContent, $fileName, $mimeType, $folderId);
    }

    /**
     * Upload raw string content to the user's Google Drive using multipart upload.
     *
     * @return array{success: bool, file_id?: string, error?: string}
     */
    public function uploadContent(
        string $accessToken,
        string $content,
        string $fileName,
        string $mimeType,
        ?string $folderId = null,
        ?string $targetMimeType = null
    ): array {
        $metadata = ['name' => $fileName];
        if ($folderId) {
            $metadata['parents'] = [$folderId];
        }
        if ($targetMimeType) {
            $metadata['mimeType'] = $targetMimeType;
        }

        $boundary = 'kelpalanro_' . bin2hex(random_bytes(8));
        $body = "--{$boundary}\r\n"
            . "Content-Type: application/json; charset=UTF-8\r\n\r\n"
            . json_encode($metadata, JSON_UNESCAPED_SLASHES) . "\r\n"
            . "--{$boundary}\r\n"
            . "Content-Type: {$mimeType}\r\n\r\n"
            . $content . "\r\n"
            . "--{$boundary}--";

        try {
            $response = Http::withToken($accessToken)
                ->withBody($body, "multipart/related; boundary={$boundary}")
                ->timeout(30)
                ->post(self::DRIVE_UPLOAD_URL);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'file_id' => (string) ($response->json('id') ?? ''),
                ];
            }

            return [
                'success' => false,
                'error' => (string) ($response->json('error.message') ?? 'Gagal mengunggah berkas ke Google Drive.'),
            ];
        } catch (\Throwable $e) {
            Log::error('GoogleDriveService uploadContent exception: ' . $e->getMessage());

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Automatically save an approved letter HTML document to the citizen's connected Google Drive.
     *
     * @return array{synced: bool, connected: bool, file_id?: string, error?: string}
     */
    public function syncApprovedLetter(PengajuanSurat $surat, string $htmlContent, ?User $targetOwner = null): array
    {
        if (! $this->isConfigured()) {
            return ['synced' => false, 'connected' => false];
        }

        $surat->loadMissing(['user', 'warga.user']);
        $owner = $targetOwner ?? ($surat->user ?? $surat->warga?->user);

        if (! $owner || ! $owner->isGoogleDriveConnected()) {
            return ['synced' => false, 'connected' => false];
        }

        $accessToken = $this->getValidAccessToken($owner);
        if (! $accessToken) {
            return [
                'synced' => false,
                'connected' => true,
                'error' => 'Token Google Drive pemohon tidak valid atau sudah kedaluwarsa.',
            ];
        }

        $folderId = $owner->google_drive_folder_id ?: $this->ensureFolder($accessToken);
        if ($folderId && $folderId !== $owner->google_drive_folder_id) {
            $owner->update(['google_drive_folder_id' => $folderId]);
        }

        $jenisSlug = Str::slug($surat->jenis_surat ?: 'surat', '_');
        $pdfFileName = "Surat_{$jenisSlug}_{$surat->id_pengajuan}.pdf";

        $result = $this->convertHtmlToPdfAndUpload($accessToken, $htmlContent, $pdfFileName, $folderId);
        if (! $result['success']) {
            return [
                'synced' => false,
                'connected' => true,
                'error' => $result['error'] ?? 'Gagal mengunggah surat ke Google Drive.',
            ];
        }

        $fileId = (string) ($result['file_id'] ?? '');
        if ($fileId !== '') {
            $surat->update([
                'google_drive_file_id' => $fileId,
                'google_drive_synced_at' => now(),
            ]);
        }

        return [
            'synced' => true,
            'connected' => true,
            'file_id' => $fileId,
        ];
    }

    /**
     * Convert rendered letter HTML to PDF via Google Drive Document conversion and store the final PDF file.
     *
     * @return array{success: bool, file_id?: string, error?: string}
     */
    private function convertHtmlToPdfAndUpload(
        string $accessToken,
        string $htmlContent,
        string $pdfFileName,
        ?string $folderId = null
    ): array {
        $docName = pathinfo($pdfFileName, PATHINFO_FILENAME);

        // 1. Upload HTML and ask Google Drive to convert it into a Google Doc
        $docUpload = $this->uploadContent(
            $accessToken,
            $htmlContent,
            $docName,
            'text/html',
            $folderId,
            'application/vnd.google-apps.document'
        );

        if (! $docUpload['success'] || empty($docUpload['file_id'])) {
            return $docUpload;
        }

        $tempDocId = (string) $docUpload['file_id'];

        try {
            // 2. Export the converted Google Doc as a real PDF binary
            $exportResponse = Http::withToken($accessToken)
                ->timeout(30)
                ->get(self::DRIVE_FILES_URL . '/' . $tempDocId . '/export', [
                    'mimeType' => 'application/pdf',
                ]);

            if ($exportResponse->successful() && $exportResponse->body() !== '') {
                $pdfUpload = $this->uploadContent(
                    $accessToken,
                    $exportResponse->body(),
                    $pdfFileName,
                    'application/pdf',
                    $folderId
                );

                if ($pdfUpload['success'] && ! empty($pdfUpload['file_id'])) {
                    // 3. Remove the temporary Google Doc so only the clean PDF remains
                    Http::withToken($accessToken)->timeout(10)->delete(self::DRIVE_FILES_URL . '/' . $tempDocId);

                    return $pdfUpload;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('GoogleDriveService PDF export fallback to Google Doc: ' . $e->getMessage());
        }

        // Fallback: keep the converted Google Doc (still a real document, never raw HTML)
        return $docUpload;
    }

    /**
     * Automatically sync all approved (selesai) letters belonging to a user that are not yet saved in Google Drive.
     */
    public function syncAllApprovedLettersForUser(User $user): int
    {
        if (! $this->isConfigured() || ! $user->isGoogleDriveConnected()) {
            return 0;
        }

        $warga = $user->warga ?? Warga::where('user_id', $user->id_user)->first();

        $letters = PengajuanSurat::with(['user', 'warga.user'])
            ->where('status', 'selesai')
            ->whereNull('google_drive_file_id')
            ->where(function ($q) use ($user, $warga) {
                $q->where('user_id', $user->id_user);
                if ($warga?->id_warga) {
                    $q->orWhere('warga_id', $warga->id_warga);
                }
                if ($warga?->nik) {
                    $q->orWhereHas('warga', fn ($w) => $w->where('nik', $warga->nik));
                }
            })
            ->get();

        if ($letters->isEmpty()) {
            return 0;
        }

        $letterRenderer = app(LayananSuratController::class);
        $syncedCount = 0;

        foreach ($letters as $surat) {
            try {
                $html = $letterRenderer->renderApprovedLetterHtml($surat);
                $res = $this->syncApprovedLetter($surat, $html, $user);
                if ($res['synced']) {
                    $syncedCount++;
                }
            } catch (\Throwable $e) {
                Log::warning("GoogleDriveService syncAllApprovedLettersForUser failed for {$surat->id_pengajuan}: " . $e->getMessage());
            }
        }

        return $syncedCount;
    }

    /**
     * Revoke Google Drive token and clear connection fields on the user.
     */
    public function revokeAndDisconnect(User $user): void
    {
        $token = $user->google_drive_refresh_token ?: $user->google_drive_access_token;
        if ($token) {
            try {
                Http::asForm()->timeout(10)->post(self::REVOKE_URL, ['token' => $token]);
            } catch (\Throwable $e) {
                Log::warning('GoogleDriveService revoke failed: ' . $e->getMessage());
            }
        }

        $cleared = [
            'google_drive_email' => null,
            'google_drive_access_token' => null,
            'google_drive_refresh_token' => null,
            'google_drive_token_expires_at' => null,
            'google_drive_folder_id' => null,
        ];

        User::whereKey($user->getKey())->update($cleared);
        $user->forceFill($cleared)->syncOriginal();
    }

    private function clientId(): string
    {
        return trim((string) config('services.google_drive.client_id', ''));
    }

    private function clientSecret(): string
    {
        return trim((string) config('services.google_drive.client_secret', ''));
    }
}
