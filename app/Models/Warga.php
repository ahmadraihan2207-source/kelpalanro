<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warga extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'warga';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_warga';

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
        'id_warga',
        'user_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'kewarganegaraan',
        'pekerjaan',
        'binti',
        'agama',
        'alamat',
        'no_hp',
        'status_pernikahan',
        'status_verifikasi',
        'biodata_lengkap_at',
        'verified_at',
        'verified_by',
        'catatan_verifikasi',
        'nama_istri_suami_terdahulu',
        'foto_ktp',
        'foto_akte_kelahiran',
        'foto_keluarga',
        'pas_foto',
        'nama_ayah',
        'nik_ayah',
        'tempat_lahir_ayah',
        'tanggal_lahir_ayah',
        'kewarganegaraan_ayah',
        'agama_ayah',
        'pekerjaan_ayah',
        'alamat_ayah',
        'nama_ibu',
        'nik_ibu',
        'tempat_lahir_ibu',
        'tanggal_lahir_ibu',
        'kewarganegaraan_ibu',
        'agama_ibu',
        'pekerjaan_ibu',
        'alamat_ibu',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_lahir_ayah' => 'date',
            'tanggal_lahir_ibu' => 'date',
            'biodata_lengkap_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Determine whether the citizen account has been verified by an admin.
     */
    public function isVerified(): bool
    {
        return $this->status_verifikasi === 'terverifikasi';
    }

    /**
     * Determine whether the citizen is waiting for admin verification.
     */
    public function isPendingVerification(): bool
    {
        return $this->status_verifikasi === 'menunggu';
    }

    /**
     * Determine whether the citizen verification was rejected.
     */
    public function isRejectedVerification(): bool
    {
        return $this->status_verifikasi === 'ditolak';
    }

    /**
     * Determine whether the citizen has submitted complete biodata.
     */
    public function hasCompleteBiodata(): bool
    {
        return $this->biodata_lengkap_at !== null
            && filled($this->nik)
            && filled($this->nama)
            && filled($this->jenis_kelamin)
            && filled($this->tempat_lahir)
            && $this->tanggal_lahir !== null
            && filled($this->pekerjaan)
            && filled($this->agama)
            && filled($this->alamat)
            && filled($this->no_hp)
            && filled($this->status_pernikahan);
    }

    /**
     * Mutator to guarantee kewarganegaraan matches MySQL ENUM ('WNI', 'WNA').
     */
    public function setKewarganegaraanAttribute($value): void
    {
        $v = strtoupper(trim((string) $value));
        $this->attributes['kewarganegaraan'] = ($v === 'WNA' || str_contains($v, 'ASING')) ? 'WNA' : 'WNI';
    }

    /**
     * Mutator to guarantee kewarganegaraan_ayah matches MySQL ENUM ('WNI', 'WNA').
     */
    public function setKewarganegaraanAyahAttribute($value): void
    {
        if (is_null($value) || $value === '') {
            $this->attributes['kewarganegaraan_ayah'] = 'WNI';
            return;
        }
        $v = strtoupper(trim((string) $value));
        $this->attributes['kewarganegaraan_ayah'] = ($v === 'WNA' || str_contains($v, 'ASING')) ? 'WNA' : 'WNI';
    }

    /**
     * Mutator to guarantee kewarganegaraan_ibu matches MySQL ENUM ('WNI', 'WNA').
     */
    public function setKewarganegaraanIbuAttribute($value): void
    {
        if (is_null($value) || $value === '') {
            $this->attributes['kewarganegaraan_ibu'] = 'WNI';
            return;
        }
        $v = strtoupper(trim((string) $value));
        $this->attributes['kewarganegaraan_ibu'] = ($v === 'WNA' || str_contains($v, 'ASING')) ? 'WNA' : 'WNI';
    }

    /**
     * Get the user account associated with the citizen.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Get the complaints submitted by the citizen.
     */
    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'warga_id', 'id_warga');
    }

    /**
     * Get the letter submissions requested by the citizen.
     */
    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'warga_id', 'id_warga');
    }
}
