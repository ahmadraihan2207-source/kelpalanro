<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use App\Services\FonnteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FonnteNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createWarga(): array
    {
        $user = User::create([
            'id_user' => 'USR-FONNTE-WRG-01',
            'nama' => 'Warga Fonnte',
            'email' => 'warga.fonnte@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'warga',
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-FONNTE-01',
            'user_id' => $user->id_user,
            'nik' => '7311000000000901',
            'nama' => 'Warga Fonnte',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1995-01-10',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234560001',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
        ]);

        return [$user, $warga];
    }

    private function createAdmin(): User
    {
        $user = User::create([
            'id_user' => 'USR-FONNTE-ADM-01',
            'nama' => 'Admin Fonnte',
            'email' => 'admin.fonnte@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'admin',
        ]);

        Admin::create([
            'id_admin' => 'ADM-FONNTE-01',
            'user_id' => $user->id_user,
            'username' => 'admin_fonnte',
            'nama' => 'Admin Fonnte',
            'email' => 'admin.fonnte@example.test',
            'no_hp' => '081234569999',
        ]);

        return $user;
    }

    public function test_all_letter_types_and_status_updates_trigger_fonnte_whatsapp(): void
    {
        Config::set('services.fonnte.token', 'test-fonnte-token');
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        [$wargaUser, $warga] = $this->createWarga();
        $adminUser = $this->createAdmin();

        $letterPayloads = [
            [
                'template_slug' => 'n1',
                'jenis_surat' => 'Surat Pengantar Nikah (Model N1)',
                'nama' => $warga->nama,
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1995-01-10',
                'jenis_kelamin' => 'Laki-laki',
                'agama' => 'Islam',
                'status_pernikahan' => 'jejaka',
                'nama_ayah' => 'Ayah Pemohon',
                'nama_ibu' => 'Ibu Pemohon',
                'pekerjaan' => 'Wiraswasta',
                'alamat' => $warga->alamat,
            ],
            [
                'template_slug' => 'sku',
                'jenis_surat' => 'Surat Keterangan Usaha (SKU)',
                'nama' => $warga->nama,
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1995-01-10',
                'jenis_kelamin' => 'Laki-laki',
                'jenis_usaha' => 'Warung Kelontong',
                'alamat_usaha' => 'Jl. Veteran Palanro',
            ],
            [
                'template_slug' => 'sktm',
                'jenis_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'nama' => $warga->nama,
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1995-01-10',
                'alamat' => $warga->alamat,
                'keperluan_sktm' => 'Pendaftaran KIP Kuliah',
            ],
            [
                'template_slug' => 'hilang',
                'jenis_surat' => 'Surat Keterangan Hilang',
                'nama' => $warga->nama,
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1995-01-10',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => $warga->alamat,
                'barang_hilang' => '1 (satu) buah Kartu Keluarga',
                'lokasi_kehilangan' => 'Pasar Palanro',
            ],
            [
                'template_slug' => 'rekomendasi',
                'jenis_surat' => 'Surat Rekomendasi',
                'nama_ketua' => $warga->nama,
                'hari_tgl_kegiatan' => 'Sabtu, 12 Desember 2026',
                'tempat_pelaksanaan' => 'Lapangan Palanro',
                'kegiatan' => 'Turnamen Pemuda Palanro',
            ],
            [
                'template_slug' => 'pekerjaan',
                'jenis_surat' => 'Surat Keterangan Pekerjaan',
                'nama' => $warga->nama,
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1995-01-10',
                'jenis_kelamin' => 'Laki-laki',
                'pekerjaan_lama' => 'Petani',
                'pekerjaan_sekarang' => 'Wiraswasta',
                'alamat' => $warga->alamat,
            ],
        ];

        foreach ($letterPayloads as $index => $payload) {
            $res = $this->actingAs($wargaUser)->post(route('layanan.store'), array_merge([
                'nik' => $warga->nik,
                'no_hp' => $warga->no_hp,
                'alamat' => $warga->alamat,
                'pekerjaan' => $warga->pekerjaan,
                'keperluan' => 'Keperluan uji coba ' . ($index + 1),
            ], $payload));

            $res->assertSessionHasNoErrors();
            $res->assertRedirect();
        }

        $this->assertDatabaseCount('pengajuan_surat', count($letterPayloads));

        $firstSurat = PengajuanSurat::firstOrFail();

        $statusRes = $this->actingAs($adminUser)->post(route('admin.surat.status', $firstSurat->id_pengajuan), [
            'status' => 'selesai',
            'catatan' => 'Surat sudah ditandatangani Lurah.',
        ]);

        $statusRes->assertRedirect();
        $statusRes->assertSessionHas('success', fn (string $msg) => str_contains($msg, 'WhatsApp Fonnte'));

        // At least 1 citizen message per letter + 1 status update message
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->header('Authorization')[0] === 'test-fonnte-token'
                && $request['target'] === '6281234560001'
                && str_contains($request['message'], '/layanan-mandiri/cetak/');
        });
    }

    public function test_complaint_submission_and_status_update_trigger_fonnte_whatsapp(): void
    {
        Config::set('services.fonnte.token', 'test-fonnte-token');
        Storage::fake('public');
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        [$wargaUser, $warga] = $this->createWarga();
        $adminUser = $this->createAdmin();

        $submitRes = $this->actingAs($wargaUser)->post(route('pengaduan.store'), [
            'nik' => $warga->nik,
            'nama' => $warga->nama,
            'no_hp' => $warga->no_hp,
            'alamat' => $warga->alamat,
            'kategori' => 'Jalan & Drainase',
            'judul' => 'Drainase Tersumbat',
            'isi_pengaduan' => 'Air meluap saat hujan deras di depan pasar.',
            'foto' => UploadedFile::fake()->image('drainase.jpg'),
        ]);

        $submitRes->assertRedirect();
        $pengaduan = Pengaduan::firstOrFail();

        $updateRes = $this->actingAs($adminUser)->post(route('admin.pengaduan.status', $pengaduan->id_pengaduan), [
            'status' => 'selesai',
            'tanggapan' => 'Tim kebersihan sudah membersihkan saluran.',
        ]);

        $updateRes->assertRedirect();
        $updateRes->assertSessionHas('success', fn (string $msg) => str_contains($msg, 'WhatsApp Fonnte'));

        Http::assertSent(function ($request) use ($pengaduan) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request['target'] === '6281234560001'
                && str_contains($request['message'], $pengaduan->id_pengaduan)
                && str_contains($request['message'], 'Tim kebersihan sudah membersihkan saluran.');
        });
    }

    public function test_missing_fonnte_token_fails_gracefully_without_http_call(): void
    {
        Config::set('services.fonnte.token', '');
        Http::fake();

        $result = FonnteService::send('081234560001', 'Uji token kosong');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('FONNTE_TOKEN', (string) $result['error']);
        Http::assertNothingSent();
    }

    public function test_citizen_registration_triggers_fonnte_whatsapp(): void
    {
        Config::set('services.fonnte.token', 'test-fonnte-token');
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        $this->createAdmin();

        $response = $this->post(route('register.post'), [
            'nik' => '7311000000000888',
            'nama' => 'Budi Santoso',
            'email' => 'budi.reg@example.test',
            'no_hp' => '081234567777',
            'jenis_kelamin' => 'Laki-laki',
            'password' => 'Palanro#2026',
            'password_confirmation' => 'Palanro#2026',
        ]);

        $response->assertRedirect(route('profile'));
        $response->assertSessionHas('success');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request['target'] === '6281234567777'
                && str_contains($request['message'], 'PENDAFTARAN AKUN WARGA BERHASIL')
                && str_contains($request['message'], 'Budi Santoso');
        });

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request['target'] === '6281234569999'
                && str_contains($request['message'], 'PENDAFTARAN AKUN WARGA BARU')
                && str_contains($request['message'], 'Budi Santoso');
        });
    }

    public function test_surat_pengaduan_and_warga_status_changes_trigger_fonnte_whatsapp(): void
    {
        Config::set('services.fonnte.token', 'test-fonnte-token');
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        [$wargaUser, $warga] = $this->createWarga();
        $warga->update(['status_verifikasi' => 'menunggu']);
        $adminUser = $this->createAdmin();

        $surat = PengajuanSurat::create([
            'id_pengajuan' => 'SRT-WA-001',
            'user_id' => $wargaUser->id_user,
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Usaha (SKU)',
            'keperluan' => 'Usaha dagang',
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $pengaduan = Pengaduan::create([
            'id_pengaduan' => 'PGD-WA-001',
            'user_id' => $wargaUser->id_user,
            'warga_id' => $warga->id_warga,
            'kategori' => 'Infrastruktur',
            'judul' => 'Lampu Jalan Mati',
            'isi_pengaduan' => 'Lampu jalan padam.',
            'status' => 'menunggu',
            'tanggal_pengaduan' => now()->toDateString(),
        ]);

        // 1. Layanan Surat status changes (proses, selesai, ditolak)
        foreach (['proses', 'selesai', 'ditolak'] as $status) {
            $this->actingAs($adminUser)->post(route('admin.surat.status', $surat->id_pengajuan), [
                'status' => $status,
                'catatan' => 'Catatan ' . $status,
            ])->assertRedirect();
        }

        // 2. Pengaduan Warga status changes (proses, selesai, ditolak)
        foreach (['proses', 'selesai', 'ditolak'] as $status) {
            $this->actingAs($adminUser)->post(route('admin.pengaduan.status', $pengaduan->id_pengaduan), [
                'status' => $status,
                'tanggapan' => 'Tanggapan ' . $status,
            ])->assertRedirect();
        }

        // 3. Data Warga Terdaftar verification status changes (approve & reject)
        $this->actingAs($adminUser)->post(route('admin.warga.verify', $warga->id_warga), [
            'action' => 'approve',
        ])->assertRedirect(route('admin.warga'));

        $this->actingAs($adminUser)->post(route('admin.warga.verify', $warga->id_warga), [
            'action' => 'reject',
            'catatan_verifikasi' => 'Foto KTP buram.',
        ])->assertRedirect(route('admin.warga'));

        Http::assertSent(fn ($req) => $req['target'] === '6281234560001' && str_contains($req['message'], 'SRT-WA-001') && str_contains($req['message'], 'Catatan ditolak'));
        Http::assertSent(fn ($req) => $req['target'] === '6281234560001' && str_contains($req['message'], 'PGD-WA-001') && str_contains($req['message'], 'Tanggapan selesai'));
        Http::assertSent(fn ($req) => $req['target'] === '6281234560001' && str_contains($req['message'], 'Terverifikasi (Disetujui Admin)'));
        Http::assertSent(fn ($req) => $req['target'] === '6281234560001' && str_contains($req['message'], 'Verifikasi Ditolak') && str_contains($req['message'], 'Foto KTP buram.'));
    }
}
