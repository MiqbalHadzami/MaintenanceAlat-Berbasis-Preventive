<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {
            $table->id('id_alat');

            $table->foreignId('id_kategori')
                ->constrained('kategori_alat', 'id_kategori')
                ->cascadeOnDelete();

            $table->string('kode_alat', 50)->unique();

            $table->string('nama_alat', 150);

            $table->text('deskripsi')->nullable();

            $table->decimal('harga_sewa', 10, 2)->default(0);

            $table->integer('stok')->default(0);

            $table->enum('kondisi', [
                'baik',
                'cukup',
                'rusak'
            ])->default('baik');

            $table->string('gambar')->nullable();

            $table->enum('status', [
                'tersedia',
                'disewa',
                'maintenance',
                'rusak'
            ])->default('tersedia');

            $table->integer('jam_operasional')->default(0);

            $table->integer('threshold_jam')->default(50);

            $table->integer('skor_kesehatan')->default(100);

            $table->enum('status_kesehatan', [
                'baik',
                'perlu_perawatan',
                'rusak'
            ])->default('baik');

            $table->date('tanggal_servis_terakhir')->nullable();

            $table->enum('layak_disewa', [
                'ya',
                'tidak'
            ])->default('ya');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
