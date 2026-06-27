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
        Schema::create('riwayat_kondisi_alat', function (Blueprint $table) {

            $table->id('id_riwayat');

            $table->foreignId('id_alat')
                ->constrained('alat', 'id_alat')
                ->cascadeOnDelete();

            $table->string('kondisi_sebelumnya', 100)
                ->nullable();

            $table->string('kondisi_sekarang', 100);

            $table->text('keterangan')
                ->nullable();

            $table->dateTime('tanggal')
                ->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kondisi_alat');
    }
};
