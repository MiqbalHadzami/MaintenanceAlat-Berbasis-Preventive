<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakan', function (Blueprint $table) {
            $table->id('id_laporan');

            $table->foreignId('id_alat')
                  ->constrained('alat', 'id_alat')
                  ->cascadeOnDelete();

            // Opsional: terhubung ke data pengembalian jika kerusakan ditemukan saat inspeksi
            $table->foreignId('id_pengembalian')
                  ->nullable()
                  ->constrained('pengembalian', 'id_pengembalian')
                  ->nullOnDelete();

            $table->string('judul_kerusakan', 200);
            $table->text('deskripsi_kerusakan');

            // Foto dokumentasi kerusakan (disimpan di storage/app/public/kerusakan/)
            $table->string('foto_kerusakan')->nullable();

            $table->enum('tingkat_kerusakan', ['ringan', 'sedang', 'berat']);

            $table->decimal('estimasi_biaya', 12, 2)->default(0);
            $table->decimal('biaya_aktual', 12, 2)->nullable();

            $table->enum('status_perbaikan', [
                'menunggu',      // Laporan baru masuk, belum ditangani
                'diperbaiki',    // Alat sedang di bengkel
                'selesai',       // Perbaikan selesai, alat siap digunakan
                'tidak_layak',   // Alat rusak total / write-off
            ])->default('menunggu');

            $table->string('teknisi', 100)->nullable();
            $table->date('tanggal_mulai_perbaikan')->nullable();
            $table->date('tanggal_selesai_perbaikan')->nullable();
            $table->text('catatan_teknisi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakan');
    }
};
