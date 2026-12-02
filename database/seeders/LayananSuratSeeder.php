<?php

namespace Database\Seeders;

use App\Models\PengajuanSurat;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LayananSuratSeeder extends Seeder
{
    /**
     * Seed 5 official marriage document applications for Kelurahan Palanro.
     */
    public function run(): void
    {
        $samples = [
            // 1. MODEL N1 - SURAT PENGANTAR NIKAH
            [
                'warga' => [
                    'id_warga' => 'WRG-7311050209980001',
                    'nik' => '7311050209980001',
                    'nama' => 'ARWANSYAH',
                    'jenis_kelamin' => 'Laki-laki',
                    'tempat_lahir' => 'Palanro',
                    'tanggal_lahir' => Carbon::create(1998, 9, 2),
                    'kewarganegaraan' => 'WNI',
                    'pekerjaan' => 'Wiraswasta',
                    'agama' => 'Islam',
                    'alamat' => 'Jl. Pelabuhan No. 14, Lingkungan Palanro, Kel. Palanro, Kec. Mallusetasi, Kab. Barru',
                    'no_hp' => '081242334455',
                    'status_pernikahan' => 'jejaka',
                    'nama_ayah' => 'RAHMAN',
                    'nik_ayah' => '7311051508650002',
                    'tempat_lahir_ayah' => 'Barru',
                    'tanggal_lahir_ayah' => Carbon::create(1965, 8, 15),
                    'kewarganegaraan_ayah' => 'WNI',
                    'agama_ayah' => 'Islam',
                    'pekerjaan_ayah' => 'Petani / Pekebun',
                    'alamat_ayah' => 'Jl. Pelabuhan No. 14, Kel. Palanro, Kec. Mallusetasi',
                    'nama_ibu' => 'SAHRIAH',
                    'nik_ibu' => '7311054510700003',
                    'tempat_lahir_ibu' => 'Palanro',
                    'tanggal_lahir_ibu' => Carbon::create(1970, 10, 5),
                    'kewarganegaraan_ibu' => 'WNI',
                    'agama_ibu' => 'Islam',
                    'pekerjaan_ibu' => 'Mengurus Rumah Tangga',
                    'alamat_ibu' => 'Jl. Pelabuhan No. 14, Kel. Palanro, Kec. Mallusetasi',
                ],
                'surat' => [
                    'id_pengajuan' => 'SRT-20261102-N1001',
                    'jenis_surat' => 'Surat Pengantar Nikah (Model N1)',
                    'keperluan' => "Permohonan penerbitan Surat Pengantar Nikah (Model N1) untuk pendaftaran akad nikah di Kantor Urusan Agama (KUA) Kecamatan Mallusetasi.\n\n[DATA AYAH]: Bin: H. RAHMAN DAENG MATTIRO\n[DATA IBU]: Binti: H. LA BARE\n\n[BERKAS PERSYARATAN TERUNGGAH]:\n- Fotokopi KTP Pemohon (ARWANSYAH)\n- Fotokopi Kartu Keluarga (KK)\n- Surat Pengantar Ketua RT 02 Lingkungan Palanro\n- Pas Foto 2x3 & 4x6 Berlatar Biru",
                    'status' => 'selesai',
                    'catatan' => 'Berkas persyaratan telah diverifikasi lengkap dan valid. Surat Pengantar Nikah Model N1 telah diterbitkan dan ditandatangani oleh Lurah Palanro.',
                    'tanggal_pengajuan' => Carbon::now()->subDays(2),
                ],
            ],

            // 2. MODEL N2 - PERMOHONAN KEHENDAK NIKAH
            [
                'warga' => [
                    'id_warga' => 'WRG-7311051004970002',
                    'nik' => '7311051004970002',
                    'nama' => 'FERRY IRAWAN',
                    'jenis_kelamin' => 'Laki-laki',
                    'tempat_lahir' => 'Malala',
                    'tanggal_lahir' => Carbon::create(1997, 4, 10),
                    'kewarganegaraan' => 'WNI',
                    'pekerjaan' => 'Karyawan Swasta',
                    'agama' => 'Islam',
                    'alamat' => 'Desa Malala, Kec. Dondo, Kab. Tolitoli (Domisili: Kel. Palanro)',
                    'no_hp' => '085299887766',
                    'status_pernikahan' => 'jejaka',
                    'nama_ayah' => 'H. IRAWAN',
                    'nik_ayah' => '7311051203640001',
                    'tempat_lahir_ayah' => 'Tolitoli',
                    'tanggal_lahir_ayah' => Carbon::create(1964, 3, 12),
                    'kewarganegaraan_ayah' => 'WNI',
                    'agama_ayah' => 'Islam',
                    'pekerjaan_ayah' => 'Pensiunan PNS',
                    'alamat_ayah' => 'Desa Malala, Kab. Tolitoli',
                    'nama_ibu' => 'HJ. NURBAYA',
                    'nik_ibu' => '7311055006690002',
                    'tempat_lahir_ibu' => 'Palanro',
                    'tanggal_lahir_ibu' => Carbon::create(1969, 6, 20),
                    'kewarganegaraan_ibu' => 'WNI',
                    'agama_ibu' => 'Islam',
                    'pekerjaan_ibu' => 'Mengurus Rumah Tangga',
                    'alamat_ibu' => 'Desa Malala, Kab. Tolitoli',
                ],
                'surat' => [
                    'id_pengajuan' => 'SRT-20261102-N2002',
                    'jenis_surat' => 'Formulir Permohonan Kehendak Nikah (Model N2)',
                    'keperluan' => "Dengan hormat, kami mengajukan permohonan kehendak nikah untuk melangsungkan akad pernikahan di KUA Kecamatan Mallusetasi.\n\n[DATA PASANGAN]: DWI SEPTIANINGSI A.WIJANAKI (NIK: 7311054209980004), TTL: PALANRO, 02-09-1998, Kewarganegaraan: INDONESIA, Agama: ISLAM, Pekerjaan: MAHASISWA, Alamat: PEKKAE, KEL. PALANRO, KEC. MALLUSETASI, KABUPATEN BARRU, Binti: A. WIJANAKI\n[JADWAL AKAD]: Jumat, 20 November 2026 / Pukul 09.00 WITA\n[TEMPAT AKAD]: Kantor KUA Kecamatan Mallusetasi / Balai Nikah\n\n[BERKAS PERSYARATAN TERUNGGAH]:\n- Surat Pengantar Nikah dari Kelurahan Palanro (Model N1)\n- Surat Persetujuan Calon Mempelai (Model N4)\n- Fotokopi Akta Kelahiran Calon Mempelai\n- Pas Foto 2x3 sebanyak 3 lembar berlatar belakang biru",
                    'status' => 'proses',
                    'catatan' => 'Jadwal penghulu dan tempat akad telah dikoordinasikan bersama KUA Kecamatan Mallusetasi. Menunggu konfirmasi kelengkapan berkas wali nikah.',
                    'tanggal_pengajuan' => Carbon::now()->subDay(),
                ],
            ],

            // 3. MODEL N4 - PERSETUJUAN CALON PENGANTIN
            [
                'warga' => [
                    'id_warga' => 'WRG-7311051806960003',
                    'nik' => '7311051806960003',
                    'nama' => 'MUHAMMAD ILHAM, S.Pd',
                    'jenis_kelamin' => 'Laki-laki',
                    'tempat_lahir' => 'Barru',
                    'tanggal_lahir' => Carbon::create(1996, 6, 18),
                    'kewarganegaraan' => 'WNI',
                    'pekerjaan' => 'Guru',
                    'agama' => 'Islam',
                    'alamat' => 'Jl. Veteran No. 25, Lingkungan Palanro, Kel. Palanro, Kec. Mallusetasi',
                    'no_hp' => '082188776655',
                    'status_pernikahan' => 'jejaka',
                    'nama_ayah' => 'MUHAMMAD TAHIR',
                    'nik_ayah' => '7311051010620001',
                    'tempat_lahir_ayah' => 'Barru',
                    'tanggal_lahir_ayah' => Carbon::create(1962, 10, 10),
                    'kewarganegaraan_ayah' => 'WNI',
                    'agama_ayah' => 'Islam',
                    'pekerjaan_ayah' => 'PNS',
                    'alamat_ayah' => 'Jl. Veteran No. 25, Kel. Palanro',
                    'nama_ibu' => 'HALIMAH',
                    'nik_ibu' => '7311054811650002',
                    'tempat_lahir_ibu' => 'Palanro',
                    'tanggal_lahir_ibu' => Carbon::create(1965, 11, 8),
                    'kewarganegaraan_ibu' => 'WNI',
                    'agama_ibu' => 'Islam',
                    'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                    'alamat_ibu' => 'Jl. Veteran No. 25, Kel. Palanro',
                ],
                'surat' => [
                    'id_pengajuan' => 'SRT-20261102-N4003',
                    'jenis_surat' => 'Formulir Persetujuan Calon Pengantin (Model N4)',
                    'keperluan' => "Pernyataan persetujuan sukarela calon mempelai untuk melangsungkan perkawinan atas dasar suka rela dan kesadaran bersama tanpa paksaan dari siapapun.\n\n[DATA PASANGAN]: NURUL ANNISA, S.Farm (NIK: 7311055502990005), TTL: PAREPARE, 15-02-1999, Kewarganegaraan: INDONESIA, Agama: ISLAM, Pekerjaan: APOTEKER, Alamat: JL. VETERAN NO. 30 PALANRO, KEC. MALLUSETASI, KABUPATEN BARRU, Binti: H. BAKRI\n[DATA AYAH]: Bin: MUHAMMAD TAHIR\n\n[BERKAS PERSYARATAN TERUNGGAH]:\n- Fotokopi KTP Calon Suami & Calon Istri\n- Surat Pernyataan Bersama Bermaterai\n- Surat Pengantar Lingkungan Setempat",
                    'status' => 'menunggu',
                    'catatan' => 'Berkas pengajuan baru diterima secara daring. Sedang dalam antrean pemeriksaan petugas loket kelurahan.',
                    'tanggal_pengajuan' => Carbon::now(),
                ],
            ],

            // 4. MODEL N5 - SURAT IZIN ORANG TUA
            [
                'warga' => [
                    'id_warga' => 'WRG-7311056012010004',
                    'nik' => '7311056012010004',
                    'nama' => 'SITI NURHALIZA',
                    'jenis_kelamin' => 'Perempuan',
                    'tempat_lahir' => 'Palanro',
                    'tanggal_lahir' => Carbon::create(2001, 12, 20),
                    'kewarganegaraan' => 'WNI',
                    'pekerjaan' => 'Mahasiswi',
                    'agama' => 'Islam',
                    'alamat' => 'Jl. Pasar Baru No. 08, Lingkungan Kessie, Kel. Palanro, Kec. Mallusetasi',
                    'no_hp' => '085344556677',
                    'status_pernikahan' => 'perawan',
                    'nama_ayah' => 'BAHRUDDIN',
                    'nik_ayah' => '7311051001680005',
                    'tempat_lahir_ayah' => 'Barru',
                    'tanggal_lahir_ayah' => Carbon::create(1968, 1, 10),
                    'kewarganegaraan_ayah' => 'WNI',
                    'agama_ayah' => 'Islam',
                    'pekerjaan_ayah' => 'Wiraswasta / Pedagang',
                    'alamat_ayah' => 'Jl. Pasar Baru No. 08, Kel. Palanro, Kec. Mallusetasi',
                    'nama_ibu' => 'ROSNAWATI',
                    'nik_ibu' => '7311055204730006',
                    'tempat_lahir_ibu' => 'Palanro',
                    'tanggal_lahir_ibu' => Carbon::create(1973, 4, 12),
                    'kewarganegaraan_ibu' => 'WNI',
                    'agama_ibu' => 'Islam',
                    'pekerjaan_ibu' => 'Mengurus Rumah Tangga',
                    'alamat_ibu' => 'Jl. Pasar Baru No. 08, Kel. Palanro, Kec. Mallusetasi',
                ],
                'surat' => [
                    'id_pengajuan' => 'SRT-20261102-N5004',
                    'jenis_surat' => 'Formulir Surat Izin Orang Tua (Model N5)',
                    'keperluan' => "Pemberian izin dan restu resmi dari ayah kandung dan ibu kandung kepada anak kami untuk melangsungkan pernikahan dengan calon pasangan yang disetujui.\n\n[DATA AYAH]: Bin: H. ABDUL LATIF\n[DATA IBU]: Binti: H. HUSAIN\n[DATA ANAK]: Bin/Binti: BAHRUDDIN\n\n[DATA PASANGAN]: ANDI FAHRIZA, S.T (NIK: 7311050503950007), TTL: MAKASSAR, 05-03-1995, Kewarganegaraan: INDONESIA, Agama: ISLAM, Pekerjaan: KARYAWAN BUMN, Alamat: KOMPLEKS BUMI TAMALANREA PERMAI MAKASSAR, Binti: ANDI MAPPA\n\n[BERKAS PERSYARATAN TERUNGGAH]:\n- Fotokopi KTP Ayah & Ibu Kandung\n- Fotokopi Akta Kelahiran Calon Pengantin\n- Surat Persetujuan Wali Nikah",
                    'status' => 'selesai',
                    'catatan' => 'Izin kedua orang tua kandung (Ayah & Ibu) telah disahkan dan memenuhi Lampiran IX Keputusan Dirjen Bimas Islam No. 473 Tahun 2020.',
                    'tanggal_pengajuan' => Carbon::now()->subDays(3),
                ],
            ],

            // 5. CATIN SEHAT - PUSKESMAS PALANRO
            [
                'warga' => [
                    'id_warga' => 'WRG-7311054209980004',
                    'nik' => '7311054209980004',
                    'nama' => 'DWI SEPTIANINGSI A.WIJANAKI',
                    'jenis_kelamin' => 'Perempuan',
                    'tempat_lahir' => 'PALANRO',
                    'tanggal_lahir' => Carbon::create(1998, 9, 2),
                    'kewarganegaraan' => 'WNI',
                    'pekerjaan' => 'MAHASISWA',
                    'agama' => 'Islam',
                    'alamat' => 'PEKKAE, KEL. PALANRO, KEC. MALLUSETASI, KABUPATEN BARRU',
                    'no_hp' => '081355667788',
                    'status_pernikahan' => 'perawan',
                    'nama_ayah' => 'A. WIJANAKI',
                    'nik_ayah' => '7311050102630009',
                    'tempat_lahir_ayah' => 'Barru',
                    'tanggal_lahir_ayah' => Carbon::create(1963, 2, 1),
                    'kewarganegaraan_ayah' => 'WNI',
                    'agama_ayah' => 'Islam',
                    'pekerjaan_ayah' => 'PNS',
                    'alamat_ayah' => 'Pekkae, Kel. Palanro',
                    'nama_ibu' => 'A. NURHAYATI',
                    'nik_ibu' => '7311054405680010',
                    'tempat_lahir_ibu' => 'Palanro',
                    'tanggal_lahir_ibu' => Carbon::create(1968, 5, 4),
                    'kewarganegaraan_ibu' => 'WNI',
                    'agama_ibu' => 'Islam',
                    'pekerjaan_ibu' => 'PNS',
                    'alamat_ibu' => 'Pekkae, Kel. Palanro',
                ],
                'surat' => [
                    'id_pengajuan' => 'SRT-20261102-CS005',
                    'jenis_surat' => 'Surat Pengantar Pelayanan Catin Sehat (Puskesmas Palanro)',
                    'keperluan' => "Permohonan Surat Pengantar Resmi ke Kepala UPT Puskesmas Palanro untuk mendapatkan Pelayanan Pemeriksaan Kesehatan Calon Pengantin (PCS) dan Imunisasi TT sebagai syarat pernikahan.\n\n[DATA PASANGAN]: FERRY (NIK: 7311051004970002), TTL: MALALA, 31-01-1996, Kewarganegaraan: INDONESIA, Agama: ISLAM, Pekerjaan: MAHASISWA, Alamat: DESA MALALA, KABUPATEN TOLITOLI\n\n[BERKAS PERSYARATAN TERUNGGAH]:\n- Fotokopi KTP Calon Suami & Calon Istri\n- Fotokopi Kartu Keluarga (KK)\n- Surat Pengantar RT Setempat",
                    'status' => 'proses',
                    'catatan' => 'Surat pengantar telah diterbitkan ditujukan kepada Yth. Kepala UPT Puskesmas Palanro di Palanro.',
                    'tanggal_pengajuan' => Carbon::now()->subDays(1),
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $wargaData = $sample['warga'];
            $nik = $wargaData['nik'];
            unset($wargaData['id_warga']);

            $existingWarga = Warga::where('nik', $nik)->first();
            if ($existingWarga) {
                $existingWarga->update($wargaData);
                $warga = $existingWarga;
            } else {
                $wargaData['id_warga'] = 'WRG-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5));
                $warga = Warga::create($wargaData);
            }

            PengajuanSurat::updateOrCreate(
                ['id_pengajuan' => $sample['surat']['id_pengajuan']],
                array_merge($sample['surat'], [
                    'warga_id' => $warga->id_warga,
                ])
            );
        }
    }
}
