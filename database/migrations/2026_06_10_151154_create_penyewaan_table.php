<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {

            $table->id('id_penyewaan');

            $table->foreignId('id_petani')
                ->constrained('petani', 'id_petani')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_ambil');

            $table->dateTime('tanggal_jatuh_tempo');

            $table->integer('lama_sewa');

            $table->decimal('total_biaya', 10, 2)
                ->default(0);

            $table->enum('status', [
                'menunggu',
                'berjalan',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
