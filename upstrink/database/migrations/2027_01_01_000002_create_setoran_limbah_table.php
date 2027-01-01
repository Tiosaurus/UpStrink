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
        Schema::create('setoran_limbah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('jenis_sampah', 100);
            $table->decimal('berat_perkiraan', 8, 2);
            $table->decimal('berat_asli', 8, 2)->nullable();
            $table->string('drop_point', 150);
            $table->string('foto_bukti', 255);
            $table->unsignedInteger('poin_didapat')->default(0);
            $table->text('catatan')->nullable();
            $table->enum('status', ['Menunggu', 'Diverifikasi', 'Ditolak'])->default('Menunggu');
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran_limbah');
    }
};
