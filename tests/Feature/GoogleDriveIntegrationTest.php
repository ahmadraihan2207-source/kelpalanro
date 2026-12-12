<?php

namespace Tests\Feature;

use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GoogleDriveIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.google_drive.client_id', 'test-client-id');
        Config::set('services.google_drive.client_secret', 'test-client-secret');
        Config::set('services.google_drive.redirect_uri', 'http://127.0.0.1:8000/profil-saya/google-drive/callback');
    }

    private function loginAsWarga(array $attributes = []): User
    {
        $user = User::create(array_merge([
            'id_user' => 'USR-GD-01',
            'nama' => 'Warga Drive',
            'email' => 'warga.drive@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'warga',
        ], $attributes));

        $this->post('/login', [
            'identifier' => $user->email,
            'password' => 'Secret123!',
            'login_type' => 'warga',
        ])->assertRedirect(route('profile'));

        return $user;
    }

    public function test_connect_redirects_to_google_oauth_with_state(): void
    {
        $this->loginAsWarga();

        $response = $this->get(route('profile.google_drive.connect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('https://accounts.google.com/o/oauth2/auth', $location);
        $this->assertStringContainsString('client_id=test-client-id', $location);
        $this->assertNotEmpty(session('google_drive_oauth_state'));
    }

    public function test_callback_stores_encrypted_tokens_and_email(): void
    {
        $user = $this->loginAsWarga();

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
                'refresh_token' => 'fake-refresh-token',
                'expires_in' => 3600,
            ], 200),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'email' => 'warga.drive@gmail.com',
            ], 200),
        ]);

        $response = $this->withSession(['google_drive_oauth_state' => 'valid-state-123'])
            ->get(route('profile.google_drive.callback', [
                'state' => 'valid-state-123',
                'code' => 'auth-code-xyz',
            ]));

        $response->assertRedirect(route('profile') . '#biodata');
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue($user->isGoogleDriveConnected());
        $this->assertSame('warga.drive@gmail.com', $user->google_drive_email);
        $this->assertSame('fake-access-token', $user->google_drive_access_token);
        $this->assertSame('fake-refresh-token', $user->google_drive_refresh_token);
    }

    public function test_sync_uploads_warga_documents_to_google_drive(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('dokumen_warga/ktp_test.jpg', 'fake-ktp-binary');

        $user = $this->loginAsWarga([
            'google_drive_email' => 'warga.drive@gmail.com',
            'google_drive_access_token' => 'fake-access-token',
            'google_drive_refresh_token' => 'fake-refresh-token',
            'google_drive_token_expires_at' => now()->addHour(),
        ]);

        Warga::create([
            'id_warga' => 'WRG-GD-01',
            'user_id' => $user->id_user,
            'nama' => 'Warga Drive',
            'nik' => '7372010101900001',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1990-01-01',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Jl. Palanro',
            'status_pernikahan' => 'jejaka',
            'foto_ktp' => 'dokumen_warga/ktp_test.jpg',
        ]);

        Http::fake([
            'https://www.googleapis.com/drive/v3/files*' => Http::sequence()
                ->push(['files' => []], 200)
                ->push(['id' => 'folder-palanro-123'], 200),
            'https://www.googleapis.com/upload/drive/v3/files*' => Http::response([
                'id' => 'uploaded-file-123',
                'name' => 'KTP_7372010101900001.jpg',
            ], 200),
        ]);

        $response = $this->post(route('profile.google_drive.sync'));

        $response->assertRedirect(route('profile') . '#biodata');
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('folder-palanro-123', $user->google_drive_folder_id);
    }

    public function test_disconnect_revokes_and_clears_google_drive_fields(): void
    {
        $user = $this->loginAsWarga();
        $user->update([
            'google_drive_email' => 'warga.drive@gmail.com',
            'google_drive_access_token' => 'fake-access-token',
            'google_drive_refresh_token' => 'fake-refresh-token',
            'google_drive_token_expires_at' => now()->addHour(),
            'google_drive_folder_id' => 'folder-palanro-123',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/revoke*' => Http::response([], 200),
        ]);

        $response = $this->delete(route('profile.google_drive.disconnect'));

        $response->assertRedirect(route('profile') . '#biodata');
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertFalse($user->isGoogleDriveConnected());
        $this->assertNull($user->google_drive_email);
        $this->assertNull($user->google_drive_access_token);
        $this->assertNull($user->google_drive_refresh_token);
        $this->assertNull($user->google_drive_folder_id);
    }

    public function test_admin_approval_automatically_uploads_letter_to_citizens_google_drive(): void
    {
        $wargaUser = User::create([
            'id_user' => 'USR-GD-WARGA-2',
            'nama' => 'Warga Penerima Surat',
            'email' => 'warga.surat@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'warga',
            'google_drive_email' => 'warga.surat@gmail.com',
            'google_drive_access_token' => 'fake-warga-access-token',
            'google_drive_refresh_token' => 'fake-warga-refresh-token',
            'google_drive_token_expires_at' => now()->addHour(),
            'google_drive_folder_id' => 'folder-palanro-123',
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-GD-02',
            'user_id' => $wargaUser->id_user,
            'nama' => 'Warga Penerima Surat',
            'nik' => '7372010101900099',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1990-01-01',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Jl. Palanro',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $surat = PengajuanSurat::create([
            'id_pengajuan' => 'SRT-20261212-DRV01',
            'warga_id' => $warga->id_warga,
            'user_id' => $wargaUser->id_user,
            'jenis_surat' => 'Surat Keterangan Domisili',
            'keperluan' => 'Persyaratan administrasi bank',
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $admin = User::create([
            'id_user' => 'USR-GD-ADM-1',
            'nama' => 'Admin Kelurahan',
            'email' => 'admin.drive@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'identifier' => $admin->email,
            'password' => 'Secret123!',
            'login_type' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));

        Http::fake([
            'https://www.googleapis.com/upload/drive/v3/files*' => Http::sequence()
                ->push(['id' => 'temp-google-doc-111'], 200)
                ->push(['id' => 'drive-letter-file-999', 'name' => 'Surat_surat_keterangan_domisili_SRT-20261212-DRV01.pdf'], 200),
            'https://www.googleapis.com/drive/v3/files/temp-google-doc-111/export*' => Http::response('%PDF-1.4 fake-pdf-content', 200),
            'https://www.googleapis.com/drive/v3/files/temp-google-doc-111' => Http::response([], 200),
            '*' => Http::response(['status' => false], 200),
        ]);

        $response = $this->post(route('admin.surat.status', $surat->id_pengajuan), [
            'status' => 'selesai',
            'catatan' => 'Surat disetujui.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $surat->refresh();
        $this->assertSame('selesai', $surat->status);
        $this->assertSame('drive-letter-file-999', $surat->google_drive_file_id);
        $this->assertNotNull($surat->google_drive_synced_at);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'https://www.googleapis.com/upload/drive/v3/files')
                && str_contains($request->body(), 'application/vnd.google-apps.document')
                && ! str_contains($request->body(), 'Cetak Dokumen / Simpan PDF');
        });
        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'https://www.googleapis.com/upload/drive/v3/files')
                && str_contains($request->body(), 'application/pdf')
                && str_contains($request->body(), 'Surat_surat_keterangan_domisili_SRT-20261212-DRV01.pdf');
        });

        // Verify citizen profile shows the Google Drive link for the approved letter
        $this->post('/logout');
        $this->post('/login', [
            'identifier' => $wargaUser->email,
            'password' => 'Secret123!',
            'login_type' => 'warga',
        ])->assertRedirect(route('layanan'));

        $profileResponse = $this->get(route('profile'));
        $profileResponse->assertOk();
        $profileResponse->assertSee('https://drive.google.com/file/d/drive-letter-file-999/view');
        $profileResponse->assertSee('Tersimpan di Drive');
    }

    public function test_public_privacy_and_terms_pages_are_accessible(): void
    {
        $this->get(route('privacy'))->assertOk()->assertSee('Kebijakan Privasi');
        $this->get(route('terms'))->assertOk()->assertSee('Syarat dan Ketentuan Layanan');
    }

    public function test_connecting_google_drive_automatically_syncs_existing_approved_letters(): void
    {
        $user = $this->loginAsWarga();

        $warga = Warga::create([
            'id_warga' => 'WRG-GD-AUTO-1',
            'user_id' => $user->id_user,
            'nama' => 'Warga Auto Sync',
            'nik' => '7372010101900088',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1990-01-01',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Jl. Palanro',
            'status_pernikahan' => 'jejaka',
        ]);

        $approvedSurat = PengajuanSurat::create([
            'id_pengajuan' => 'SRT-20261212-OLDACC',
            'warga_id' => $warga->id_warga,
            'user_id' => $user->id_user,
            'jenis_surat' => 'Surat Keterangan Domisili',
            'keperluan' => 'Administrasi bank',
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $pendingSurat = PengajuanSurat::create([
            'id_pengajuan' => 'SRT-20261212-WAIT1',
            'warga_id' => $warga->id_warga,
            'user_id' => $user->id_user,
            'jenis_surat' => 'Surat Keterangan Usaha',
            'keperluan' => 'Modal usaha',
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
                'refresh_token' => 'fake-refresh-token',
                'expires_in' => 3600,
            ], 200),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'email' => 'warga.autosync@gmail.com',
            ], 200),
            'https://www.googleapis.com/drive/v3/files/temp-auto-doc-1/export*' => Http::response('%PDF-1.4 fake-auto-pdf', 200),
            'https://www.googleapis.com/drive/v3/files/temp-auto-doc-1' => Http::response([], 200),
            'https://www.googleapis.com/drive/v3/files*' => Http::response([
                'files' => [['id' => 'folder-auto-123', 'name' => 'Kelurahan Palanro - Berkas Warga']],
            ], 200),
            'https://www.googleapis.com/upload/drive/v3/files*' => Http::sequence()
                ->push(['id' => 'temp-auto-doc-1'], 200)
                ->push(['id' => 'drive-oldacc-file-777'], 200),
        ]);

        $response = $this->withSession(['google_drive_oauth_state' => 'state-auto-sync'])
            ->get(route('profile.google_drive.callback', [
                'state' => 'state-auto-sync',
                'code' => 'auth-code-auto',
            ]));

        $response->assertRedirect(route('profile') . '#biodata');
        $response->assertSessionHas('success');

        $approvedSurat->refresh();
        $pendingSurat->refresh();

        $this->assertSame('drive-oldacc-file-777', $approvedSurat->google_drive_file_id);
        $this->assertNotNull($approvedSurat->google_drive_synced_at);
        $this->assertNull($pendingSurat->google_drive_file_id);
    }
}
