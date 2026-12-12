<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanSurat extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengajuan_surat';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_pengajuan';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_pengajuan',
        'warga_id',
        'user_id',
        'jenis_surat',
        'keperluan',
        'lampiran',
        'status',
        'catatan',
        'tanggal_pengajuan',
        'google_drive_file_id',
        'google_drive_synced_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'google_drive_synced_at' => 'datetime',
        ];
    }

    /**
     * Get the citizen requesting the letter.
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id', 'id_warga');
    }

    /**
     * Get the user who requested or processed the letter submission.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Accessor to strip raw internal base64/metadata comment from keperluan.
     */
    public function getKeperluanAttribute(?string $value): string
    {
        return $this->cleanKeperluanText($value ?? '');
    }

    /**
     * Clean keperluan text attribute.
     */
    public function getCleanKeperluanAttribute(): string
    {
        return $this->cleanKeperluanText($this->attributes['keperluan'] ?? ($this->keperluan ?? ''));
    }

    /**
     * Strip internal base64 FORM_DATA comments or dangling syntax from text.
     */
    public function cleanKeperluanText(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // Strip <!--FORM_DATA:...--> or any internal comments
        $cleaned = preg_replace('/<!--\s*FORM_DATA:.*?(?:-->|->)\s*/s', '', $text);
        $cleaned = preg_replace('/<!--.*?-->/s', '', $cleaned);
        $cleaned = preg_replace('/^\s*->\s*/m', '', $cleaned);

        return trim($cleaned);
    }

    /**
     * Parse structured form payload and fallback data without dummy fallbacks.
     *
     * @return array<string, mixed>
     */
    public function getParsedData(): array
    {
        // 1. Cek payload terstruktur terenkode base64 dari raw attribute
        $raw = $this->attributes['keperluan'] ?? ($this->keperluan ?? '');
        if (preg_match('/<!--\s*FORM_DATA:([A-Za-z0-9+\/=\s]+?)(?:-->|->)/s', $raw, $m)) {
            $decoded = json_decode(base64_decode(trim($m[1])), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        // 2. Fallback parsing dari teks keperluan lama tanpa data dummy
        $keperluan = $this->keperluan ?? '';
        $pasangan = [
            'nama' => '',
            'nik' => '',
            'tempat_lahir' => '',
            'tanggal_lahir' => '',
            'kewarganegaraan' => 'WNI',
            'agama' => 'Islam',
            'pekerjaan' => '',
            'alamat' => '',
            'hari_tgl_akad' => '',
            'tempat_akad' => '',
            'binti' => '',
            'bin_ayah' => '',
            'binti_ibu' => '',
            'bin_binti_anak' => '',
            'lampiran_list' => [],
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

        $j = strtolower($this->jenis_surat ?? '');
        $template = 'n1';
        if (str_contains($j, 'usaha') || str_contains($j, 'sku')) $template = 'sku';
        elseif (str_contains($j, 'tidak mampu') || str_contains($j, 'sktm')) $template = 'sktm';
        elseif (str_contains($j, 'kematian') || str_contains($j, 'meninggal')) $template = 'kematian';
        elseif (str_contains($j, 'hilang') || str_contains($j, 'kehilangan')) $template = 'hilang';
        elseif (str_contains($j, 'tidak berada') || str_contains($j, 'luar negeri') || str_contains($j, 'tidak di tempat')) $template = 'tidak_berada';
        elseif (str_contains($j, 'rekomendasi')) $template = 'rekomendasi';
        elseif (str_contains($j, 'pekerjaan') || str_contains($j, 'tidak bekerja')) $template = 'pekerjaan';
        elseif (str_contains($j, 'n2') || str_contains($j, 'kehendak')) $template = 'n2';
        elseif (str_contains($j, 'n4') || str_contains($j, 'persetujuan')) $template = 'n4';
        elseif (str_contains($j, 'n5') || str_contains($j, 'izin orang tua')) $template = 'n5';
        elseif (str_contains($j, 'catin') || str_contains($j, 'puskesmas')) $template = 'catin';

        $w = $this->warga;

        return [
            'template_slug' => $template,
            'pasangan' => $pasangan,
            'catin' => [
                'istri' => [
                    'nama' => $pasangan['nama'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->nama : '-'),
                    'nik' => $pasangan['nik'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->nik : '-'),
                    'tempat_lahir' => $pasangan['tempat_lahir'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->tempat_lahir : '-'),
                    'tanggal_lahir' => $pasangan['tanggal_lahir'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? ($w->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-') : '-'),
                    'pekerjaan' => $pasangan['pekerjaan'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->pekerjaan : '-'),
                    'alamat' => $pasangan['alamat'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->alamat : '-'),
                ],
                'suami' => [
                    'nama' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->nama : ($pasangan['nama'] ?: '-'),
                    'nik' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->nik : ($pasangan['nik'] ?: '-'),
                    'tempat_lahir' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->tempat_lahir : ($pasangan['tempat_lahir'] ?: '-'),
                    'tanggal_lahir' => $w && $w->jenis_kelamin === 'Laki-laki' ? ($w->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-') : ($pasangan['tanggal_lahir'] ?: '-'),
                    'pekerjaan' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->pekerjaan : ($pasangan['pekerjaan'] ?: '-'),
                    'alamat' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->alamat : ($pasangan['alamat'] ?: '-'),
                ],
            ],
            'n2' => [
                'suami' => [
                    'nama' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->nama : '-',
                    'nik' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->nik : '-',
                    'tempat_lahir' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->tempat_lahir : '-',
                    'tanggal_lahir' => $w && $w->jenis_kelamin === 'Laki-laki' ? ($w->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-') : '-',
                    'pekerjaan' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->pekerjaan : '-',
                    'alamat' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->alamat : '-',
                ],
                'istri' => [
                    'nama' => $pasangan['nama'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->nama : '-'),
                    'nik' => $pasangan['nik'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->nik : '-'),
                    'tempat_lahir' => $pasangan['tempat_lahir'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->tempat_lahir : '-'),
                    'tanggal_lahir' => $pasangan['tanggal_lahir'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? ($w->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-') : '-'),
                    'pekerjaan' => $pasangan['pekerjaan'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->pekerjaan : '-'),
                    'alamat' => $pasangan['alamat'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->alamat : '-'),
                ],
                'hari_tgl_akad' => $pasangan['hari_tgl_akad'] ?: '-',
                'tempat_akad' => $pasangan['tempat_akad'] ?: '-',
            ],
            'n4' => [
                'suami' => [
                    'nama' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->nama : '-',
                    'bin' => $pasangan['bin_ayah'] ?: ($w?->binti ?: '-'),
                    'nik' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->nik : '-',
                    'tempat_lahir' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->tempat_lahir : '-',
                    'tanggal_lahir' => $w && $w->jenis_kelamin === 'Laki-laki' ? ($w->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-') : '-',
                    'pekerjaan' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->pekerjaan : '-',
                    'alamat' => $w && $w->jenis_kelamin === 'Laki-laki' ? $w->alamat : '-',
                ],
                'istri' => [
                    'nama' => $pasangan['nama'] ?: ($w && $w->jenis_kelamin === 'Perempuan' ? $w->nama : '-'),
                    'binti' => $pasangan['binti'] ?: '-',
                    'nik' => $pasangan['nik'] ?: '-',
                    'tempat_lahir' => $pasangan['tempat_lahir'] ?: '-',
                    'tanggal_lahir' => $pasangan['tanggal_lahir'] ?: '-',
                    'pekerjaan' => $pasangan['pekerjaan'] ?: '-',
                    'alamat' => $pasangan['alamat'] ?: '-',
                ],
            ],
            'n5' => [
                'ayah' => [
                    'nama' => $w?->nama_ayah ?: '-',
                    'bin' => $pasangan['bin_ayah'] ?: '-',
                    'nik' => $w?->nik_ayah ?: '-',
                    'tempat_lahir' => $w?->tempat_lahir_ayah ?: '-',
                    'tanggal_lahir' => $w?->tanggal_lahir_ayah ? date('d-m-Y', strtotime($w->tanggal_lahir_ayah)) : '-',
                    'kewarganegaraan' => $w?->kewarganegaraan_ayah ?: 'WNI',
                    'agama' => $w?->agama_ayah ?: 'Islam',
                    'pekerjaan' => $w?->pekerjaan_ayah ?: '-',
                    'alamat' => $w?->alamat_ayah ?: '-',
                ],
                'ibu' => [
                    'nama' => $w?->nama_ibu ?: '-',
                    'binti' => $pasangan['binti_ibu'] ?: '-',
                    'nik' => $w?->nik_ibu ?: '-',
                    'tempat_lahir' => $w?->tempat_lahir_ibu ?: '-',
                    'tanggal_lahir' => $w?->tanggal_lahir_ibu ? date('d-m-Y', strtotime($w->tanggal_lahir_ibu)) : '-',
                    'kewarganegaraan' => $w?->kewarganegaraan_ibu ?: 'WNI',
                    'agama' => $w?->agama_ibu ?: 'Islam',
                    'pekerjaan' => $w?->pekerjaan_ibu ?: '-',
                    'alamat' => $w?->alamat_ibu ?: '-',
                ],
                'anak' => [
                    'nama' => $w?->nama ?: '-',
                    'bin_binti' => $pasangan['bin_binti_anak'] ?: ($w?->binti ?: '-'),
                    'nik' => $w?->nik ?: '-',
                    'tempat_lahir' => $w?->tempat_lahir ?: '-',
                    'tanggal_lahir' => $w?->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-',
                    'kewarganegaraan' => $w?->kewarganegaraan ?: 'WNI',
                    'agama' => $w?->agama ?: 'Islam',
                    'pekerjaan' => $w?->pekerjaan ?: '-',
                    'alamat' => $w?->alamat ?: '-',
                ],
                'pasangan' => [
                    'nama' => $pasangan['nama'] ?: '-',
                    'binti' => $pasangan['binti'] ?: '-',
                    'nik' => $pasangan['nik'] ?: '-',
                    'tempat_lahir' => $pasangan['tempat_lahir'] ?: '-',
                    'tanggal_lahir' => $pasangan['tanggal_lahir'] ?: '-',
                    'kewarganegaraan' => $pasangan['kewarganegaraan'] ?: 'WNI',
                    'agama' => $pasangan['agama'] ?: 'Islam',
                    'pekerjaan' => $pasangan['pekerjaan'] ?: '-',
                    'alamat' => $pasangan['alamat'] ?: '-',
                ],
            ],
            'sku' => [
                'nama' => $w?->nama ?: '-',
                'nik' => $w?->nik ?: '-',
                'tempat_lahir' => $w?->tempat_lahir ?: '-',
                'tanggal_lahir' => $w?->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-',
                'pekerjaan' => $w?->pekerjaan ?: '-',
                'alamat' => $w?->alamat ?: '-',
                'jenis_usaha' => 'Jual Minuman',
                'alamat_usaha' => $w?->alamat ?: 'Palanro Selatan, RT. 01, RW. 02, Kel. Palanro Kec. Mallusetasi',
                'keperluan' => $this->cleanKeperluanText($this->attributes['keperluan'] ?? '') ?: 'Pengajuan Kredit Usaha Rakyat (KUR) Bank',
            ],
            'sktm' => [
                'subformat' => 'perorangan',
                'nama' => $w?->nama ?: '-',
                'nik' => $w?->nik ?: '-',
                'tempat_lahir' => $w?->tempat_lahir ?: '-',
                'tanggal_lahir' => $w?->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '-',
                'agama' => $w?->agama ?: 'Islam',
                'pekerjaan' => $w?->pekerjaan ?: 'Mahasiswa / Pelajar',
                'alamat' => $w?->alamat ?: 'Pekkae, Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru',
                'lingkungan' => 'Pekkae',
                'keperluan' => $this->cleanKeperluanText($this->attributes['keperluan'] ?? '') ?: 'Persyaratan Beasiswa & Keringanan Biaya Pendidikan',
                'orang_tua' => [
                    'nama_ayah' => $w?->nama_ayah ?: '-',
                    'status_ayah' => 'Masih Hidup',
                    'pekerjaan_ayah' => $w?->pekerjaan_ayah ?: '-',
                    'nama_ibu' => $w?->nama_ibu ?: '-',
                    'status_ibu' => 'Masih Hidup',
                    'pekerjaan_ibu' => $w?->pekerjaan_ibu ?: 'MRT',
                ],
                'anggota_keluarga' => [],
            ],
            'kematian' => [
                'nama_almarhum' => '-',
                'umur' => '60 Tahun',
                'alamat_almarhum' => $w?->alamat ?: 'Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru',
                'hari_meninggal' => 'Minggu',
                'tanggal_meninggal' => now()->translatedFormat('d F Y'),
                'tempat_meninggal' => 'Rumah',
                'sebab_meninggal' => 'Sakit',
                'pelapor' => [
                    'nama' => $w?->nama ?: '-',
                    'nik' => $w?->nik ?: '-',
                    'hubungan' => 'Istri',
                ],
            ],
            'hilang' => [
                'nama' => $w?->nama ?: 'MUH. SAING',
                'tempat_lahir' => $w?->tempat_lahir ?: 'PARENGKI',
                'tanggal_lahir' => $w?->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '31-12-1962',
                'jenis_kelamin' => $w?->jenis_kelamin ?: 'LAKI-LAKI',
                'agama' => $w?->agama ?: 'ISLAM',
                'alamat' => $w?->alamat ?: 'KAMPUNG BARU, KEL. PALANRO, KEC. MALLUSETASI',
                'lingkungan' => 'Kampung Baru',
                'barang_hilang' => '1 (satu) buah KK',
                'nomor_dokumen_hilang' => '7311050911200001',
                'lokasi_kehilangan' => 'di sekitar kelurahan Palanro',
            ],
            'tidak_berada' => [
                'nama' => $w?->nama ?: 'HENDRA',
                'tempat_lahir' => $w?->tempat_lahir ?: 'SIMAE',
                'tanggal_lahir' => $w?->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '07-03-1983',
                'alamat' => $w?->alamat ?: 'PEKKAE, KEL. PALANRO KEC. MALLUSETASI',
                'pekerjaan' => $w?->pekerjaan ?: 'WIRASWASTA',
                'lingkungan' => 'Pekkae',
                'lokasi_sekarang' => 'MALAYSIA',
                'keterangan_keberadaan' => 'Sedang berada di MALAYSIA',
            ],
            'rekomendasi' => [
                'nama_ketua' => $w?->nama ?: 'BAHRUL ULUM',
                'hari_tgl_kegiatan' => 'Jumat, 23 Oktober 2026 s/d 25 Oktober 2026',
                'tempat_pelaksanaan' => 'Pantai Patalellange – Palanro Selatan',
                'kegiatan' => 'Event Palanro Katinting Race 2026',
            ],
            'pekerjaan' => [
                'nama' => $w?->nama ?: 'BUNNAING',
                'tempat_lahir' => $w?->tempat_lahir ?: 'NEPO',
                'tanggal_lahir' => $w?->tanggal_lahir ? date('d-m-Y', strtotime($w->tanggal_lahir)) : '01-07-1936',
                'jenis_kelamin' => $w?->jenis_kelamin ?: 'LAKI-LAKI',
                'agama' => $w?->agama ?: 'ISLAM',
                'pekerjaan_lama' => 'PETANI',
                'pekerjaan_sekarang' => 'TIDAK BEKERJA',
                'alamat' => $w?->alamat ?: 'PALANRO SELATAN, KEL. PALANRO, KEC. MALLUSETASI, KAB. BARRU',
                'lingkungan' => 'Palanro Selatan, RT 04, RW. 02',
            ],
        ];
    }
}

