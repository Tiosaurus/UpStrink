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
        Schema::create('produksi_kompos', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_olah');
            $table->enum('jenis_aktivitas', ['produksi', 'kemas_katalog', 'pakai_internal']);
            $table->decimal('berat_sampah_diolah', 8, 2)->default(0.00);
            $table->decimal('hasil_kompos', 8, 2)->default(0.00);
            $table->decimal('kompos_keluar_kg', 8, 2)->default(0.00);
            $table->foreignId('produk_id')
                ->nullable()
                ->constrained('produk_budidaya')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('tanggal_olah');
            $table->index('jenis_aktivitas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produksi_kompos');
    }
};
