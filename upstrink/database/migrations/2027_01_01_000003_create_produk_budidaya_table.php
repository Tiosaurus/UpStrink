<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produk_budidaya', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk', 150);
            $table->string('kategori', 100);
            $table->text('deskripsi');
            $table->unsignedInteger('harga_poin');
            $table->unsignedInteger('stok')->default(0);
            $table->string('foto_produk', 255)->nullable();
            $table->string('sumber_mitra', 150)->nullable();
            $table->enum('kategori_mitra', ['Pengumpulan', 'Budidaya', 'Benih', 'Lainnya'])->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('kategori');
            $table->index('kategori_mitra');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_budidaya');
    }
};
