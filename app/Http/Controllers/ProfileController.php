<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use App\Services\GoogleDriveService;
use App\Services\JwtService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the authenticated citizen or user's profile management page.
     */
    public function show(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Jika akun yang login adalah admin, alihkan ke panel profil admin
        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.profile');
        }

        // Cari atau hubungkan data warga milik user
        $warga = $user->warga;
        if (!$warga) {
            $warga = Warga::where('user_id', $user->id_user)->first();
        }

        // Ambil riwayat pengajuan surat lengkap milik pemohon (paginasi 5 per halaman)
        $riwayatSurat = PengajuanSurat::with('warga')
            ->where(function ($q) use ($user, $warga) {
                $q->where('user_id', $user->id_user);
                if ($warga?->id_warga) {
                    $q->orWhere('warga_id', $warga->id_warga);
                }
                if ($warga?->nik) {
                    $q->orWhereHas('warga', fn($w) => $w->where('nik', $warga->nik));
                }
            })
            ->latest('tanggal_pengajuan')
            ->latest('created_at')
            ->paginate(5, ['*'], 'surat_page')
            ->withQueryString()
            ->fragment('riwayat-surat');

        // Ambil riwayat aduan warga lengkap milik pemohon (paginasi 5 per halaman)
        $riwayatPengaduan = Pengaduan::with('warga')
            ->where(function ($q) use ($user, $warga) {
                $q->where('user_id', $user->id_user);
                if ($warga?->id_warga) {
                    $q->orWhere('warga_id', $warga->id_warga);
                }
                if ($warga?->nik) {
                    $q->orWhereHas('warga', fn($w) => $w->where('nik', $warga->nik));
                }
            })
            ->latest('tanggal_pengaduan')
            ->latest('created_at')
            ->paginate(5, ['*'], 'aduan_page')
            ->withQueryString()
            ->fragment('riwayat-pengaduan');

        return view('profile', [
            'user' => $user,
            'warga' => $warga,
            'riwayatSurat' => $riwayatSurat,
            'riwayatPengaduan' => $riwayatPengaduan,
        ]);
    }

    /**
     * Update user account & citizen identity profile matching users and warga tables.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $warga = $user->warga ?? Warga::where('user_id', $user->id_user)->first();
        $wargaId = $warga?->id_warga;

        $emailChanged = $request->input('email') !== $user->email;

        // Aturan validasi
        $validated = $request->validate([
            // Akun User
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id_user . ',id_user'],
            'current_password' => [
                $emailChanged ? 'required' : 'nullable',
                'required_with:password',
                'string',
                'current_password',
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed', $this->strongPasswordRule()],

            // Data Warga
            'nik' => ['required', 'digits:16', 'unique:warga,nik,' . ($wargaId ?? 'NULL') . ',id_warga'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'kewarganegaraan' => ['required', 'in:WNI,WNA'],
            'agama' => ['required', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu'],
            'pekerjaan' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'string', 'max:20'],
            'status_pernikahan' => ['required', 'in:jejaka,perawan,beristri,duda,janda'],
            'binti' => ['nullable', 'string', 'max:150'],
            'nama_istri_suami_terdahulu' => ['nullable', 'string', 'max:150'],

            // Data Ayah
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'nik_ayah' => ['nullable', 'digits:16'],
            'tempat_lahir_ayah' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir_ayah' => ['nullable', 'date'],
            'kewarganegaraan_ayah' => ['nullable', 'in:WNI,WNA'],
            'agama_ayah' => ['nullable', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:100'],
            'alamat_ayah' => ['nullable', 'string', 'max:500'],

            // Data Ibu
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'nik_ibu' => ['nullable', 'digits:16'],
            'tempat_lahir_ibu' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir_ibu' => ['nullable', 'date'],
            'kewarganegaraan_ibu' => ['nullable', 'in:WNI,WNA'],
            'agama_ibu' => ['nullable', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:100'],
            'alamat_ibu' => ['nullable', 'string', 'max:500'],

            // Berkas Dokumen
            'foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'foto_keluarga' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'pas_foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:4096'],
            'foto_akte_kelahiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ], [
            'nik.required' => 'Nomor Induk Kependudukan (NIK) wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar atas nama warga lain.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email ini sudah digunakan akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'current_password.required' => 'Password saat ini wajib diisi untuk mengubah alamat email.',
            'current_password.current_password' => 'Password saat ini tidak sesuai dengan akun Anda.',
            'no_hp.required' => 'Nomor WhatsApp / HP aktif wajib diisi.',
        ]);

        // 1. Update data User
        $userPayload = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $userPayload['password'] = Hash::make($validated['password']);
            $userPayload['remember_token'] = Str::random(60);
        }

        $user->update($userPayload);

        if (! empty($validated['password'])) {
            app(JwtService::class)->invalidateUserTokens((string) $user->id_user);
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id_user)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }
        }

        // 2. Susun data Warga
        $wargaPayload = [
            'user_id' => $user->id_user,
            'nik' => $validated['nik'],
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'kewarganegaraan' => $validated['kewarganegaraan'],
            'pekerjaan' => $validated['pekerjaan'],
            'agama' => $validated['agama'],
            'alamat' => $validated['alamat'],
            'no_hp' => $validated['no_hp'],
            'status_pernikahan' => $validated['status_pernikahan'],
            'binti' => $validated['binti'] ?? null,
            'nama_istri_suami_terdahulu' => $validated['nama_istri_suami_terdahulu'] ?? null,

            // Ayah
            'nama_ayah' => $validated['nama_ayah'] ?? null,
            'nik_ayah' => $validated['nik_ayah'] ?? null,
            'tempat_lahir_ayah' => $validated['tempat_lahir_ayah'] ?? null,
            'tanggal_lahir_ayah' => $validated['tanggal_lahir_ayah'] ?? null,
            'kewarganegaraan_ayah' => $validated['kewarganegaraan_ayah'] ?? 'WNI',
            'agama_ayah' => $validated['agama_ayah'] ?? 'Islam',
            'pekerjaan_ayah' => $validated['pekerjaan_ayah'] ?? null,
            'alamat_ayah' => $validated['alamat_ayah'] ?? null,

            // Ibu
            'nama_ibu' => $validated['nama_ibu'] ?? null,
            'nik_ibu' => $validated['nik_ibu'] ?? null,
            'tempat_lahir_ibu' => $validated['tempat_lahir_ibu'] ?? null,
            'tanggal_lahir_ibu' => $validated['tanggal_lahir_ibu'] ?? null,
            'kewarganegaraan_ibu' => $validated['kewarganegaraan_ibu'] ?? 'WNI',
            'agama_ibu' => $validated['agama_ibu'] ?? 'Islam',
            'pekerjaan_ibu' => $validated['pekerjaan_ibu'] ?? null,
            'alamat_ibu' => $validated['alamat_ibu'] ?? null,
        ];

        // Handle upload berkas dokumen kependudukan (disimpan di disk private 'local')
        if ($request->hasFile('foto_ktp')) {
            $wargaPayload['foto_ktp'] = $request->file('foto_ktp')->store('dokumen_warga', 'local');
        }
        if ($request->hasFile('foto_keluarga')) {
            $wargaPayload['foto_keluarga'] = $request->file('foto_keluarga')->store('dokumen_warga', 'local');
        }
        if ($request->hasFile('pas_foto')) {
            $wargaPayload['pas_foto'] = $request->file('pas_foto')->store('dokumen_warga', 'local');
        }
        if ($request->hasFile('foto_akte_kelahiran')) {
            $wargaPayload['foto_akte_kelahiran'] = $request->file('foto_akte_kelahiran')->store('dokumen_warga', 'local');
        }

        $keepVerified = $warga && $warga->isVerified() && $warga->nik === $validated['nik'];
        $wargaPayload['biodata_lengkap_at'] = now();
        $wargaPayload['status_verifikasi'] = $keepVerified ? 'terverifikasi' : 'menunggu';
        if (! $keepVerified) {
            $wargaPayload['verified_at'] = null;
            $wargaPayload['verified_by'] = null;
            $wargaPayload['catatan_verifikasi'] = null;
        }

        if ($warga) {
            $warga->update($wargaPayload);
        } else {
            $wargaPayload['id_warga'] = 'WRG-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            Warga::create($wargaPayload);
        }

        $message = $keepVerified
            ? 'Data profil akun dan identitas kependudukan warga berhasil disimpan!'
            : 'Biodata berhasil disimpan dan diajukan untuk verifikasi admin. Menu Layanan Surat & Pengaduan akan aktif setelah akun Anda disetujui.';

        return redirect()->route('profile')->with('success', $message);
    }

    /**
     * Update the authenticated citizen's account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password', $this->strongPasswordRule()],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai dengan akun Anda.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ]);

        $jwtService = app(JwtService::class);
        $jwtService->invalidateUserTokens((string) $user->id_user);

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id_user)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        $actor = $user->role === 'admin' ? JwtService::ACTOR_ADMIN : JwtService::ACTOR_WARGA;
        $jwt = $jwtService->issueForUser($user, $actor);
        if ($request->hasSession()) {
            $request->session()->regenerate();
            $request->session()->put([
                'jwt_jti' => $jwt['jti'],
                'jwt_iat_us' => $jwt['iat_us'],
            ]);
        }

        return redirect()->route('profile')
            ->withCookie($jwtService->makeCookie($actor, $jwt['token'], $jwt['ttl_minutes']))
            ->with('success_password', 'Password akun Anda berhasil diperbarui dan sesi perangkat lain telah dicabut!');
    }

    /**
     * Revoke all active JWTs and database sessions on other devices for the authenticated user.
     */
    public function logoutOtherSessions(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'session_password' => ['required', 'string', 'current_password'],
        ], [
            'session_password.required' => 'Masukkan password akun Anda untuk mengonfirmasi pencabutan sesi.',
            'session_password.current_password' => 'Password tidak sesuai dengan akun Anda.',
        ]);

        $jwtService = app(JwtService::class);
        $jwtService->invalidateUserTokens((string) $user->id_user);

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id_user)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        $actor = $user->role === 'admin' ? JwtService::ACTOR_ADMIN : JwtService::ACTOR_WARGA;
        $jwt = $jwtService->issueForUser($user, $actor);
        if ($request->hasSession()) {
            $request->session()->regenerate();
            $request->session()->put([
                'jwt_jti' => $jwt['jti'],
                'jwt_iat_us' => $jwt['iat_us'],
            ]);
        }

        return redirect()->to(route('profile') . '#keamanan')
            ->withCookie($jwtService->makeCookie($actor, $jwt['token'], $jwt['ttl_minutes']))
            ->with('success_password', 'Seluruh sesi login di perangkat lain berhasil dikeluarkan.');
    }

    /**
     * Enforce strong password composition matching registration requirements.
     */
    private function strongPasswordRule(): \Closure
    {
        return static function (string $attribute, mixed $value, \Closure $fail): void {
            $password = (string) $value;
            $hasUppercase = preg_match('/[A-Z]/', $password) === 1;
            $hasLowercase = preg_match('/[a-z]/', $password) === 1;
            $hasNumber = preg_match('/[0-9]/', $password) === 1;
            $hasSymbol = preg_match('/[\p{P}\p{S}]/u', $password) === 1;

            if (! $hasUppercase || ! $hasLowercase || ! $hasNumber || ! $hasSymbol) {
                $fail('Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.');
            }
        };
    }

    /**
     * Upload or replace the authenticated user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto_profil.required' => 'Pilih file foto profil terlebih dahulu.',
            'foto_profil.image' => 'Berkas yang diunggah harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2MB.',
        ]);

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $validated['foto_profil']->store('foto_profil', 'public');
        $user->update(['foto_profil' => $path]);

        return redirect()->route('profile')->with('success', 'Foto profil berhasil diperbarui!');
    }

    /**
     * Remove the authenticated user's profile photo.
     */
    public function deletePhoto(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->update(['foto_profil' => null]);

        return redirect()->route('profile')->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Serve a private citizen identity or letter attachment file to its owner or an admin.
     */
    public function showPrivateFile(Request $request, string $path): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            abort(404);
        }

        $user = Auth::user();
        if (! $user) {
            abort(401);
        }

        if ($user->role !== 'admin') {
            $warga = $user->warga ?? Warga::where('user_id', $user->id_user)->first();
            $ownsWargaDoc = $warga && in_array($cleanPath, array_filter([
                $warga->foto_ktp,
                $warga->foto_keluarga,
                $warga->pas_foto,
                $warga->foto_akte_kelahiran,
            ]), true);

            $ownsSuratAttachment = PengajuanSurat::where('lampiran', $cleanPath)
                ->where(function ($q) use ($user, $warga): void {
                    $q->where('user_id', $user->id_user);
                    if ($warga?->id_warga) {
                        $q->orWhere('warga_id', $warga->id_warga);
                    }
                })
                ->exists();

            if (! $ownsWargaDoc && ! $ownsSuratAttachment) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses berkas ini.');
            }
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($cleanPath)) {
            return response()->file(\Illuminate\Support\Facades\Storage::disk('local')->path($cleanPath));
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
            return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path($cleanPath));
        }

        abort(404);
    }

    /**
     * Redirect the authenticated citizen to Google OAuth consent screen for Google Drive.
     */
    public function connectGoogleDrive(Request $request, GoogleDriveService $driveService): RedirectResponse
    {
        if (! $driveService->isConfigured()) {
            return redirect()->to(route('profile') . '#biodata')
                ->with('error', 'Integrasi Google Drive belum dikonfigurasi oleh pengelola.');
        }

        $state = Str::random(40);
        if ($request->hasSession()) {
            $request->session()->put('google_drive_oauth_state', $state);
        }

        return redirect()->away($driveService->getAuthUrl($state));
    }

    /**
     * Handle Google Drive OAuth2 callback and persist tokens on the user account.
     */
    public function callbackGoogleDrive(Request $request, GoogleDriveService $driveService): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($request->filled('error')) {
            return redirect()->to(route('profile') . '#biodata')
                ->with('error', 'Koneksi Google Drive dibatalkan atau ditolak oleh pengguna.');
        }

        $expectedState = $request->hasSession() ? (string) $request->session()->pull('google_drive_oauth_state', '') : '';
        $receivedState = (string) $request->query('state', '');
        if ($expectedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return redirect()->to(route('profile') . '#biodata')
                ->with('error', 'Permintaan otorisasi Google Drive tidak valid atau kedaluwarsa. Silakan coba lagi.');
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->to(route('profile') . '#biodata')
                ->with('error', 'Kode otorisasi dari Google tidak ditemukan.');
        }

        $result = $driveService->exchangeCode($code);
        if (! ($result['success'] ?? false) || empty($result['access_token'])) {
            return redirect()->to(route('profile') . '#biodata')
                ->with('error', 'Gagal menghubungkan Google Drive: ' . ($result['error'] ?? 'Terjadi kesalahan.'));
        }

        $folderId = $driveService->ensureFolder((string) $result['access_token']);

        $user->update([
            'google_drive_email' => $result['email'] ?? $user->google_drive_email,
            'google_drive_access_token' => (string) $result['access_token'],
            'google_drive_refresh_token' => $result['refresh_token'] ?: $user->google_drive_refresh_token,
            'google_drive_token_expires_at' => now()->addSeconds(max(60, (int) ($result['expires_in'] ?? 3600) - 60)),
            'google_drive_folder_id' => $folderId ?: $user->google_drive_folder_id,
        ]);

        $emailLabel = $result['email'] ? " ({$result['email']})" : '';
        $syncedLetters = $driveService->syncAllApprovedLettersForUser($user);
        $letterNote = $syncedLetters > 0
            ? " {$syncedLetters} surat yang telah disetujui otomatis disimpan ke Google Drive Anda."
            : '';

        return redirect()->to(route('profile') . '#biodata')
            ->with('success', "Akun Google Drive{$emailLabel} berhasil dihubungkan!{$letterNote}");
    }

    /**
     * Back up the citizen's uploaded identity documents and approved letters to their connected Google Drive folder.
     */
    public function syncGoogleDrive(GoogleDriveService $driveService): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $accessToken = $driveService->getValidAccessToken($user);
        if (! $accessToken) {
            return redirect()->to(route('profile') . '#biodata')
                ->with('error', 'Akun Google Drive belum terhubung atau sesi otorisasi telah habis. Silakan hubungkan ulang.');
        }

        $warga = $user->warga ?? Warga::where('user_id', $user->id_user)->first();

        $folderId = $user->google_drive_folder_id ?: $driveService->ensureFolder($accessToken);
        if ($folderId && $folderId !== $user->google_drive_folder_id) {
            $user->update(['google_drive_folder_id' => $folderId]);
        }

        $uploadedCount = 0;
        if ($warga) {
            $docs = [
                'KTP' => $warga->foto_ktp,
                'Kartu_Keluarga' => $warga->foto_keluarga,
                'Pas_Foto' => $warga->pas_foto,
                'Akta_Kelahiran' => $warga->foto_akte_kelahiran,
            ];

            foreach ($docs as $label => $relativePath) {
                if (empty($relativePath)) {
                    continue;
                }

                $disk = Storage::disk('local')->exists($relativePath)
                    ? 'local'
                    : (Storage::disk('public')->exists($relativePath) ? 'public' : null);

                if (! $disk) {
                    continue;
                }

                $fullPath = Storage::disk($disk)->path($relativePath);
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'dat';
                $mime = Storage::disk($disk)->mimeType($relativePath) ?: 'application/octet-stream';
                $fileName = "{$label}_{$warga->nik}.{$ext}";

                $res = $driveService->uploadFile($accessToken, $fullPath, $fileName, $mime, $folderId);
                if ($res['success']) {
                    $uploadedCount++;
                }
            }
        }

        $syncedLetters = $driveService->syncAllApprovedLettersForUser($user);

        if ($uploadedCount === 0 && $syncedLetters === 0) {
            return redirect()->to(route('profile') . '#biodata')
                ->with('warning', 'Belum ada berkas kependudukan atau surat yang disetujui untuk dicadangkan ke Google Drive.');
        }

        $parts = [];
        if ($uploadedCount > 0) {
            $parts[] = "{$uploadedCount} berkas kependudukan";
        }
        if ($syncedLetters > 0) {
            $parts[] = "{$syncedLetters} surat yang telah disetujui";
        }

        return redirect()->to(route('profile') . '#biodata')
            ->with('success', implode(' dan ', $parts) . ' berhasil dicadangkan ke Google Drive Anda!');
    }

    /**
     * Disconnect and revoke the citizen's Google Drive integration.
     */
    public function disconnectGoogleDrive(GoogleDriveService $driveService): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $driveService->revokeAndDisconnect($user);

        return redirect()->to(route('profile') . '#biodata')
            ->with('success', 'Koneksi Google Drive berhasil diputuskan.');
    }
}

