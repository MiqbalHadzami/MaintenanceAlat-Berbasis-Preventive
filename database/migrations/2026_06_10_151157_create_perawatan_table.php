<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perawatan', function (Blueprint $table) {

            $table->id('id_perawatan');

            $table->foreignId('id_alat')
                ->constrained('alat', 'id_alat')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_perawatan');

            $table->decimal('biaya_perawatan', 10, 2)
                ->default(0);

            $table->text('keterangan')->nullable();

            $table->enum('jenis_perawatan', [
                'preventive',
                'corrective'
            ])->default('preventive');

            $table->enum('status_perawatan', [
                'dijadwalkan',
                'selesai'
            ])->default('dijadwalkan');

            $table->integer('jam_servis')->default(0);

            $table->string('teknisi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perawatan');
    }
};
