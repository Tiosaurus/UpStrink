<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProdukBudidaya extends Model
{
    use HasFactory, SoftDeletes;

    public const KATEGORI_MITRA_PENGUMPULAN = 'Pengumpulan';
    public const KATEGORI_MITRA_BUDIDAYA = 'Budidaya';
    public const KATEGORI_MITRA_BENIH = 'Benih';
    public const KATEGORI_MITRA_LAINNYA = 'Lainnya';

    public const KATEGORI_MITRA_LIST = [
        self::KATEGORI_MITRA_PENGUMPULAN,
        self::KATEGORI_MITRA_BUDIDAYA,
        self::KATEGORI_MITRA_BENIH,
        self::KATEGORI_MITRA_LAINNYA,
    ];

    protected $table = 'produk_budidaya';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga_poin',
        'stok',
        'foto_produk',
        'sumber_mitra',
        'kategori_mitra',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_poin' => 'integer',
            'stok' => 'integer',
        ];
    }

    /**
     * Relasi 1:N ke transaksi penukaran poin produk ini.
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'produk_id');
    }

    /**
     * Relasi 1:N ke riwayat pengemasan kompos curah (kg) ke katalog (pcs).
     */
    public function alokasiKompos(): HasMany
    {
        return $this->hasMany(ProduksiKompos::class, 'produk_id');
    }
}
