<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengaduan';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_pengaduan';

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
        'id_pengaduan',
        'warga_id',
        'user_id',
        'kategori',
        'judul',
        'isi_pengaduan',
        'foto',
        'foto_lampiran',
        'status',
        'tanggapan',
        'tanggal_pengaduan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengaduan' => 'date',
            'foto_lampiran' => 'array',
        ];
    }

    /**
     * Return all attached complaint photos (primary + additional) as a unique list.
     *
     * @return array<int, string>
     */
    public function getAllFotosAttribute(): array
    {
        $items = [];
        if (! empty($this->foto)) {
            $items[] = (string) $this->foto;
        }
        if (is_array($this->foto_lampiran)) {
            foreach ($this->foto_lampiran as $path) {
                if (is_string($path) && $path !== '') {
                    $items[] = $path;
                }
            }
        }

        return array_values(array_unique($items));
    }

    /**
     * Get the citizen who filed the complaint.
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id', 'id_warga');
    }

    /**
     * Get the user who submitted or handled the complaint.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}

