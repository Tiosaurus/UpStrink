<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranLimbah extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DIVERIFIKASI = 'Diverifikasi';
    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIVERIFIKASI,
        self::STATUS_DITOLAK,
    ];

    /** Aturan konversi poin terkunci: 1 kg = 10 poin. */
    public const POIN_PER_KG = 10;

    protected $table = 'setoran_limbah';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'jenis_sampah',
        'berat_perkiraan',
        'berat_asli',
        'drop_point',
        'foto_bukti',
        'poin_didapat',
        'catatan',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'berat_perkiraan' => 'decimal:2',
            'berat_asli' => 'decimal:2',
            'poin_didapat' => 'integer',
        ];
    }

    /**
     * Relasi invers ke pemilik setoran limbah.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
