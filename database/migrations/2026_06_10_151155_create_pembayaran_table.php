<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->foreignId('id_penyewaan')
                ->constrained('penyewaan', 'id_penyewaan')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_bayar')->nullable();

            $table->decimal('total_bayar', 10, 2);

            $table->string('metode_bayar', 100)->nullable();

            $table->enum('status', [
                'pending',
                'dibayar',
                'gagal'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
