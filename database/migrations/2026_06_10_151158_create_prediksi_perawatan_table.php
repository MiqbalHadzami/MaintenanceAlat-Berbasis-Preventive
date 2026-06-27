<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediksi_perawatan', function (Blueprint $table) {

            $table->id('id_prediksi');

            $table->foreignId('id_alat')
                ->constrained('alat', 'id_alat')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_prediksi')
                ->useCurrent();

            $table->enum('tingkat_risiko', [
                'rendah',
                'sedang',
                'tinggi'
            ]);

            $table->integer('estimasi_hari_servis')
                ->nullable();

            $table->text('rekomendasi')
                ->nullable();

            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi_perawatan');
    }
};
