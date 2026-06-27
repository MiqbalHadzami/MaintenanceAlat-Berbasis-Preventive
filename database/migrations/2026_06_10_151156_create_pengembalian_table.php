<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');

            $table->foreignId('id_penyewaan')
                ->constrained('penyewaan', 'id_penyewaan')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_kembali')->nullable();

            $table->integer('hari_terlambat')->default(0);

            $table->decimal('denda', 10, 2)->default(0);

            $table->enum('kondisi_alat', [
                'baik',
                'cukup',
                'rusak'
            ])->default('baik');

            $table->integer('jam_penggunaan')->default(0);

            $table->text('hasil_inspeksi')->nullable();

            $table->enum('perlu_servis', [
                'ya',
                'tidak'
            ])->default('tidak');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
