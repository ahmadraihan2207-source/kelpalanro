<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\Warga;
use App\Services\FonnteService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LayananSuratController extends Controller
{
    /**
     * Display the letter services page and tracking feature.
     * Strictly 5 official letters ordered by N.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var \App\Models\User|null $authUser */
        $authUser = auth()->user();
        if ($authUser && $authUser->role === 'warga' && ! $authUser->isVerifiedWarga()) {
            return redirect()->route('profile')->with('error', 'Lengkapi biodata Anda dan tunggu verifikasi admin terlebih dahulu sebelum mengakses Layanan Surat.');
        }

        $trackingResult = null;
        $trackingSearched = false;

        if ($request->filled('track')) {
            $trackingSearched = true;
            $search = trim($request->input('track'));
            $authUser = auth()->user();

            if (! $authUser) {
                $trackingResult = collect();
            } elseif ($authUser->role === 'admin') {
                $trackingResult = PengajuanSurat::with('warga')
                    ->where(function ($q) use ($search): void {
                        $q->where('id_pengajuan', $search)
                            ->orWhereHas('warga', function ($wq) use ($search): void {
                                $wq->where('nik', $search);
                            });
                    })
                    ->latest('tanggal_pengajuan')
                    ->get();
            } else {
                $userWarga = $authUser->warga ?? Warga::where('user_id', $authUser->id_user)->first();
                $trackingResult = PengajuanSurat::with('warga')
                    ->where(function ($q) use ($authUser, $userWarga): void {
                        $q->where('user_id', $authUser->id_user);
                        if ($userWarga?->id_warga) {
                            $q->orWhere('warga_id', $userWarga->id_warga);
                        }
                    })
                    ->where(function ($q) use ($search): void {
                        $q->where('id_pengajuan', $search)
                            ->orWhereHas('warga', function ($wq) use ($search): void {
                                $wq->where('nik', $search);
                            });
                    })
                    ->latest('tanggal_pengajuan')
                    ->get();
            }
        }

        // Tepat 5 surat sesuai gambar, diurutkan berdasarkan nomor N
        $katalogSurat = [
            [
                'kode' => 'N1',
                'nama' => 'Surat Pengantar Nikah (Model N1)',
                'label_singkat' => 'Model N1',
                'subjudul' => 'Lampiran V Keputusan Dirjen Bimas Islam No 473 Tahun 2020',
                'icon' => 'fa-file-signature',
                'waktu' => '1-2 Hari Kerja',
                'template_slug' => 'n1',
                'deskripsi' => 'Surat pengantar nikah resmi dari Kantor Kelurahan Palanro ke KUA Kecamatan Mallusetasi yang memuat data lengkap calon pengantin beserta kedua orang tua kandung.',
                'syarat' => [
                    'Fotokopi KTP & KK calon pengantin dan kedua orang tua',
                    'Surat Pengantar dari Ketua RT / Kepala Lingkungan setempat',
                    'Pas foto 2x3 & 4x6 latar biru (4 lembar)',
                    'Akta cerai / kematian bagi yang berstatus duda / janda',
                ],
            ],
            [
                'kode' => 'N2',
                'nama' => 'Formulir Permohonan Kehendak Nikah (Model N2)',
                'label_singkat' => 'Model N2',
                'subjudul' => 'Lampiran VI Keputusan Dirjen Bimas Islam No 473 Tahun 2020',
                'icon' => 'fa-envelope-open-text',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'n2',
                'deskripsi' => 'Surat permohonan kehendak nikah kepada Kepala KUA Kecamatan Mallusetasi dengan rincian data calon suami, calon istri, serta jadwal dan tempat pelaksanaan akad nikah.',
                'syarat' => [
                    'Surat Pengantar Nikah dari Kelurahan Palanro (Model N1)',
                    'Surat Persetujuan Calon Mempelai (Model N4)',
                    'Fotokopi Akta Kelahiran calon mempelai',
                    'Pas foto 2x3 sebanyak 3 lembar berlatar biru',
                ],
            ],
            [
                'kode' => 'N4',
                'nama' => 'Formulir Persetujuan Calon Pengantin (Model N4)',
                'label_singkat' => 'Model N4',
                'subjudul' => 'Lampiran VIII Keputusan Dirjen Bimas Islam No 473 Tahun 2020',
                'icon' => 'fa-handshake',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'n4',
                'deskripsi' => 'Surat pernyataan persetujuan sukarela antara calon suami dan calon istri untuk melangsungkan perkawinan dengan kesadaran sendiri tanpa paksaan.',
                'syarat' => [
                    'Fotokopi KTP calon suami dan calon istri',
                    'Kesepakatan kedua calon mempelai tanpa paksaan',
                    'Tanda tangan kedua calon pengantin berdampingan',
                ],
            ],
            [
                'kode' => 'N5',
                'nama' => 'Formulir Surat Izin Orang Tua (Model N5)',
                'label_singkat' => 'Model N5',
                'subjudul' => 'Lampiran IX Keputusan Dirjen Bimas Islam No 473 Tahun 2020',
                'icon' => 'fa-people-roof',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'n5',
                'deskripsi' => 'Surat izin resmi dari ayah kandung dan ibu kandung bagi anaknya untuk melangsungkan pernikahan dengan calon pasangan yang dipilih.',
                'syarat' => [
                    'Fotokopi KTP Ayah dan Ibu kandung',
                    'Fotokopi Akta Kelahiran calon pengantin',
                    'Tanda tangan persetujuan orang tua / wali',
                ],
            ],
            [
                'kode' => 'CATIN',
                'nama' => 'Surat Pengantar Pelayanan Catin Sehat (Puskesmas Palanro)',
                'label_singkat' => 'Catin Sehat',
                'subjudul' => 'Kop Resmi Kelurahan Palanro ke UPT Puskesmas Palanro',
                'icon' => 'fa-heart-pulse',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'catin',
                'deskripsi' => 'Surat pengantar resmi dari Pemerintah Kelurahan Palanro ke Kepala UPT Puskesmas Palanro untuk pemeriksaan kesehatan calon pengantin (PCS) sebagai syarat nikah.',
                'syarat' => [
                    'Fotokopi KTP calon suami dan calon istri',
                    'Fotokopi Kartu Keluarga (KK)',
                    'Surat Pengantar RT setempat',
                ],
            ],
            [
                'kode' => 'SKU',
                'nama' => 'Surat Keterangan Usaha (SKU)',
                'label_singkat' => 'Ket. Usaha (SKU)',
                'subjudul' => 'Surat Keterangan Resmi Kepemilikan Usaha Mikro / Kecil',
                'icon' => 'fa-store',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'sku',
                'deskripsi' => 'Surat keterangan resmi dari Pemerintah Kelurahan Palanro yang menerangkan bahwa warga benar memiliki dan menjalankan usaha di wilayah Kelurahan Palanro (untuk KUR, izin usaha, bantuan modal).',
                'syarat' => [
                    'Fotokopi KTP & Kartu Keluarga (KK) Pemilik Usaha',
                    'Foto Tempat / Lokasi Usaha atau Bukti Usaha Berjalan',
                    'Surat Pengantar dari Ketua RT / Kepala Lingkungan setempat',
                ],
            ],
            [
                'kode' => 'SKTM',
                'nama' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'label_singkat' => 'Tidak Mampu (SKTM)',
                'subjudul' => 'Untuk Keperluan Beasiswa, KIP Kuliah, Bantuan Medis & Biaya Sekolah',
                'icon' => 'fa-hand-holding-heart',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'sktm',
                'deskripsi' => 'Surat keterangan resmi yang menerangkan bahwa warga tergolong keluarga kurang mampu (mendukung format perorangan, dengan data orang tua/wali, serta tabel tanggungan keluarga).',
                'syarat' => [
                    'Fotokopi KTP & Kartu Keluarga (KK) Pemohon',
                    'Surat Pengantar dari Ketua RT / Kepala Lingkungan setempat',
                    'Surat Pernyataan Tidak Mampu / Rekomendasi Sosial',
                ],
            ],
            [
                'kode' => 'KEMATIAN',
                'nama' => 'Surat Keterangan Kematian',
                'label_singkat' => 'Ket. Kematian',
                'subjudul' => 'Keterangan Resmi Kematian Penduduk untuk Administrasi Kependudukan',
                'icon' => 'fa-book-skull',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'kematian',
                'deskripsi' => 'Surat keterangan resmi kematian penduduk di wilayah Kelurahan Palanro yang memuat data almarhum, waktu dan penyebab meninggal, serta identitas pelapor / ahli waris.',
                'syarat' => [
                    'Fotokopi KTP & Kartu Keluarga (KK) Almarhum / Almarhumah',
                    'Fotokopi KTP Pelapor (Ahli Waris / Keluarga)',
                    'Surat Keterangan Kematian dari RT / Rumah Sakit / Medis',
                ],
            ],
            [
                'kode' => 'HILANG',
                'nama' => 'Surat Keterangan Pengantar Hilang',
                'label_singkat' => 'Pengantar Hilang',
                'subjudul' => 'Keterangan Resmi Kehilangan Dokumen / Barang untuk Kepolisian',
                'icon' => 'fa-id-card-clip',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'hilang',
                'deskripsi' => 'Surat pengantar resmi dari Pemerintah Kelurahan Palanro untuk laporan kehilangan dokumen penting (seperti KK, KTP, dsb.) ke pihak Kepolisian / Polsek Mallusetasi.',
                'syarat' => [
                    'Fotokopi KTP / Kartu Keluarga (KK) jika ada',
                    'Surat Pengantar dari Ketua RT / Kepala Lingkungan setempat',
                    'Rincian dan nomor dokumen yang hilang / tercecer',
                ],
            ],
            [
                'kode' => 'TIDAK_BERADA',
                'nama' => 'Surat Keterangan Tidak Berada Di Tempat',
                'label_singkat' => 'Tidak Berada di Tempat',
                'subjudul' => 'Keterangan Resmi Penduduk Sedang Berada di Luar Negeri / Luar Daerah',
                'icon' => 'fa-plane-departure',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'tidak_berada',
                'deskripsi' => 'Surat keterangan resmi yang menerangkan bahwa penduduk terdaftar saat ini sedang tidak berada di tempat tinggalnya (misal sedang bekerja di Malaysia atau luar daerah).',
                'syarat' => [
                    'Fotokopi KTP & KK Pemohon / Keluarga yang bersangkutan',
                    'Surat Pengantar dari Ketua RT / Kepala Lingkungan setempat',
                    'Keterangan negara / kota tujuan keberadaan saat ini',
                ],
            ],
            [
                'kode' => 'REKOMENDASI',
                'nama' => 'Surat Rekomendasi Kegiatan',
                'label_singkat' => 'Rekomendasi',
                'subjudul' => 'Rekomendasi Resmi Lurah untuk Penyelenggaraan Event / Acara Masyarakat',
                'icon' => 'fa-award',
                'waktu' => '1-2 Hari Kerja',
                'template_slug' => 'rekomendasi',
                'deskripsi' => 'Surat rekomendasi resmi dari Lurah Palanro yang ditujukan kepada Camat Mallusetasi dan instansi terkait untuk izin penyelenggaraan kegiatan atau lomba di wilayah Palanro.',
                'syarat' => [
                    'Surat permohonan / proposal kegiatan dari ketua panitia',
                    'Fotokopi KTP Ketua Panitia / Penanggung Jawab',
                    'Susunan jadwal dan lokasi pelaksanaan acara',
                ],
            ],
            [
                'kode' => 'PEKERJAAN',
                'nama' => 'Surat Keterangan Pekerjaan',
                'label_singkat' => 'Ket. Pekerjaan',
                'subjudul' => 'Keterangan Resmi Status / Perubahan Status Pekerjaan Penduduk',
                'icon' => 'fa-briefcase',
                'waktu' => '1 Hari Kerja',
                'template_slug' => 'pekerjaan',
                'deskripsi' => 'Surat keterangan resmi yang menerangkan perubahan status mata pencaharian warga (misalnya sebelumnya bekerja sebagai Petani menjadi Tidak Bekerja).',
                'syarat' => [
                    'Fotokopi KTP & KK Pemohon',
                    'Surat Pengantar dari Ketua RT / Kepala Lingkungan setempat',
                    'Pernyataan status pekerjaan lama dan pekerjaan saat ini',
                ],
            ],
        ];

        // Riwayat permohonan surat khusus warga yang sedang login
        $userSurat = collect();
        if (auth()->check()) {
            $user = auth()->user();
            $userSurat = PengajuanSurat::with('warga')
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id_user);
                    if ($user->warga?->nik) {
                        $q->orWhereHas('warga', fn($w) => $w->where('nik', $user->warga->nik));
                    }
                })
                ->latest('tanggal_pengajuan')
                ->latest('created_at')
                ->get();
        }

        return view('layanan', [
            'katalogSurat' => $katalogSurat,
            'trackingResult' => $trackingResult,
            'trackingSearched' => $trackingSearched,
            'userSurat' => $userSurat,
            'selectedJenis' => $request->query('jenis', ''),
        ]);
    }

    /**
     * Store a newly created letter application in database.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var \App\Models\User|null $authUser */
        $authUser = auth()->user();
        if ($authUser && $authUser->role === 'warga' && ! $authUser->isVerifiedWarga()) {
            return redirect()->route('profile')->with('error', 'Akun Anda belum diverifikasi oleh admin. Lengkapi biodata di halaman profil dan tunggu verifikasi.');
        }

        $authWarga = $authUser?->warga ?? ($authUser ? Warga::where('user_id', $authUser->id_user)->first() : null);

        // Lock citizen personal identity fields to authenticated account/warga profile
        $lockedOverrides = [];
        $personalFields = [
            'nama' => $authWarga?->nama ?? $authUser?->nama,
            'nik' => $authWarga?->nik,
            'jenis_kelamin' => $authWarga?->jenis_kelamin,
            'tempat_lahir' => $authWarga?->tempat_lahir,
            'tanggal_lahir' => $authWarga?->tanggal_lahir ? Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : null,
            'agama' => $authWarga?->agama,
            'pekerjaan' => $authWarga?->pekerjaan,
            'status_pernikahan' => $authWarga?->status_pernikahan,
            'alamat' => $authWarga?->alamat,
            'no_hp' => $authWarga?->no_hp,
        ];
        foreach ($personalFields as $field => $storedValue) {
            if (is_string($storedValue) && trim($storedValue) !== '') {
                $lockedOverrides[$field] = trim($storedValue);
            }
        }
        if ($lockedOverrides !== []) {
            $request->merge($lockedOverrides);
        }

        $template = $request->input('template_slug', 'n1');

        // Rule validasi disesuaikan dengan jenis surat yang dipilih
        $rules = [
            'template_slug' => ['required', 'in:n1,n2,n4,n5,catin,sku,sktm,kematian,hilang,tidak_berada,rekomendasi,pekerjaan'],
            'jenis_surat' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:20'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];

        if ($template === 'n1') {
            $rules += [
                'nik' => ['required', 'digits:16'],
                'nama' => ['required', 'string', 'max:150'],
                'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
                'tempat_lahir' => ['required', 'string', 'max:100'],
                'tanggal_lahir' => ['required', 'date'],
                'agama' => ['required', 'string'],
                'pekerjaan' => ['required', 'string', 'max:100'],
                'alamat' => ['required', 'string', 'max:255'],
                'status_pernikahan' => ['required', 'in:jejaka,perawan,beristri,duda,janda'],
                'nama_ayah' => ['required', 'string', 'max:150'],
                'kewarganegaraan_ayah' => ['nullable', 'string', 'max:50'],
                'agama_ayah' => ['nullable', 'string', 'max:50'],
                'nama_ibu' => ['required', 'string', 'max:150'],
                'kewarganegaraan_ibu' => ['nullable', 'string', 'max:50'],
                'agama_ibu' => ['nullable', 'string', 'max:50'],
            ];
        } elseif ($template === 'n2') {
            $rules += [
                'nama_suami' => ['required', 'string', 'max:150'],
                'nik_suami' => ['required', 'digits:16'],
                'tempat_lahir_suami' => ['required', 'string', 'max:100'],
                'tanggal_lahir_suami' => ['required', 'date'],
                'pekerjaan_suami' => ['required', 'string', 'max:100'],
                'alamat_suami' => ['required', 'string', 'max:255'],
                'nama_istri' => ['required', 'string', 'max:150'],
                'nik_istri' => ['required', 'digits:16'],
                'tempat_lahir_istri' => ['required', 'string', 'max:100'],
                'tanggal_lahir_istri' => ['required', 'date'],
                'pekerjaan_istri' => ['required', 'string', 'max:100'],
                'alamat_istri' => ['required', 'string', 'max:255'],
                'hari_tgl_akad' => ['required', 'string', 'max:150'],
                'tempat_akad' => ['required', 'string', 'max:200'],
                'berkas_akta_kelahiran' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'berkas_pas_foto' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'berkas_persetujuan_catin' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'berkas_pengantar_kelurahan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ];
        } elseif ($template === 'n4') {
            $rules += [
                'nama_suami' => ['required', 'string', 'max:150'],
                'bin_suami' => ['required', 'string', 'max:150'],
                'nik_suami' => ['required', 'digits:16'],
                'tempat_lahir_suami' => ['required', 'string', 'max:100'],
                'tanggal_lahir_suami' => ['required', 'date'],
                'pekerjaan_suami' => ['required', 'string', 'max:100'],
                'alamat_suami' => ['required', 'string', 'max:255'],
                'nama_istri' => ['required', 'string', 'max:150'],
                'binti_istri' => ['required', 'string', 'max:150'],
                'nik_istri' => ['required', 'digits:16'],
                'tempat_lahir_istri' => ['required', 'string', 'max:100'],
                'tanggal_lahir_istri' => ['required', 'date'],
                'pekerjaan_istri' => ['required', 'string', 'max:100'],
                'alamat_istri' => ['required', 'string', 'max:255'],
            ];
        } elseif ($template === 'n5') {
            $rules += [
                // Ayah Kandung
                'nama_ayah' => ['required', 'string', 'max:150'],
                'bin_ayah' => ['nullable', 'string', 'max:150'],
                'nik_ayah' => ['required', 'digits:16'],
                'tempat_lahir_ayah' => ['required', 'string', 'max:100'],
                'tanggal_lahir_ayah' => ['required', 'date'],
                'kewarganegaraan_ayah' => ['nullable', 'string', 'max:50'],
                'agama_ayah' => ['nullable', 'string', 'max:50'],
                'pekerjaan_ayah' => ['required', 'string', 'max:100'],
                'alamat_ayah' => ['required', 'string', 'max:255'],

                // Ibu Kandung
                'nama_ibu' => ['required', 'string', 'max:150'],
                'binti_ibu' => ['nullable', 'string', 'max:150'],
                'nik_ibu' => ['required', 'digits:16'],
                'tempat_lahir_ibu' => ['required', 'string', 'max:100'],
                'tanggal_lahir_ibu' => ['required', 'date'],
                'kewarganegaraan_ibu' => ['nullable', 'string', 'max:50'],
                'agama_ibu' => ['nullable', 'string', 'max:50'],
                'pekerjaan_ibu' => ['required', 'string', 'max:100'],
                'alamat_ibu' => ['required', 'string', 'max:255'],

                // Anak Kandung
                'nama_anak' => ['required', 'string', 'max:150'],
                'bin_binti_anak' => ['nullable', 'string', 'max:150'],
                'nik_anak' => ['required', 'digits:16'],
                'tempat_lahir_anak' => ['required', 'string', 'max:100'],
                'tanggal_lahir_anak' => ['required', 'date'],
                'kewarganegaraan_anak' => ['nullable', 'string', 'max:50'],
                'agama_anak' => ['nullable', 'string', 'max:50'],
                'pekerjaan_anak' => ['required', 'string', 'max:100'],
                'alamat_anak' => ['required', 'string', 'max:255'],

                // Calon Pasangan
                'nama_pasangan' => ['required', 'string', 'max:150'],
                'binti_pasangan' => ['nullable', 'string', 'max:150'],
                'nik_pasangan' => ['required', 'digits:16'],
                'tempat_lahir_pasangan' => ['required', 'string', 'max:100'],
                'tanggal_lahir_pasangan' => ['required', 'date'],
                'kewarganegaraan_pasangan' => ['nullable', 'string', 'max:50'],
                'agama_pasangan' => ['nullable', 'string', 'max:50'],
                'pekerjaan_pasangan' => ['required', 'string', 'max:100'],
                'alamat_pasangan' => ['required', 'string', 'max:255'],
            ];
        } elseif ($template === 'catin') {
            $rules += [
                'nama_istri' => ['required', 'string', 'max:150'],
                'nik_istri' => ['nullable', 'digits:16'],
                'tempat_lahir_istri' => ['required', 'string', 'max:100'],
                'tanggal_lahir_istri' => ['required', 'date'],
                'pekerjaan_istri' => ['required', 'string', 'max:100'],
                'alamat_istri' => ['required', 'string', 'max:255'],
                'nama_suami' => ['required', 'string', 'max:150'],
                'nik_suami' => ['nullable', 'digits:16'],
                'tempat_lahir_suami' => ['required', 'string', 'max:100'],
                'tanggal_lahir_suami' => ['required', 'date'],
                'pekerjaan_suami' => ['required', 'string', 'max:100'],
                'alamat_suami' => ['required', 'string', 'max:255'],
            ];
        } elseif ($template === 'sku') {
            $rawSkuSub = $request->input('sku_subformat', 'offline');
            $skuSubformat = in_array($rawSkuSub, ['online', 'oss']) ? 'online' : 'offline';

            $rules += [
                'sku_subformat' => ['nullable', 'in:offline,online,oss,konvensional'],
                'nama' => ['required', 'string', 'max:150'],
                'nik' => ['required', 'digits:16'],
                'alamat' => ['required', 'string', 'max:255'],
            ];

            if ($skuSubformat === 'offline') {
                $rules += [
                    'tempat_lahir' => ['required', 'string', 'max:100'],
                    'tanggal_lahir' => ['required', 'date'],
                    'pekerjaan' => ['required', 'string', 'max:100'],
                    'nip' => ['nullable', 'string', 'max:50'],
                    'jabatan' => ['nullable', 'string', 'max:100'],
                    'pejabat_nama' => ['nullable', 'string', 'max:150'],
                    'pejabat_nip' => ['nullable', 'string', 'max:50'],
                    'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
                    'jenis_usaha' => ['required', 'string', 'max:150'],
                    'alamat_usaha' => ['required', 'string', 'max:255'],
                    'keperluan_usaha' => ['nullable', 'string', 'max:255'],
                ];
            } else {
                $rules += [
                    'nama_usaha' => ['required', 'string', 'max:150'],
                    'alamat_usaha' => ['required', 'string', 'max:255'],
                    'kbli' => ['nullable', 'string', 'max:20'],
                    'deskripsi_kbli' => ['nullable', 'string', 'max:500'],
                    'email_pemohon' => ['nullable', 'string', 'max:150'],
                    'password_email' => ['nullable', 'string', 'max:100'],
                    'desa_kelurahan' => ['nullable', 'string', 'max:100'],
                    'kecamatan' => ['nullable', 'string', 'max:100'],
                    'kabupaten_kota' => ['nullable', 'string', 'max:100'],
                    'modal_usaha' => ['nullable', 'string', 'max:100'],
                    'kapasitas' => ['nullable', 'string', 'max:100'],
                    'luas_tempat' => ['nullable', 'string', 'max:50'],
                    'status_tempat' => ['nullable', 'string', 'max:50'],
                ];
            }
        } elseif ($template === 'sktm') {
            $rawSub = $request->input('sktm_subformat', 'bpjs');
            $subformat = match($rawSub) {
                'keluarga', 'bpjs' => 'bpjs',
                'dengan_ortu', 'pelajar' => 'pelajar',
                'perorangan', 'umum' => 'umum',
                default => 'bpjs',
            };
            $isBpjs = ($subformat === 'bpjs');
            $rules += [
                'sktm_subformat' => ['nullable', 'in:bpjs,pelajar,umum,perorangan,dengan_ortu,keluarga'],
                'nama' => [$isBpjs ? 'nullable' : 'required', 'string', 'max:150'],
                'nik' => ['nullable', 'digits:16'],
                'tempat_lahir' => [$isBpjs ? 'nullable' : 'required', 'string', 'max:100'],
                'tanggal_lahir' => [$isBpjs ? 'nullable' : 'required', 'date'],
                'agama' => ['nullable', 'string', 'max:50'],
                'pekerjaan' => ['nullable', 'string', 'max:100'],
                'lingkungan' => ['nullable', 'string', 'max:100'],
                'pejabat_nama' => ['nullable', 'string', 'max:150'],
                'pejabat_nip' => ['nullable', 'string', 'max:50'],
                'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
                'alamat' => ['nullable', 'string', 'max:255'],
                'keperluan_sktm' => ['nullable', 'string', 'max:255'],
                'nama_ayah_sktm' => ['nullable', 'string', 'max:150'],
                'pekerjaan_ayah_sktm' => ['nullable', 'string', 'max:100'],
                'nama_ibu_sktm' => ['nullable', 'string', 'max:150'],
                'pekerjaan_ibu_sktm' => ['nullable', 'string', 'max:100'],
                'anggota_keluarga' => ['nullable', 'array', 'max:20'],
                'anggota_keluarga.*.nama' => ['nullable', 'string', 'max:150'],
                'anggota_keluarga.*.alamat' => ['nullable', 'string', 'max:255'],
                'anggota_keluarga.*.ttl' => ['nullable', 'string', 'max:150'],
            ];
        } elseif ($template === 'kematian') {
            $rules += [
                'nama_almarhum' => ['required', 'string', 'max:150'],
                'umur_almarhum' => ['required', 'regex:/^\d{1,3}$/'],
                'alamat_almarhum' => ['required', 'string', 'max:255'],
                'hari_meninggal' => ['required', 'string', 'max:50'],
                'tanggal_meninggal' => ['required', 'date'],
                'tempat_meninggal' => ['required', 'string', 'max:150'],
                'sebab_meninggal' => ['required', 'string', 'max:150'],
                'nama_pelapor' => ['required', 'string', 'max:150'],
                'nik_pelapor' => ['required', 'digits:16'],
                'hubungan_pelapor' => ['required', 'string', 'max:100'],
                'pejabat_nama' => ['nullable', 'string', 'max:150'],
                'pejabat_nip' => ['nullable', 'string', 'max:50'],
                'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
            ];
        } elseif ($template === 'hilang') {
            $rules += [
                'nama' => ['required', 'string', 'max:150'],
                'nik' => ['nullable', 'digits:16'],
                'tempat_lahir' => ['required', 'string', 'max:100'],
                'tanggal_lahir' => ['required', 'date'],
                'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
                'agama' => ['nullable', 'string', 'max:50'],
                'pekerjaan' => ['nullable', 'string', 'max:100'],
                'alamat' => ['required', 'string', 'max:255'],
                'lingkungan' => ['nullable', 'string', 'max:100'],
                'barang_hilang' => ['required', 'string', 'max:200'],
                'nomor_dokumen_hilang' => ['nullable', 'string', 'max:100'],
                'lokasi_kehilangan' => ['required', 'string', 'max:255'],
                'pejabat_nama' => ['nullable', 'string', 'max:150'],
                'pejabat_nip' => ['nullable', 'string', 'max:50'],
                'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
            ];
        } elseif ($template === 'tidak_berada') {
            $rules += [
                'nama' => ['required', 'string', 'max:150'],
                'nik' => ['nullable', 'digits:16'],
                'tempat_lahir' => ['required', 'string', 'max:100'],
                'tanggal_lahir' => ['required', 'date'],
                'alamat' => ['required', 'string', 'max:255'],
                'pekerjaan' => ['required', 'string', 'max:100'],
                'lingkungan' => ['nullable', 'string', 'max:100'],
                'lokasi_sekarang' => ['required', 'string', 'max:150'],
                'keterangan_keberadaan' => ['nullable', 'string', 'max:255'],
                'pejabat_nama' => ['nullable', 'string', 'max:150'],
                'pejabat_nip' => ['nullable', 'string', 'max:50'],
                'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
            ];
        } elseif ($template === 'rekomendasi') {
            $rules += [
                'nama_ketua' => ['required', 'string', 'max:150'],
                'nik' => ['nullable', 'digits:16'],
                'hari_tgl_kegiatan' => ['required', 'string', 'max:150'],
                'tempat_pelaksanaan' => ['required', 'string', 'max:255'],
                'kegiatan' => ['required', 'string', 'max:255'],
                'tembusan' => ['nullable', 'string', 'max:255'],
                'pejabat_nama' => ['nullable', 'string', 'max:150'],
                'pejabat_nip' => ['nullable', 'string', 'max:50'],
                'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
            ];
        } elseif ($template === 'pekerjaan') {
            $rules += [
                'nama' => ['required', 'string', 'max:150'],
                'nik' => ['nullable', 'digits:16'],
                'tempat_lahir' => ['required', 'string', 'max:100'],
                'tanggal_lahir' => ['required', 'date'],
                'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
                'agama' => ['nullable', 'string', 'max:50'],
                'pekerjaan_lama' => ['required', 'string', 'max:100'],
                'pekerjaan_sekarang' => ['required', 'string', 'max:100'],
                'alamat' => ['required', 'string', 'max:255'],
                'lingkungan' => ['nullable', 'string', 'max:100'],
                'pejabat_nama' => ['nullable', 'string', 'max:150'],
                'pejabat_nip' => ['nullable', 'string', 'max:50'],
                'pejabat_jabatan' => ['nullable', 'string', 'max:100'],
            ];
        }

        $validated = $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'digits' => ':attribute harus terdiri dari :digits digit angka.',
            'numeric' => ':attribute harus berupa angka.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'email' => ':attribute harus berupa alamat email yang valid.',
            'max' => 'Ukuran atau panjang :attribute melebihi batas maksimal.',
            'mimes' => 'Format :attribute harus sesuai ketentuan.',
            'in' => 'Pilihan :attribute tidak valid.',
            'nik.required' => 'NIK pemohon wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik_suami.required' => 'NIK Calon Suami wajib diisi.',
            'nik_suami.digits' => 'NIK Calon Suami harus terdiri dari 16 digit angka.',
            'nik_istri.required' => 'NIK Calon Istri wajib diisi.',
            'nik_istri.digits' => 'NIK Calon Istri harus terdiri dari 16 digit angka.',
            'nik_ayah.digits' => 'NIK Ayah harus terdiri dari 16 digit angka.',
            'nik_ibu.digits' => 'NIK Ibu harus terdiri dari 16 digit angka.',
            'nama.required' => 'Nama pemohon wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi untuk pelacakan surat.',
            'lampiran.max' => 'Ukuran berkas lampiran maksimal 5MB.',
        ], [
            'nik_suami' => 'NIK Calon Suami',
            'nik_istri' => 'NIK Calon Istri',
            'nama_suami' => 'Nama Calon Suami',
            'nama_istri' => 'Nama Calon Istri',
            'nik_ayah' => 'NIK Ayah',
            'nik_ibu' => 'NIK Ibu',
            'no_hp' => 'Nomor WhatsApp / HP',
            'lampiran' => 'Berkas Lampiran',
            'berkas_akta_kelahiran' => 'Berkas Akta Kelahiran',
            'berkas_pas_foto' => 'Berkas Pas Foto',
            'berkas_persetujuan_catin' => 'Berkas Persetujuan Calon Mempelai',
            'berkas_pengantar_kelurahan' => 'Berkas Pengantar Kelurahan',
        ]);

        // Ambil data user yang sedang login beserta record warga miliknya
        $authUser = (app()->bound('request') && auth()->guard()->hasUser()) ? auth()->user() : null;
        $authWarga = $authUser ? ($authUser->warga ?? Warga::where('user_id', $authUser->id_user)->first()) : null;
        $userGender = $authWarga?->jenis_kelamin ?? 'Laki-laki';
        $isUserFemale = ($userGender === 'Perempuan');

        $cleanKewarganegaraan = function ($val): string {
            $v = strtoupper(trim((string) ($val ?? 'WNI')));
            return ($v === 'WNA' || str_contains($v, 'ASING')) ? 'WNA' : 'WNI';
        };

        $cleanAgama = function ($val): string {
            if (empty($val)) return 'Islam';
            $v = ucfirst(strtolower(trim((string) $val)));
            $allowed = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'];
            return in_array($v, $allowed) ? $v : 'Islam';
        };

        // Tentukan identitas utama pemohon dan pasangan berdasarkan jenis kelamin pengguna yang login
        if ($template === 'catin' || $template === 'n2' || $template === 'n4') {
            if ($isUserFemale) {
                // Pengguna adalah Perempuan (Calon Istri)
                $namaPemohon = $request->input('nama_istri') ?? $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
                $nikPemohon = $request->input('nik_istri') ?? $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
                $jenisKelamin = 'Perempuan';
                $tempatLahir = $request->input('tempat_lahir_istri') ?? $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Palanro';
                $tanggalLahir = $request->input('tanggal_lahir_istri') ?? $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '2000-01-01');
                $pekerjaan = $request->input('pekerjaan_istri') ?? $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
                $alamat = $request->input('alamat_istri') ?? $request->input('alamat') ?? $authWarga?->alamat ?? 'Kelurahan Palanro';
                $statusPernikahan = $request->input('status_pernikahan') ?? $authWarga?->status_pernikahan ?? 'perawan';

                $namaPasangan = $request->input('nama_suami');
                $nikPasangan = $request->input('nik_suami');
                $tempatLahirPasangan = $request->input('tempat_lahir_suami');
                $tglLahirPasangan = $request->input('tanggal_lahir_suami');
                $pekerjaanPasangan = $request->input('pekerjaan_suami');
                $alamatPasangan = $request->input('alamat_suami');
            } else {
                // Pengguna adalah Laki-laki (Calon Suami)
                $namaPemohon = $request->input('nama_suami') ?? $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
                $nikPemohon = $request->input('nik_suami') ?? $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
                $jenisKelamin = 'Laki-laki';
                $tempatLahir = $request->input('tempat_lahir_suami') ?? $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Barru';
                $tanggalLahir = $request->input('tanggal_lahir_suami') ?? $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '2000-01-01');
                $pekerjaan = $request->input('pekerjaan_suami') ?? $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
                $alamat = $request->input('alamat_suami') ?? $request->input('alamat') ?? $authWarga?->alamat ?? 'Kelurahan Palanro';
                $statusPernikahan = $request->input('status_pernikahan') ?? $authWarga?->status_pernikahan ?? 'jejaka';

                $namaPasangan = $request->input('nama_istri');
                $nikPasangan = $request->input('nik_istri');
                $tempatLahirPasangan = $request->input('tempat_lahir_istri');
                $tglLahirPasangan = $request->input('tanggal_lahir_istri');
                $pekerjaanPasangan = $request->input('pekerjaan_istri');
                $alamatPasangan = $request->input('alamat_istri');
            }
        } elseif ($template === 'n5') {
            // Model N5: Anak yang diberi izin nikah
            $namaPemohon = $request->input('nama_anak') ?? $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik_anak') ?? $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $userGender;
            $tempatLahir = $request->input('tempat_lahir_anak') ?? $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Palanro';
            $tanggalLahir = $request->input('tanggal_lahir_anak') ?? $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '2000-01-01');
            $pekerjaan = $request->input('pekerjaan_anak') ?? $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
            $alamat = $request->input('alamat_anak') ?? $request->input('alamat') ?? $authWarga?->alamat ?? 'Kelurahan Palanro';
            $statusPernikahan = $request->input('status_pernikahan') ?? $authWarga?->status_pernikahan ?? ($isUserFemale ? 'perawan' : 'jejaka');

            $namaPasangan = $request->input('nama_pasangan');
            $nikPasangan = $request->input('nik_pasangan');
            $tempatLahirPasangan = $request->input('tempat_lahir_pasangan');
            $tglLahirPasangan = $request->input('tanggal_lahir_pasangan');
            $pekerjaanPasangan = $request->input('pekerjaan_pasangan');
            $alamatPasangan = $request->input('alamat_pasangan');
        } elseif ($template === 'sku') {
            // Surat Keterangan Usaha (SKU)
            $namaPemohon = $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $request->input('jenis_kelamin') ?? $userGender;
            $tempatLahir = $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Barru';
            $tanggalLahir = $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '1985-01-01');
            $pekerjaan = $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
            $alamat = $request->input('alamat') ?? $authWarga?->alamat ?? 'Kelurahan Palanro';
            $statusPernikahan = $authWarga?->status_pernikahan ?? 'beristri';
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } elseif ($template === 'sktm') {
            // Surat Keterangan Tidak Mampu (SKTM)
            $firstAnggotaNama = $request->input('anggota_keluarga.0.nama');
            $namaPemohon = $request->input('nama') ?? $firstAnggotaNama ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $request->input('jenis_kelamin') ?? $userGender;
            $tempatLahir = $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Barru';
            $tanggalLahir = $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '1985-01-01');
            $pekerjaan = $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Warga';
            $alamat = $request->input('alamat') ?? $request->input('lingkungan') ?? $authWarga?->alamat ?? 'Palanro Utara';
            $statusPernikahan = $authWarga?->status_pernikahan ?? ($isUserFemale ? 'perawan' : 'jejaka');
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } elseif ($template === 'kematian') {
            // Surat Keterangan Kematian
            $namaPemohon = $request->input('nama_pelapor') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik_pelapor') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $userGender;
            $tempatLahir = 'Palanro';
            $tanggalLahir = '1985-01-01';
            $pekerjaan = 'Warga Kelurahan';
            $alamat = $request->input('alamat_almarhum') ?? $authWarga?->alamat ?? 'Kelurahan Palanro';
            $statusPernikahan = 'beristri';
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } elseif ($template === 'hilang') {
            // Surat Keterangan Pengantar Hilang
            $namaPemohon = $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $request->input('jenis_kelamin') ?? $userGender;
            $tempatLahir = $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Parengki';
            $tanggalLahir = $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '1962-12-31');
            $pekerjaan = $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
            $alamat = $request->input('alamat') ?? $authWarga?->alamat ?? 'Kampung Baru, Kel. Palanro';
            $statusPernikahan = $authWarga?->status_pernikahan ?? 'beristri';
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } elseif ($template === 'tidak_berada') {
            // Surat Keterangan Tidak Berada Di Tempat
            $namaPemohon = $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $request->input('jenis_kelamin') ?? $userGender;
            $tempatLahir = $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Simae';
            $tanggalLahir = $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '1983-03-07');
            $pekerjaan = $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
            $alamat = $request->input('alamat') ?? $authWarga?->alamat ?? 'Pekkae, Kel. Palanro';
            $statusPernikahan = $authWarga?->status_pernikahan ?? 'beristri';
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } elseif ($template === 'rekomendasi') {
            // Surat Rekomendasi Kegiatan
            $namaPemohon = $request->input('nama_ketua') ?? $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $userGender;
            $tempatLahir = $authWarga?->tempat_lahir ?? 'Palanro';
            $tanggalLahir = $authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '1990-01-01';
            $pekerjaan = $authWarga?->pekerjaan ?? 'Wiraswasta';
            $alamat = $authWarga?->alamat ?? 'Kelurahan Palanro';
            $statusPernikahan = 'beristri';
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } elseif ($template === 'pekerjaan') {
            // Surat Keterangan Pekerjaan
            $namaPemohon = $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $request->input('jenis_kelamin') ?? $userGender;
            $tempatLahir = $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Nepo';
            $tanggalLahir = $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '1936-07-01');
            $pekerjaan = $request->input('pekerjaan_sekarang') ?? $authWarga?->pekerjaan ?? 'Tidak Bekerja';
            $alamat = $request->input('alamat') ?? $authWarga?->alamat ?? 'Palanro Selatan';
            $statusPernikahan = $authWarga?->status_pernikahan ?? 'beristri';
            $namaPasangan = null;
            $nikPasangan = null;
            $tempatLahirPasangan = null;
            $tglLahirPasangan = null;
            $pekerjaanPasangan = null;
            $alamatPasangan = null;
        } else {
            // Model N1 / default
            $namaPemohon = $request->input('nama') ?? $authWarga?->nama ?? $authUser?->nama;
            $nikPemohon = $request->input('nik') ?? $authWarga?->nik ?? ('731105' . date('ymd') . rand(1000, 9999));
            $jenisKelamin = $request->input('jenis_kelamin') ?? $userGender;
            $tempatLahir = $request->input('tempat_lahir') ?? $authWarga?->tempat_lahir ?? 'Barru';
            $tanggalLahir = $request->input('tanggal_lahir') ?? ($authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '2000-01-01');
            $pekerjaan = $request->input('pekerjaan') ?? $authWarga?->pekerjaan ?? 'Wiraswasta';
            $alamat = $request->input('alamat') ?? $authWarga?->alamat ?? 'Kelurahan Palanro';
            $statusPernikahan = $request->input('status_pernikahan') ?? $authWarga?->status_pernikahan ?? ($isUserFemale ? 'perawan' : 'jejaka');

            $namaPasangan = $request->input('nama_pasangan');
            $nikPasangan = $request->input('nik_pasangan');
            $tempatLahirPasangan = $request->input('tempat_lahir_pasangan');
            $tglLahirPasangan = $request->input('tanggal_lahir_pasangan');
            $pekerjaanPasangan = $request->input('pekerjaan_pasangan');
            $alamatPasangan = $request->input('alamat_pasangan');
        }

        // Gunakan data warga milik user login; tolak pengambilalihan NIK milik warga lain
        $warga = $authWarga;
        if (! $warga && $nikPemohon && Warga::where('nik', $nikPemohon)->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nik' => 'NIK tersebut sudah terdaftar pada data warga lain. Silakan hubungi admin kelurahan untuk penautan akun.']);
        }

        $wargaPayload = [
            'nama' => $namaPemohon,
            'nik' => $nikPemohon,
            'jenis_kelamin' => in_array($jenisKelamin, ['Laki-laki', 'Perempuan']) ? $jenisKelamin : 'Laki-laki',
            'tempat_lahir' => $tempatLahir,
            'tanggal_lahir' => $tanggalLahir,
            'kewarganegaraan' => $cleanKewarganegaraan($request->input('kewarganegaraan') ?? $request->input('kewarganegaraan_anak')),
            'pekerjaan' => $pekerjaan,
            'agama' => $cleanAgama($request->input('agama') ?? $request->input('agama_anak')),
            'alamat' => $alamat,
            'no_hp' => $validated['no_hp'],
            'status_pernikahan' => in_array($statusPernikahan, ['jejaka', 'duda', 'beristri', 'perawan', 'janda']) ? $statusPernikahan : ($isUserFemale ? 'perawan' : 'jejaka'),
        ];

        if ($authUser && empty($warga?->user_id)) {
            $wargaPayload['user_id'] = $authUser->id_user;
        }

        if ($request->filled('binti') || $request->filled('binti_istri') || $request->filled('bin_suami') || $request->filled('bin_binti_anak')) {
            $wargaPayload['binti'] = $request->input('bin_binti_anak') ?? ($request->input('binti') ?? ($isUserFemale ? $request->input('binti_istri') : $request->input('bin_suami')));
        }
        if ($request->filled('nama_istri_suami_terdahulu')) {
            $wargaPayload['nama_istri_suami_terdahulu'] = $request->input('nama_istri_suami_terdahulu');
        }

        // Simpan data Ayah ke Profile Warga
        if ($request->filled('nama_ayah')) {
            $wargaPayload['nama_ayah'] = $request->input('nama_ayah');
            if ($request->filled('nik_ayah')) $wargaPayload['nik_ayah'] = $request->input('nik_ayah');
            if ($request->filled('tempat_lahir_ayah')) $wargaPayload['tempat_lahir_ayah'] = $request->input('tempat_lahir_ayah');
            if ($request->filled('tanggal_lahir_ayah')) $wargaPayload['tanggal_lahir_ayah'] = $request->input('tanggal_lahir_ayah');
            if ($request->filled('kewarganegaraan_ayah')) $wargaPayload['kewarganegaraan_ayah'] = $cleanKewarganegaraan($request->input('kewarganegaraan_ayah'));
            if ($request->filled('agama_ayah')) $wargaPayload['agama_ayah'] = $cleanAgama($request->input('agama_ayah'));
            if ($request->filled('pekerjaan_ayah')) $wargaPayload['pekerjaan_ayah'] = $request->input('pekerjaan_ayah');
            if ($request->filled('alamat_ayah')) $wargaPayload['alamat_ayah'] = $request->input('alamat_ayah');
        }

        // Simpan data Ibu ke Profile Warga
        if ($request->filled('nama_ibu')) {
            $wargaPayload['nama_ibu'] = $request->input('nama_ibu');
            if ($request->filled('nik_ibu')) $wargaPayload['nik_ibu'] = $request->input('nik_ibu');
            if ($request->filled('tempat_lahir_ibu')) $wargaPayload['tempat_lahir_ibu'] = $request->input('tempat_lahir_ibu');
            if ($request->filled('tanggal_lahir_ibu')) $wargaPayload['tanggal_lahir_ibu'] = $request->input('tanggal_lahir_ibu');
            if ($request->filled('kewarganegaraan_ibu')) $wargaPayload['kewarganegaraan_ibu'] = $cleanKewarganegaraan($request->input('kewarganegaraan_ibu'));
            if ($request->filled('agama_ibu')) $wargaPayload['agama_ibu'] = $cleanAgama($request->input('agama_ibu'));
            if ($request->filled('pekerjaan_ibu')) $wargaPayload['pekerjaan_ibu'] = $request->input('pekerjaan_ibu');
            if ($request->filled('alamat_ibu')) $wargaPayload['alamat_ibu'] = $request->input('alamat_ibu');
        }

        $userId = $authUser?->id_user;

        if (! $warga) {
            $wargaPayload['id_warga'] = 'WRG-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            $wargaPayload['user_id'] = $userId;
            $warga = Warga::create($wargaPayload);
        } else {
            $warga->update($wargaPayload);
        }

        // Sinkronisasi nama pada akun pengguna jika login
        if ($authUser && $namaPemohon && $authUser->nama !== $namaPemohon) {
            $authUser->update(['nama' => $namaPemohon]);
        }

        // Handle upload berkas lampiran umum dan berkas khusus Model N2
        $lampiranPath = null;
        $lampiranDetails = [];

        if ($request->hasFile('berkas_pengantar_kelurahan')) {
            $p = $request->file('berkas_pengantar_kelurahan')->store('lampiran_surat', 'local');
            $lampiranDetails[] = "Pengantar Kelurahan (Model N1): " . basename($p);
            if (!$lampiranPath) {
                $lampiranPath = $p;
            }
        }
        if ($request->hasFile('berkas_persetujuan_catin')) {
            $p = $request->file('berkas_persetujuan_catin')->store('lampiran_surat', 'local');
            $lampiranDetails[] = "Persetujuan Catin (Model N4): " . basename($p);
            if (!$lampiranPath) {
                $lampiranPath = $p;
            }
        }
        if ($request->hasFile('berkas_akta_kelahiran')) {
            $p = $request->file('berkas_akta_kelahiran')->store('lampiran_surat', 'local');
            $lampiranDetails[] = "Akta Kelahiran: " . basename($p);
            if (!$lampiranPath) {
                $lampiranPath = $p;
            }
        }
        if ($request->hasFile('berkas_pas_foto')) {
            $p = $request->file('berkas_pas_foto')->store('lampiran_surat', 'local');
            $lampiranDetails[] = "Pas Foto 2x3 Latar Biru: " . basename($p);
            if (!$lampiranPath) {
                $lampiranPath = $p;
            }
        }
        if ($request->hasFile('lampiran')) {
            $p = $request->file('lampiran')->store('lampiran_surat', 'local');
            $lampiranDetails[] = "Berkas Pendukung: " . basename($p);
            if (!$lampiranPath) {
                $lampiranPath = $p;
            }
        }

        // Susun teks keperluan terstruktur untuk surat resmi
        $namaPasangan = $request->input('nama_pasangan') 
            ?? ($template === 'n2' || $template === 'n4' || $template === 'catin' ? $request->input('nama_istri') : null);

        $nikPasangan = $request->input('nik_pasangan') 
            ?? ($template === 'n2' || $template === 'n4' || $template === 'catin' ? $request->input('nik_istri') : null);

        $tempatLahirPasangan = $request->input('tempat_lahir_pasangan') 
            ?? ($template === 'n2' || $template === 'n4' || $template === 'catin' ? $request->input('tempat_lahir_istri') : null);

        $tglLahirPasangan = $request->input('tanggal_lahir_pasangan') 
            ?? ($template === 'n2' || $template === 'n4' || $template === 'catin' ? $request->input('tanggal_lahir_istri') : null);

        $pekerjaanPasangan = $request->input('pekerjaan_pasangan') 
            ?? ($template === 'n2' || $template === 'n4' || $template === 'catin' ? $request->input('pekerjaan_istri') : null);

        $alamatPasangan = $request->input('alamat_pasangan') 
            ?? ($template === 'n2' || $template === 'n4' || $template === 'catin' ? $request->input('alamat_istri') : null);

        $bintiPasangan = $request->input('binti_pasangan') ?? $request->input('binti_istri');

        if ($template === 'sku') {
            $keperluanText = "Pengajuan Surat Keterangan Usaha (SKU) untuk Usaha " . $request->input('jenis_usaha', 'Jual Minuman') . " di " . $request->input('alamat_usaha', $alamat) . ". Keperluan: " . ($request->input('keperluan_usaha') ?: 'Administrasi Perbankan / KUR');
        } elseif ($template === 'sktm') {
            $keperluanText = "Pengajuan Surat Keterangan Tidak Mampu (SKTM). Format: " . $request->input('sktm_subformat', 'perorangan') . ". Keperluan: " . ($request->input('keperluan_sktm') ?: 'Persyaratan Beasiswa & Keringanan Biaya Pendidikan');
        } elseif ($template === 'kematian') {
            $keperluanText = "Pengajuan Surat Keterangan Kematian atas nama Almarhum: " . $request->input('nama_almarhum', '-') . ", meninggal pada " . $request->input('hari_meninggal', '-') . ", " . $request->input('tanggal_meninggal', '-') . " di " . $request->input('tempat_meninggal', '') . ". Pelapor: " . $request->input('nama_pelapor', '-');
        } elseif ($template === 'hilang') {
            $keperluanText = "Pengajuan Surat Keterangan Pengantar Hilang untuk kehilangan " . $request->input('barang_hilang', 'Dokumen/Barang') . ($request->filled('nomor_dokumen_hilang') ? " (Nomor: " . $request->input('nomor_dokumen_hilang') . ")" : "") . " di " . $request->input('lokasi_kehilangan', 'sekitar Kelurahan Palanro');
        } elseif ($template === 'tidak_berada') {
            $keperluanText = "Pengajuan Surat Keterangan Tidak Berada Di Tempat. Keterangan: " . ($request->input('keterangan_keberadaan') ?: ('Sedang berada di ' . $request->input('lokasi_sekarang', 'Luar Daerah')));
        } elseif ($template === 'rekomendasi') {
            $keperluanText = "Pengajuan Surat Rekomendasi Kegiatan: " . $request->input('kegiatan', 'Kegiatan Masyarakat') . " di " . $request->input('tempat_pelaksanaan', 'Wilayah Kelurahan Palanro');
        } elseif ($template === 'pekerjaan') {
            $keperluanText = "Pengajuan Surat Keterangan Pekerjaan: Perubahan status pekerjaan dari " . $request->input('pekerjaan_lama', 'Petani') . " menjadi " . $request->input('pekerjaan_sekarang', 'Tidak Bekerja');
        } else {
            $keperluanText = $request->input('keperluan', 'Persyaratan pernikahan resmi di Kantor Urusan Agama (KUA) Kecamatan Mallusetasi.');
        }

        if ($namaPasangan) {
            $partnerInfo = "\n\n[DATA PASANGAN]: " . $namaPasangan;
            if ($nikPasangan) {
                $partnerInfo .= " (NIK: " . $nikPasangan . ")";
            }
            if ($tempatLahirPasangan || $tglLahirPasangan) {
                $partnerInfo .= ", TTL: " . ($tempatLahirPasangan ?? '-') . ", " . ($tglLahirPasangan ?? '-');
            }
            if ($request->filled('kewarganegaraan_pasangan')) {
                $partnerInfo .= ", Kewarganegaraan: " . $request->input('kewarganegaraan_pasangan');
            }
            if ($request->filled('agama_pasangan')) {
                $partnerInfo .= ", Agama: " . $request->input('agama_pasangan');
            }
            if ($pekerjaanPasangan) {
                $partnerInfo .= ", Pekerjaan: " . $pekerjaanPasangan;
            }
            if ($alamatPasangan) {
                $partnerInfo .= ", Alamat: " . $alamatPasangan;
            }
            if ($bintiPasangan) {
                $partnerInfo .= ", Binti: " . $bintiPasangan;
            }
            if ($request->filled('hari_tgl_akad')) {
                $partnerInfo .= "\n[JADWAL AKAD]: " . $request->input('hari_tgl_akad');
            }
            if ($request->filled('tempat_akad')) {
                $partnerInfo .= "\n[TEMPAT AKAD]: " . $request->input('tempat_akad');
            }
            $keperluanText .= $partnerInfo;
        }

        if ($request->filled('bin_ayah')) {
            $keperluanText .= "\n[DATA AYAH]: Bin: " . $request->input('bin_ayah');
        }
        if ($request->filled('binti_ibu')) {
            $keperluanText .= "\n[DATA IBU]: Binti: " . $request->input('binti_ibu');
        }
        if ($request->filled('bin_binti_anak')) {
            $keperluanText .= "\n[DATA ANAK]: Bin/Binti: " . $request->input('bin_binti_anak');
        }

        if (!empty($lampiranDetails)) {
            $keperluanText .= "\n\n[BERKAS PERSYARATAN TERUNGGAH]:\n- " . implode("\n- ", $lampiranDetails);
        }

        $rawSkuSub = $request->input('sku_subformat', 'offline');
        $normalizedSkuSub = in_array($rawSkuSub, ['online', 'oss']) ? 'online' : 'offline';

        $rawSktmSub = $request->input('sktm_subformat', 'bpjs');
        $normalizedSktmSub = match($rawSktmSub) {
            'keluarga', 'bpjs' => 'bpjs',
            'dengan_ortu', 'pelajar' => 'pelajar',
            'perorangan', 'umum' => 'umum',
            default => 'bpjs',
        };
        $isPelajarSktm = ($normalizedSktmSub === 'pelajar');

        // Susun payload formulir lengkap agar terbaca 100% presisi tanpa fallback data dummy
        $formData = [
            'template_slug' => $template,
            'jenis_surat' => $validated['jenis_surat'],
            'no_hp' => $validated['no_hp'],
            'pemohon' => [
                'nama' => $namaPemohon,
                'nik' => $nikPemohon,
                'jenis_kelamin' => $jenisKelamin,
                'tempat_lahir' => $tempatLahir,
                'tanggal_lahir' => $tanggalLahir,
                'kewarganegaraan' => $cleanKewarganegaraan($request->input('kewarganegaraan') ?? $request->input('kewarganegaraan_anak')),
                'agama' => $request->input('agama', 'Islam'),
                'pekerjaan' => $pekerjaan,
                'alamat' => $alamat,
                'status_pernikahan' => $statusPernikahan,
                'binti' => $request->input('binti'),
                'nama_istri_suami_terdahulu' => $request->input('nama_istri_suami_terdahulu'),
            ],
            'catin' => [
                'istri' => [
                    'nama' => $request->input('nama_istri', '-'),
                    'nik' => $request->input('nik_istri', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_istri', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_istri', '-'),
                    'pekerjaan' => $request->input('pekerjaan_istri', '-'),
                    'alamat' => $request->input('alamat_istri', '-'),
                ],
                'suami' => [
                    'nama' => $request->input('nama_suami', '-'),
                    'nik' => $request->input('nik_suami', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_suami', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_suami', '-'),
                    'pekerjaan' => $request->input('pekerjaan_suami', '-'),
                    'alamat' => $request->input('alamat_suami', '-'),
                ],
            ],
            'n2' => [
                'suami' => [
                    'nama' => $request->input('nama_suami', '-'),
                    'nik' => $request->input('nik_suami', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_suami', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_suami', '-'),
                    'pekerjaan' => $request->input('pekerjaan_suami', '-'),
                    'alamat' => $request->input('alamat_suami', '-'),
                ],
                'istri' => [
                    'nama' => $request->input('nama_istri', '-'),
                    'nik' => $request->input('nik_istri', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_istri', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_istri', '-'),
                    'pekerjaan' => $request->input('pekerjaan_istri', '-'),
                    'alamat' => $request->input('alamat_istri', '-'),
                ],
                'hari_tgl_akad' => $request->input('hari_tgl_akad', '-'),
                'tempat_akad' => $request->input('tempat_akad', '-'),
            ],
            'n4' => [
                'suami' => [
                    'nama' => $request->input('nama_suami', '-'),
                    'bin' => $request->input('bin_suami', '-'),
                    'nik' => $request->input('nik_suami', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_suami', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_suami', '-'),
                    'pekerjaan' => $request->input('pekerjaan_suami', '-'),
                    'alamat' => $request->input('alamat_suami', '-'),
                ],
                'istri' => [
                    'nama' => $request->input('nama_istri', '-'),
                    'binti' => $request->input('binti_istri', '-'),
                    'nik' => $request->input('nik_istri', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_istri', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_istri', '-'),
                    'pekerjaan' => $request->input('pekerjaan_istri', '-'),
                    'alamat' => $request->input('alamat_istri', '-'),
                ],
            ],
            'n5' => [
                'ayah' => [
                    'nama' => $request->input('nama_ayah', '-'),
                    'bin' => $request->input('bin_ayah', '-'),
                    'nik' => $request->input('nik_ayah', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_ayah', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_ayah', '-'),
                    'kewarganegaraan' => $cleanKewarganegaraan($request->input('kewarganegaraan_ayah')),
                    'agama' => $request->input('agama_ayah', 'Islam'),
                    'pekerjaan' => $request->input('pekerjaan_ayah', '-'),
                    'alamat' => $request->input('alamat_ayah', '-'),
                ],
                'ibu' => [
                    'nama' => $request->input('nama_ibu', '-'),
                    'binti' => $request->input('binti_ibu', '-'),
                    'nik' => $request->input('nik_ibu', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_ibu', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_ibu', '-'),
                    'kewarganegaraan' => $cleanKewarganegaraan($request->input('kewarganegaraan_ibu')),
                    'agama' => $request->input('agama_ibu', 'Islam'),
                    'pekerjaan' => $request->input('pekerjaan_ibu', '-'),
                    'alamat' => $request->input('alamat_ibu', '-'),
                ],
                'anak' => [
                    'nama' => $request->input('nama_anak', '-'),
                    'bin_binti' => $request->input('bin_binti_anak', '-'),
                    'nik' => $request->input('nik_anak', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_anak', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_anak', '-'),
                    'kewarganegaraan' => $cleanKewarganegaraan($request->input('kewarganegaraan_anak')),
                    'agama' => $request->input('agama_anak', 'Islam'),
                    'pekerjaan' => $request->input('pekerjaan_anak', '-'),
                    'alamat' => $request->input('alamat_anak', '-'),
                ],
                'pasangan' => [
                    'nama' => $request->input('nama_pasangan', '-'),
                    'binti' => $request->input('binti_pasangan', '-'),
                    'nik' => $request->input('nik_pasangan', '-'),
                    'tempat_lahir' => $request->input('tempat_lahir_pasangan', '-'),
                    'tanggal_lahir' => $request->input('tanggal_lahir_pasangan', '-'),
                    'kewarganegaraan' => $cleanKewarganegaraan($request->input('kewarganegaraan_pasangan')),
                    'agama' => $request->input('agama_pasangan', 'Islam'),
                    'pekerjaan' => $request->input('pekerjaan_pasangan', '-'),
                    'alamat' => $request->input('alamat_pasangan', '-'),
                ],
            ],
            'sku' => [
                'subformat' => $normalizedSkuSub,
                'nama' => $request->input('nama', $namaPemohon),
                'nik' => $request->input('nik', $nikPemohon),
                'tempat_lahir' => $request->input('tempat_lahir', $tempatLahir),
                'tanggal_lahir' => $request->input('tanggal_lahir', $tanggalLahir),
                'pekerjaan' => $request->input('pekerjaan', $pekerjaan),
                'nip' => $request->input('nip') ?: $request->input('nip_pemilik'),
                'jabatan' => $request->input('jabatan') ?: $request->input('jabatan_pemilik', 'Pemilik Usaha'),
                'pejabat_nama' => 'KHAERUL IHWAN,S.Kom.M.A.P',
                'pejabat_nip' => '19770724 200604 1 015',
                'pejabat_jabatan' => 'LURAH PALANRO',
                'jenis_usaha' => $request->input('jenis_usaha', $request->input('nama_usaha', 'Jual Minuman')),
                'alamat_usaha' => $request->input('alamat_usaha', $alamat),
                'keperluan' => $request->input('keperluan_usaha', $normalizedSkuSub === 'online' ? 'Permohonan Pendampingan Penginputan Data UMK Sistem OSS' : 'Pengajuan Kredit Usaha Rakyat (KUR)'),
                // Khusus SKU Online OSS
                'permohonan_untuk' => $request->input('permohonan_untuk', ['Penerbitan NIB']),
                'bentuk_perusahaan' => $request->input('bentuk_perusahaan', 'Perseorangan'),
                'desa_kelurahan' => $request->input('desa_kelurahan', 'TAKKALASI'),
                'kecamatan' => $request->input('kecamatan', 'BALUSU'),
                'kabupaten_kota' => $request->input('kabupaten_kota', 'BARRU'),
                'email' => $request->input('email_pemohon', $request->input('email')),
                'akun_oss' => $request->input('akun_oss'),
                'no_hp' => $request->input('no_hp_pemohon', $validated['no_hp'] ?? ''),
                'nama_usaha' => $request->input('nama_usaha', $request->input('jenis_usaha')),
                'kbli' => $request->input('kbli', '47112'),
                'deskripsi_kbli' => $request->input('deskripsi_kbli'),
                'npwp' => $request->input('npwp_usaha') ?: $request->input('npwp'),
                'luas_tempat' => $request->input('luas_tempat', '15 m²'),
                'status_tempat' => $request->input('status_tempat', 'Bukan Sewa'),
                'tenaga_kerja_l' => $request->input('tenaga_kerja_l', '0'),
                'tenaga_kerja_p' => $request->input('tenaga_kerja_p', '1'),
                'modal_usaha' => $request->input('modal_usaha', 'Rp. 25.000.000,-'),
                'kapasitas' => $request->input('kapasitas', '24.000.000,-/Tahun'),
                'satuan_kapasitas' => $request->input('satuan_kapasitas', 'Rp.'),
                'kelengkapan' => $request->input('kelengkapan', ['Fotocopy KTP', 'Email Aktif']),
                'petugas_nama' => $request->input('petugas_nama', 'YUHANISU, S.Sos.'),
            ],
            'sktm' => [
                'subformat' => $normalizedSktmSub,
                'nama' => $request->input('nama', $namaPemohon),
                'nik' => $request->input('nik', $nikPemohon),
                'tempat_lahir' => $request->input('tempat_lahir', $tempatLahir),
                'tanggal_lahir' => $request->input('tanggal_lahir', $tanggalLahir),
                'agama' => $request->input('agama', 'Islam'),
                'pekerjaan' => $request->input('pekerjaan', $isPelajarSktm ? 'PELAJAR/MAHASISWA' : ($request->input('pekerjaan', 'MAHASISWA'))),
                'alamat' => $request->input('alamat', $alamat),
                'lingkungan' => $request->input('lingkungan', ''),
                'keperluan' => $request->input('keperluan_sktm', ''),
                'pejabat_nama' => $isPelajarSktm ? 'KHAERUL IHWAN S, Kom, M.A.P' : 'SARRAPA,S.Sos',
                'pejabat_nip' => $isPelajarSktm ? '19770724 200604 1 015' : '198004162009012004',
                'pejabat_jabatan' => $isPelajarSktm ? 'LURAH PALANRO' : 'KASI TATA PEMERINTAHAN',
                'orang_tua' => [
                    'nama_ayah' => $request->input('nama_ayah_sktm', '-'),
                    'pekerjaan_ayah' => $request->input('pekerjaan_ayah_sktm', '-'),
                    'nama_ibu' => $request->input('nama_ibu_sktm', '-'),
                    'pekerjaan_ibu' => $request->input('pekerjaan_ibu_sktm', 'MRT'),
                ],
                'anggota_keluarga' => $request->input('anggota_keluarga', []),
            ],
            'kematian' => [
                'nama_almarhum' => $request->input('nama_almarhum', '-'),
                'umur' => $request->input('umur_almarhum', '-'),
                'alamat_almarhum' => $request->input('alamat_almarhum', '-'),
                'hari_meninggal' => $request->input('hari_meninggal', '-'),
                'tanggal_meninggal' => $request->input('tanggal_meninggal', '-'),
                'tempat_meninggal' => $request->input('tempat_meninggal', ''),
                'sebab_meninggal' => $request->input('sebab_meninggal', ''),
                'pejabat_nama' => $request->input('pejabat_nama', 'SARRAPA, S.Sos'),
                'pejabat_nip' => $request->input('pejabat_nip', '19800416 200901 2 004'),
                'pejabat_jabatan' => $request->input('pejabat_jabatan', 'KASI TATA PEMERINTAHAN'),
                'pelapor' => [
                    'nama' => $request->filled('nama_pelapor') ? ucwords(strtolower($request->input('nama_pelapor'))) : '-',
                    'nik' => $request->input('nik_pelapor', '-'),
                    'hubungan' => $request->filled('hubungan_pelapor') ? ucwords(strtolower($request->input('hubungan_pelapor'))) : 'Istri',
                ],
            ],
            'hilang' => [
                'nama' => $request->input('nama', $namaPemohon),
                'nik' => $request->input('nik', $nikPemohon),
                'tempat_lahir' => $request->input('tempat_lahir', $tempatLahir),
                'tanggal_lahir' => $request->input('tanggal_lahir', $tanggalLahir),
                'jenis_kelamin' => $request->input('jenis_kelamin', $jenisKelamin),
                'agama' => $request->input('agama', 'Islam'),
                'pekerjaan' => $request->input('pekerjaan', $pekerjaan),
                'alamat' => $request->input('alamat', $alamat),
                'lingkungan' => $request->input('lingkungan', 'Kampung Baru'),
                'barang_hilang' => $request->input('barang_hilang', '1 (satu) buah KK'),
                'nomor_dokumen_hilang' => $request->input('nomor_dokumen_hilang', ''),
                'lokasi_kehilangan' => $request->input('lokasi_kehilangan', ''),
                'pejabat_nama' => $request->input('pejabat_nama', 'SARRAPA, S.Sos'),
                'pejabat_nip' => $request->input('pejabat_nip', '19800416 200901 2 004'),
                'pejabat_jabatan' => $request->input('pejabat_jabatan', 'KASI TATA PEMERINTAHAN'),
            ],
            'tidak_berada' => [
                'nama' => $request->input('nama', $namaPemohon),
                'nik' => $request->input('nik', $nikPemohon),
                'tempat_lahir' => $request->input('tempat_lahir', $tempatLahir),
                'tanggal_lahir' => $request->input('tanggal_lahir', $tanggalLahir),
                'alamat' => $request->input('alamat', $alamat),
                'pekerjaan' => $request->input('pekerjaan', $pekerjaan),
                'lingkungan' => $request->input('lingkungan', 'Pekkae'),
                'lokasi_sekarang' => $request->input('lokasi_sekarang', ''),
                'keterangan_keberadaan' => $request->input('keterangan_keberadaan', 'Sedang berada di ' . $request->input('lokasi_sekarang', '')),
                'pejabat_nama' => $request->input('pejabat_nama', 'KHAERUL IHWAN, S.Kom., M.AP'),
                'pejabat_nip' => $request->input('pejabat_nip', '19770724 200604 1 015'),
                'pejabat_jabatan' => $request->input('pejabat_jabatan', 'LURAH PALANRO'),
            ],
            'rekomendasi' => [
                'nama_ketua' => $request->input('nama_ketua', $namaPemohon),
                'nik' => $request->input('nik', $nikPemohon),
                'hari_tgl_kegiatan' => $request->input('hari_tgl_kegiatan', ''),
                'tempat_pelaksanaan' => $request->input('tempat_pelaksanaan', ''),
                'kegiatan' => $request->input('kegiatan', ''),
                'tembusan' => $request->input('tembusan', ''),
                'pejabat_nama' => $request->input('pejabat_nama', 'KHAERUL IHWAN, S.Kom., M.AP'),
                'pejabat_nip' => $request->input('pejabat_nip', '19770724 200604 1 015'),
                'pejabat_jabatan' => $request->input('pejabat_jabatan', 'LURAH PALANRO'),
            ],
            'pekerjaan' => [
                'nama' => $request->input('nama', $namaPemohon),
                'nik' => $request->input('nik', $nikPemohon),
                'tempat_lahir' => $request->input('tempat_lahir', $tempatLahir),
                'tanggal_lahir' => $request->input('tanggal_lahir', $tanggalLahir),
                'jenis_kelamin' => $request->input('jenis_kelamin', $jenisKelamin),
                'agama' => $request->input('agama', 'Islam'),
                'pekerjaan_lama' => $request->input('pekerjaan_lama', 'PETANI'),
                'pekerjaan_sekarang' => $request->input('pekerjaan_sekarang', 'TIDAK BEKERJA'),
                'alamat' => $request->input('alamat', $alamat),
                'lingkungan' => $request->input('lingkungan', ''),
                'pejabat_nama' => $request->input('pejabat_nama', 'SARRAPA, S.Sos'),
                'pejabat_nip' => $request->input('pejabat_nip', '19800416 200901 2 004'),
                'pejabat_jabatan' => $request->input('pejabat_jabatan', 'KASI TATA PEMERINTAHAN'),
            ],
            'lampiran_list' => $lampiranDetails,
        ];

        $keperluanText = "<!--FORM_DATA:" . base64_encode(json_encode($formData)) . "-->\n" . $keperluanText;

        // Generate ID Pengajuan
        $idPengajuan = 'SRT-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        try {
            $surat = PengajuanSurat::create([
                'id_pengajuan' => $idPengajuan,
                'warga_id' => $warga->id_warga,
                'user_id' => $userId,
                'jenis_surat' => $validated['jenis_surat'],
                'keperluan' => $keperluanText,
                'lampiran' => $lampiranPath,
                'status' => 'menunggu',
                
                'catatan' => 'Permohonan surat berhasil dikirim dan menunggu verifikasi petugas pelayanan Kelurahan Palanro.',
                'tanggal_pengajuan' => now()->toDateString(),
            ]);

            // Kirim notifikasi WhatsApp via Fonnte otomatis ke pemohon
            FonnteService::notifyLetterSubmitted($surat, $validated['no_hp'], $namaPemohon);

            return redirect()->route('layanan', ['track' => $idPengajuan])->with('success', [
                'id_pengajuan' => $idPengajuan,
                'jenis_surat' => $validated['jenis_surat'],
                'nama' => $namaPemohon,
                'pesan' => 'Permohonan surat berhasil dikirimkan ke Kantor Kelurahan Palanro! Simpan nomor tiket pelacakan Anda di bawah ini.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat menyimpan permohonan surat: ' . $e->getMessage());
        }
    }

    /**
     * Print or preview official government letter based on submission ID.
     */
    public function cetak(string $id, Request $request): View|RedirectResponse
    {
        $pengajuan = PengajuanSurat::with('warga')->where('id_pengajuan', $id)->firstOrFail();
        $authUser = auth()->user();

        if (! $authUser) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $isOwner = $pengajuan->user_id === $authUser->id_user
            || ($authUser->warga && $pengajuan->warga_id === $authUser->warga->id_warga);

        if ($authUser->role !== 'admin' && ! $isOwner) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses dokumen surat ini.');
        }

        if ($pengajuan->status !== 'selesai') {
            $reason = $pengajuan->status === 'ditolak'
                ? 'Permohonan surat ini berstatus Ditolak sehingga tidak dapat dicetak.'
                : 'Surat belum dapat dicetak. Permohonan surat harus diterima/disetujui (berstatus Selesai) terlebih dahulu.';

            if (auth()->check() && auth()->user()->role === 'admin') {
                return redirect()->route('admin.surat.detail', $pengajuan->id_pengajuan)
                    ->with('error', $reason);
            }

            if (auth()->check()) {
                return redirect()->route('profile')
                    ->with('error', $reason);
            }

            return redirect()->route('layanan', ['track' => $pengajuan->id_pengajuan])
                ->with('error', $reason);
        }

        $letterData = $this->buildLetterViewData(
            $pengajuan,
            $authUser->role === 'admin' ? $request->query('format') : null,
            $request->query('sub')
        );

        return view('surat.cetak', $letterData);
    }

    /**
     * Render the approved official letter view into clean HTML (without screen toolbar) for Google Drive PDF conversion.
     */
    public function renderApprovedLetterHtml(PengajuanSurat $pengajuan): string
    {
        $letterData = $this->buildLetterViewData($pengajuan);
        $letterData['is_drive_export'] = true;

        $html = view('surat.cetak', $letterData)->render();

        return (string) preg_replace_callback('/src=["\']([^"\']+)["\']/', function (array $matches): string {
            $url = $matches[1];
            $path = parse_url($url, PHP_URL_PATH) ?: '';
            $relative = ltrim($path, '/');

            $localFile = null;
            if (str_starts_with($relative, 'images/') || str_starts_with($relative, 'storage/')) {
                $candidate = public_path($relative);
                if (is_file($candidate)) {
                    $localFile = $candidate;
                }
            }

            if (! $localFile) {
                return $matches[0];
            }

            $raw = file_get_contents($localFile);
            if ($raw === false) {
                return $matches[0];
            }

            $mime = mime_content_type($localFile) ?: 'image/png';

            return 'src="data:' . $mime . ';base64,' . base64_encode($raw) . '"';
        }, $html);
    }

    /**
     * Build the view payload used for rendering an official letter.
     *
     * @return array<string, mixed>
     */
    private function buildLetterViewData(PengajuanSurat $pengajuan, ?string $overrideFormat = null, ?string $overrideSub = null): array
    {
        $pengajuan->loadMissing('warga');
        $warga = $pengajuan->warga;

        // Parse structured form data from getParsedData
        $detail = $pengajuan->getParsedData();
        $pasangan = $detail['pasangan'] ?? $this->parsePartnerFromKeperluan($pengajuan->keperluan);

        $template = $overrideFormat ?: ($detail['template_slug'] ?? $this->detectTemplate($pengajuan->jenis_surat));

        $pejabatAndSignatures = $this->getSignatureAndPejabatData();

        $nomorSurat = match ($template) {
            'sku' => '400.10.5 /                 / Kel. Palanro',
            'sktm' => '401 /                 / KEL. PALANRO',
            'kematian' => '472.1.12 /                 / KEL. PALANRO',
            'hilang' => '400.12 /                 / Kel. Palanro',
            'tidak_berada' => '400.10.2.1 /                 / KEL.PALANRO',
            'rekomendasi' => '500.2.2.7 /                 / KEL.PALANRO',
            'pekerjaan' => '400.10.2 /                 / KEL.PALANRO',
            'catin' => '440 /                 / KEL. PALANRO',
            default => '472.2.21 /                 / Kel. Palanro',
        };

        $rawSub = $overrideSub ?? ($detail['sktm']['subformat'] ?? ($detail['sku']['subformat'] ?? null));
        $subformat = match ($rawSub) {
            'pelajar', 'dengan_ortu' => 'pelajar',
            'umum', 'perorangan' => 'umum',
            'bpjs', 'keluarga' => 'bpjs',
            'online', 'oss' => 'online',
            'offline', 'konvensional' => 'offline',
            default => null,
        };

        return array_merge([
            'is_preview' => false,
            'template' => $template,
            'subformat' => $subformat,
            'pengajuan' => $pengajuan,
            'warga' => $warga,
            'pasangan' => $pasangan,
            'detail' => $detail,
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y'),
        ], $pejabatAndSignatures);
    }

    /**
     * Preview sample realistic official templates matching images.
     */
    /**
     * Preview official government blank template format (empty fields, no dummy data).
     */
    public function previewTemplate(string $template, ?Request $request = null): View
    {
        $rawSub = request('sub') ?? ($request ? $request->query('sub') : null);
        $sub = match($rawSub) {
            'keluarga', 'bpjs' => 'bpjs',
            'dengan_ortu', 'pelajar' => 'pelajar',
            'perorangan', 'umum' => 'umum',
            'online', 'oss' => 'online',
            'offline', 'konvensional' => 'offline',
            default => ($template === 'sku' ? 'offline' : ($template === 'sktm' ? 'bpjs' : null)),
        };

        $nomorSurat = match ($template) {
            'sku' => ($sub === 'online' ? '503 /                 / KEL. PALANRO' : '400.10.5 /                 / Kel. Palanro'),
            'sktm' => '401 /                 / KEL. PALANRO',
            'kematian' => '472.1.12 /                 / KEL. PALANRO',
            'hilang' => '400.12 /                 / Kel. Palanro',
            'tidak_berada' => '400.10.2.1 /                 / KEL.PALANRO',
            'rekomendasi' => '500.2.2.7 /                 / KEL.PALANRO',
            'pekerjaan' => '400.10.2 /                 / KEL.PALANRO',
            'catin' => '440 /                 / KEL. PALANRO',
            default => '472.2.21 /                 / Kel. Palanro',
        };

        $emptyWarga = new Warga([
            'nik' => '',
            'nama' => '',
            'jenis_kelamin' => '',
            'tempat_lahir' => '',
            'tanggal_lahir' => null,
            'kewarganegaraan' => '',
            'agama' => '',
            'pekerjaan' => '',
            'alamat' => '',
            'status_pernikahan' => '',
            'binti' => '',
            'nama_istri_suami_terdahulu' => '',
            'nama_ayah' => '',
            'nik_ayah' => '',
            'tempat_lahir_ayah' => '',
            'tanggal_lahir_ayah' => null,
            'kewarganegaraan_ayah' => '',
            'agama_ayah' => '',
            'pekerjaan_ayah' => '',
            'alamat_ayah' => '',
            'nama_ibu' => '',
            'nik_ibu' => '',
            'tempat_lahir_ibu' => '',
            'tanggal_lahir_ibu' => null,
            'kewarganegaraan_ibu' => '',
            'agama_ibu' => '',
            'pekerjaan_ibu' => '',
            'alamat_ibu' => '',
        ]);

        $emptyPengajuan = new PengajuanSurat([
            'id_pengajuan' => 'BLANKO-FORMAT',
            'jenis_surat' => $this->getLetterNameByTemplate($template),
            'keperluan' => '',
            'status' => 'selesai',
            'tanggal_pengajuan' => null,
        ]);

        $emptyPasangan = [
            'nama' => '',
            'nik' => '',
            'jenis_kelamin' => '',
            'tempat_lahir' => '',
            'tanggal_lahir' => '',
            'kewarganegaraan' => '',
            'agama' => '',
            'pekerjaan' => '',
            'alamat' => '',
            'binti' => '',
            'bin_ayah' => '',
            'binti_ibu' => '',
            'bin_binti_anak' => '',
            'hari_tgl_akad' => '',
            'tempat_akad' => '',
        ];

        $emptyDetail = [
            'template_slug' => $template,
            'sku' => [
                'subformat' => $sub ?? 'offline',
                'permohonan_untuk' => [],
                'bentuk_perusahaan' => '',
                'nama' => '',
                'nik' => '',
                'alamat' => '',
                'desa_kelurahan' => '',
                'kecamatan' => '',
                'kabupaten_kota' => '',
                'email' => '',
                'password_email' => '',
                'akun_oss' => '',
                'password_oss' => '',
                'no_hp' => '',
                'jabatan' => '',
                'nama_usaha' => '',
                'jenis_usaha' => '',
                'alamat_usaha' => '',
                'kbli' => '',
                'deskripsi_kbli' => '',
                'npwp' => '',
                'luas_tempat' => '',
                'status_tempat' => '',
                'tenaga_kerja_l' => '',
                'tenaga_kerja_p' => '',
                'modal_usaha' => '',
                'kapasitas' => '',
                'satuan_kapasitas' => '',
                'kelengkapan' => [],
                'petugas_nama' => '',
                'pemohon_nama' => '',
                'keperluan' => '',
                'pejabat_nama' => 'KHAERUL IHWAN,S.Kom.M.A.P',
                'pejabat_nip' => '19770724 200604 1 015',
                'pejabat_jabatan' => 'LURAH PALANRO',
            ],
            'sktm' => [
                'subformat' => $sub ?? 'bpjs',
                'nama' => '',
                'nik' => '',
                'tempat_lahir' => '',
                'tanggal_lahir' => '',
                'agama' => '',
                'pekerjaan' => '',
                'alamat' => '',
                'lingkungan' => '......................................................',
                'keperluan' => '',
                'pejabat_nama' => ($sub === 'pelajar' ? 'KHAERUL IHWAN S, Kom, M.A.P' : 'SARRAPA,S.Sos'),
                'pejabat_nip' => ($sub === 'pelajar' ? '19770724 200604 1 015' : '198004162009012004'),
                'pejabat_jabatan' => ($sub === 'pelajar' ? 'LURAH PALANRO' : 'KASI TATA PEMERINTAHAN'),
                'orang_tua' => [
                    'nama_ayah' => '',
                    'pekerjaan_ayah' => '',
                    'nama_ibu' => '',
                    'pekerjaan_ibu' => '',
                ],
                'anggota_keluarga' => [
                    ['no' => 1, 'nama' => '', 'alamat' => '', 'ttl' => ''],
                    ['no' => 2, 'nama' => '', 'alamat' => '', 'ttl' => ''],
                    ['no' => 3, 'nama' => '', 'alamat' => '', 'ttl' => ''],
                    ['no' => 4, 'nama' => '', 'alamat' => '', 'ttl' => ''],
                    ['no' => 5, 'nama' => '', 'alamat' => '', 'ttl' => ''],
                ],
            ],
            'kematian' => [
                'nama_alm' => '',
                'bin_binti' => '',
                'nik_alm' => '',
                'tempat_lahir_alm' => '',
                'tanggal_lahir_alm' => '',
                'jenis_kelamin_alm' => '',
                'agama_alm' => '',
                'alamat_alm' => '',
                'hari_meninggal' => '',
                'tanggal_meninggal' => '',
                'jam_meninggal' => '',
                'tempat_meninggal' => '',
                'penyebab_kematian' => '',
                'nama_pelapor' => '',
                'nik_pelapor' => '',
                'hubungan_pelapor' => '',
            ],
            'hilang' => [
                'nama' => '',
                'nik' => '',
                'tempat_lahir' => '',
                'tanggal_lahir' => '',
                'jenis_kelamin' => '',
                'pekerjaan' => '',
                'alamat' => '',
                'barang_hilang' => '',
                'rincian_hilang' => '',
            ],
            'tidak_berada' => [
                'nama' => '',
                'nik' => '',
                'tempat_lahir' => '',
                'tanggal_lahir' => '',
                'jenis_kelamin' => '',
                'agama' => '',
                'pekerjaan' => '',
                'alamat' => '',
                'keterangan' => '',
            ],
            'rekomendasi' => [
                'nama' => '',
                'jabatan' => '',
                'alamat' => '',
                'kegiatan' => '',
                'hari_tanggal' => '',
                'tempat' => '',
            ],
            'pekerjaan' => [
                'nama' => '',
                'nik' => '',
                'tempat_lahir' => '',
                'tanggal_lahir' => '',
                'jenis_kelamin' => '',
                'agama' => '',
                'alamat' => '',
                'pekerjaan_lama' => '',
                'pekerjaan_baru' => '',
            ],
            'catin' => [
                'istri' => ['nama' => '', 'tempat_lahir' => '', 'tanggal_lahir' => '', 'pekerjaan' => '', 'alamat' => ''],
                'suami' => ['nama' => '', 'tempat_lahir' => '', 'tanggal_lahir' => '', 'pekerjaan' => '', 'alamat' => ''],
            ],
            'n2' => [
                'suami' => ['nama' => ''],
                'istri' => ['nama' => ''],
                'hari_tgl_akad' => '',
                'tempat_akad' => '',
            ],
            'n4' => [
                'suami' => ['nama' => '', 'bin' => '', 'nik' => '', 'tempat_lahir' => '', 'tanggal_lahir' => '', 'pekerjaan' => '', 'alamat' => ''],
                'istri' => ['nama' => '', 'binti' => '', 'nik' => '', 'tempat_lahir' => '', 'tanggal_lahir' => '', 'pekerjaan' => '', 'alamat' => ''],
            ],
            'n5' => [
                'pasangan' => ['nama' => '', 'binti' => '', 'nik' => '', 'tempat_lahir' => '', 'tanggal_lahir' => '', 'pekerjaan' => '', 'alamat' => ''],
            ],
        ];

        $letterData = array_merge([
            'is_preview' => true,
            'template' => $template,
            'subformat' => $sub,
            'pengajuan' => $emptyPengajuan,
            'warga' => $emptyWarga,
            'pasangan' => $emptyPasangan,
            'detail' => $emptyDetail,
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '.................................... 20...',
        ], $this->getSignatureAndPejabatData());

        return view('surat.cetak', $letterData);
    }

    /**
     * Retrieve live official names, NIPs, and digital signature paths for letter rendering.
     *
     * @return array{
     *     pejabat_lurah: string,
     *     nip_lurah: string,
     *     signature_lurah: ?string,
     *     pejabat_kasi: string,
     *     nip_kasi: string,
     *     signature_kasi_tapem: ?string
     * }
     */
    private function getSignatureAndPejabatData(): array
    {
        $struktur = (new AdminController())->getStrukturData();
        $lurahData = $struktur['lurah'] ?? [];
        $kasiTapemData = $struktur['seksi'][0]['kasi'] ?? [];

        $signatureLurah = !empty($lurahData['signature'])
            ? $lurahData['signature']
            : (file_exists(public_path('storage/ttd/ttd_lurah.png')) ? '/storage/ttd/ttd_lurah.png' : null);

        $signatureKasiTapem = !empty($kasiTapemData['signature'])
            ? $kasiTapemData['signature']
            : (file_exists(public_path('storage/ttd/ttd_seksi_tapem.png')) ? '/storage/ttd/ttd_seksi_tapem.png' : null);

        $rawNipLurah = trim((string) ($lurahData['nip'] ?? '19770724 200604 1 015'));
        $nipDigits = preg_replace('/\D+/', '', $rawNipLurah) ?? '';
        $formattedNipLurah = (!str_contains($rawNipLurah, ' ') && strlen($nipDigits) === 18)
            ? substr($nipDigits, 0, 8) . ' ' . substr($nipDigits, 8, 6) . ' ' . substr($nipDigits, 14, 1) . ' ' . substr($nipDigits, 15)
            : $rawNipLurah;

        return [
            'pejabat_lurah' => !empty($lurahData['name']) ? $lurahData['name'] : 'KHAERUL IHWAN, S.Kom., M.AP',
            'nip_lurah' => $formattedNipLurah,
            'signature_lurah' => $signatureLurah,
            'pejabat_kasi' => !empty($kasiTapemData['name']) ? $kasiTapemData['name'] : 'SARRAPA,S.Sos',
            'nip_kasi' => !empty($kasiTapemData['nip']) ? $kasiTapemData['nip'] : '19800416 200901 2 004',
            'signature_kasi_tapem' => $signatureKasiTapem,
        ];
    }

    /**
     * Detect matching template key based on letter title.
     */
    private function detectTemplate(string $jenisSurat): string
    {
        $jenis = strtolower($jenisSurat);
        if (str_contains($jenis, 'usaha') || str_contains($jenis, 'sku')) {
            return 'sku';
        }
        if (str_contains($jenis, 'tidak mampu') || str_contains($jenis, 'sktm')) {
            return 'sktm';
        }
        if (str_contains($jenis, 'kematian') || str_contains($jenis, 'meninggal')) {
            return 'kematian';
        }
        if (str_contains($jenis, 'hilang') || str_contains($jenis, 'kehilangan')) {
            return 'hilang';
        }
        if (str_contains($jenis, 'tidak berada') || str_contains($jenis, 'luar negeri') || str_contains($jenis, 'tidak di tempat')) {
            return 'tidak_berada';
        }
        if (str_contains($jenis, 'rekomendasi')) {
            return 'rekomendasi';
        }
        if (str_contains($jenis, 'pekerjaan') || str_contains($jenis, 'tidak bekerja')) {
            return 'pekerjaan';
        }
        if (str_contains($jenis, 'n1') || str_contains($jenis, 'pengantar nikah')) {
            return 'n1';
        }
        if (str_contains($jenis, 'catin') || str_contains($jenis, 'puskesmas')) {
            return 'catin';
        }
        if (str_contains($jenis, 'n2') || str_contains($jenis, 'kehendak')) {
            return 'n2';
        }
        if (str_contains($jenis, 'n4') || str_contains($jenis, 'persetujuan')) {
            return 'n4';
        }
        if (str_contains($jenis, 'n5') || str_contains($jenis, 'izin')) {
            return 'n5';
        }
        return 'n1';
    }

    /**
     * Get letter title for template slug.
     */
    private function getLetterNameByTemplate(string $template): string
    {
        return match ($template) {
            'n1' => 'Surat Pengantar Nikah (Model N1)',
            'n2' => 'Formulir Permohonan Kehendak Nikah (Model N2)',
            'n4' => 'Formulir Persetujuan Calon Pengantin (Model N4)',
            'n5' => 'Formulir Surat Izin Orang Tua (Model N5)',
            'catin' => 'Surat Pengantar Pelayanan Catin Sehat (Puskesmas Palanro)',
            'sku' => 'Surat Keterangan Usaha (SKU)',
            'sktm' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'kematian' => 'Surat Keterangan Kematian',
            'hilang' => 'Surat Keterangan Pengantar Hilang',
            'tidak_berada' => 'Surat Keterangan Tidak Berada Di Tempat',
            'rekomendasi' => 'Surat Rekomendasi Kegiatan',
            'pekerjaan' => 'Surat Keterangan Pekerjaan',
            default => 'Surat Pengantar Nikah (Model N1)',
        };
    }

    /**
     * Parse structured partner data from text if present.
     */
    private function parsePartnerFromKeperluan(string $keperluan): array
    {
        $pasangan = [
            'nama' => '',
            'nik' => '',
            'tempat_lahir' => '',
            'tanggal_lahir' => '',
            'kewarganegaraan' => 'INDONESIA',
            'agama' => 'ISLAM',
            'pekerjaan' => '',
            'alamat' => '',
            'hari_tgl_akad' => '',
            'tempat_akad' => '',
            'binti' => '',
            'bin_ayah' => '',
            'binti_ibu' => '',
            'bin_binti_anak' => '',
        ];

        if (preg_match('/\[DATA PASANGAN\]:\s*([^,\n\(]+)/i', $keperluan, $m)) {
            $pasangan['nama'] = trim($m[1]);
        }
        if (preg_match('/\(NIK:\s*([0-9]{16})\)/i', $keperluan, $m)) {
            $pasangan['nik'] = trim($m[1]);
        }
        if (preg_match('/TTL:\s*([^,\n]+),\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['tempat_lahir'] = trim($m[1]);
            $pasangan['tanggal_lahir'] = trim($m[2]);
        }
        if (preg_match('/Kewarganegaraan:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['kewarganegaraan'] = trim($m[1]);
        }
        if (preg_match('/Agama:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['agama'] = trim($m[1]);
        }
        if (preg_match('/Pekerjaan:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['pekerjaan'] = trim($m[1]);
        }
        if (preg_match('/Alamat:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['alamat'] = trim($m[1]);
        }
        if (preg_match('/Binti:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['binti'] = trim($m[1]);
        }
        if (preg_match('/\[JADWAL AKAD\]:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['hari_tgl_akad'] = trim($m[1]);
        }
        if (preg_match('/\[TEMPAT AKAD\]:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['tempat_akad'] = trim($m[1]);
        }
        if (preg_match('/\[DATA AYAH\]:\s*Bin:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['bin_ayah'] = trim($m[1]);
        }
        if (preg_match('/\[DATA IBU\]:\s*Binti:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['binti_ibu'] = trim($m[1]);
        }
        if (preg_match('/\[DATA ANAK\]:\s*Bin\/Binti:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['bin_binti_anak'] = trim($m[1]);
        }

        return $pasangan;
    }
}
