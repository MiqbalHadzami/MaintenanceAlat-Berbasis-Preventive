<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_alat', function (Blueprint $table) {
            $table->id('id_monitoring');

            $table->foreignId('id_alat')
                ->constrained('alat', 'id_alat')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_monitoring')
                ->useCurrent();

            $table->integer('jam_penggunaan');

            $table->decimal('suhu_mesin', 5, 2)
                ->nullable();

            $table->decimal('getaran_mesin', 5, 2)
                ->nullable();

            $table->decimal('konsumsi_bbm', 5, 2)
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_alat');
    }
};
