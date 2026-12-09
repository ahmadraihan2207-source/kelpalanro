<?php

namespace Tests\Feature;

use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuratPrintLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejected_and_pending_letters_cannot_be_printed_and_only_approved_letters_are_printable(): void
    {
        $user = User::create([
            'id_user' => 'USR-LOCK-001',
            'nama' => 'Jurnalia Test',
            'email' => 'jurnalia@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-LOCK-001',
            'user_id' => $user->id_user,
            'nik' => '7326035205050002',
            'nama' => 'JURNALIA TEST',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '2002-05-20',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Pelajar/Mahasiswa',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081524960626',
            'status_pernikahan' => 'perawan',
            'status_verifikasi' => 'terverifikasi',
        ]);

        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-LOCK-DITOLAK',
            'warga_id' => $warga->id_warga,
            'user_id' => $user->id_user,
            'jenis_surat' => 'Surat Pengantar Nikah (Model N1)',
            'keperluan' => 'Persyaratan pernikahan',
            'status' => 'ditolak',
            'catatan' => 'berkasnya tidak sesuai.',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-LOCK-MENUNGGU',
            'warga_id' => $warga->id_warga,
            'user_id' => $user->id_user,
            'jenis_surat' => 'Surat Keterangan Usaha (SKU)',
            'keperluan' => 'Usaha',
            'status' => 'menunggu',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-LOCK-SELESAI',
            'warga_id' => $warga->id_warga,
            'user_id' => $user->id_user,
            'jenis_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'keperluan' => 'Bantuan sosial',
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        // 1. Check Profile page renders locked state for ditolak/menunggu and print link ONLY for selesai
        $profileRes = $this->actingAs($user)->get(route('profile'));
        $profileRes->assertStatus(200);
        $profileRes->assertSee('Tidak Dapat Dicetak (Ditolak)');
        $profileRes->assertSee('Menunggu Persetujuan untuk Cetak');
        $profileRes->assertDontSee(route('layanan.cetak', 'SRT-LOCK-DITOLAK'));
        $profileRes->assertDontSee(route('layanan.cetak', 'SRT-LOCK-MENUNGGU'));
        $profileRes->assertSee(route('layanan.cetak', 'SRT-LOCK-SELESAI'));

        // 2. Check direct print URL is blocked for ditolak & menunggu
        $this->actingAs($user)->get(route('layanan.cetak', 'SRT-LOCK-DITOLAK'))
            ->assertRedirect(route('profile'))
            ->assertSessionHas('error');

        $this->actingAs($user)->get(route('layanan.cetak', 'SRT-LOCK-MENUNGGU'))
            ->assertRedirect(route('profile'))
            ->assertSessionHas('error');

        // 3. Check tracking view blocks print link for ditolak
        $trackRes = $this->actingAs($user)->get(route('layanan', ['track' => 'SRT-LOCK-DITOLAK']));
        $trackRes->assertStatus(200);
        $trackRes->assertSee('Tidak Dapat Dicetak (Ditolak)');
        $trackRes->assertDontSee(route('layanan.cetak', 'SRT-LOCK-DITOLAK'));

        // 4. Approved (selesai) letter prints cleanly
        $this->actingAs($user)->get(route('layanan.cetak', 'SRT-LOCK-SELESAI'))
            ->assertStatus(200)
            ->assertSee('SRT-LOCK-SELESAI');
    }
}
