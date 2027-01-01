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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('produk_id')
                ->constrained('produk_budidaya')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('total_poin');
            $table->enum('status', ['Diproses', 'Selesai', 'Dibatalkan'])->default('Diproses');
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
            $table->index(['produk_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
