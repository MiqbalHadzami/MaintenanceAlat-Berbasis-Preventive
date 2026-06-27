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
        // 1. BUAT MASTER TABEL WILAYAH TERLEBIH DAHULU
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id('id_wilayah');
            $table->string('nama_kota');
            $table->decimal('tarif_ongkir', 10, 2);
            $table->timestamps();
        });

        // 2. BARU BUAT TABEL PENGIRIMAN YANG BERELASI KE WILAYAH
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id('id_pengiriman');

            $table->foreignId('id_penyewaan')
                ->constrained('penyewaan', 'id_penyewaan')
                ->cascadeOnDelete();

            $table->foreignId('id_wilayah')
                ->nullable()
                ->constrained('wilayah', 'id_wilayah')
                ->nullOnDelete();

            $table->enum('metode_pengiriman', ['ambil_sendiri', 'diantarkan'])->default('ambil_sendiri');
            $table->text('alamat_tujuan')->nullable();
            $table->dateTime('tanggal_kirim')->nullable();
            $table->dateTime('tanggal_kembali')->nullable();
            $table->decimal('biaya_kirim', 10, 2)->default(0);

            $table->enum('status_pengiriman', [
                'menunggu',
                'siap_diambil',
                'proses_antar',
                'sampai_lokasi',
                'proses_kembali',
                'selesai'
            ])->default('menunggu');

            $table->string('nama_kurir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tabel pengiriman duluan karena dia yang memegang foreign key
        Schema::dropIfExists('pengiriman');
        Schema::dropIfExists('wilayah');
    }
};
