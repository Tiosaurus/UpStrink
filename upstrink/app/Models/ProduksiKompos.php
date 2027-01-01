<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduksiKompos extends Model
{
    use HasFactory;

    public const AKTIVITAS_PRODUKSI = 'produksi';
    public const AKTIVITAS_KEMAS_KATALOG = 'kemas_katalog';
    public const AKTIVITAS_PAKAI_INTERNAL = 'pakai_internal';

    public const AKTIVITAS_LIST = [
        self::AKTIVITAS_PRODUKSI,
        self::AKTIVITAS_KEMAS_KATALOG,
        self::AKTIVITAS_PAKAI_INTERNAL,
    ];

    protected $table = 'produksi_kompos';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'tanggal_olah',
        'jenis_aktivitas',
        'berat_sampah_diolah',
        'hasil_kompos',
        'kompos_keluar_kg',
        'produk_id',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_olah' => 'date',
            'berat_sampah_diolah' => 'decimal:2',
            'hasil_kompos' => 'decimal:2',
            'kompos_keluar_kg' => 'decimal:2',
        ];
    }

    /**
     * Relasi opsional ke produk tujuan saat jenis_aktivitas = 'kemas_katalog'.
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(ProdukBudidaya::class, 'produk_id')->withTrashed();
    }
}
