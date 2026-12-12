<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_user';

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
        'id_user',
        'nama',
        'email',
        'password',
        'role',
        'foto_profil',
        'google_drive_email',
        'google_drive_access_token',
        'google_drive_refresh_token',
        'google_drive_token_expires_at',
        'google_drive_folder_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google_drive_access_token',
        'google_drive_refresh_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'google_drive_token_expires_at' => 'datetime',
            'google_drive_access_token' => 'encrypted',
            'google_drive_refresh_token' => 'encrypted',
        ];
    }

    /**
     * Determine whether the user has connected a Google Drive account.
     */
    public function isGoogleDriveConnected(): bool
    {
        return ! empty($this->google_drive_refresh_token) || ! empty($this->google_drive_access_token);
    }

    /**
     * Get the public URL for the user's profile photo if available.
     */
    public function getFotoProfilUrlAttribute(): ?string
    {
        if (! $this->foto_profil) {
            return null;
        }

        return asset('storage/' . ltrim($this->foto_profil, '/'));
    }

    /**
     * Get the administrator profile associated with the user.
     */
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'user_id', 'id_user');
    }

    /**
     * Get the citizen profile associated with the user.
     */
    public function warga(): HasOne
    {
        return $this->hasOne(Warga::class, 'user_id', 'id_user');
    }

    /**
     * Get the complaints created or handled by the user.
     */
    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'user_id', 'id_user');
    }

    /**
     * Get the letter submissions created or processed by the user.
     */
    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'user_id', 'id_user');
    }

    /**
     * Get the subdistrict profiles managed by the user.
     */
    public function profilKelurahan(): HasMany
    {
        return $this->hasMany(ProfilKelurahan::class, 'user_id', 'id_user');
    }

    /**
     * Get the news articles published by the user.
     */
    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class, 'user_id', 'id_user');
    }

    /**
     * Determine whether this user is a citizen whose account is verified by admin.
     */
    public function isVerifiedWarga(): bool
    {
        if ($this->role !== 'warga') {
            return false;
        }

        $warga = $this->relationLoaded('warga') ? $this->warga : $this->warga()->first();

        return $warga !== null && $warga->isVerified();
    }

    /**
     * Determine whether the authenticated user can access citizen service menus.
     */
    public function canAccessCitizenServices(): bool
    {
        if ($this->role === 'admin') {
            return false;
        }

        return $this->isVerifiedWarga();
    }
}
