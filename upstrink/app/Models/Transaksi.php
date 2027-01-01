<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    public const STATUSES = [
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
        self::STATUS_DIBATALKAN,
    ];

    protected $table = 'transaksi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'produk_id',
        'qty',
        'total_poin',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'total_poin' => 'integer',
        ];
    }

    /**
     * Relasi invers ke user penukar poin.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi invers ke produk budidaya (mendukung soft-deleted untuk riwayat).
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(ProdukBudidaya::class, 'produk_id')->withTrashed();
    }
}
