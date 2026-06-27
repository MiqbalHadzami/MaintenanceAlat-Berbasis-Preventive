<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            // Denda kerusakan alat (terpisah dari denda keterlambatan)
            $table->decimal('denda_kerusakan', 12, 2)->default(0)->after('denda');
            $table->decimal('total_denda', 12, 2)->default(0)->after('denda_kerusakan');

            // Status pembayaran denda
            $table->enum('status_denda', [
                'tidak_ada',    // Tidak ada denda
                'belum_bayar',  // Ada denda tapi belum dilunasi
                'sudah_bayar',  // Denda sudah dilunasi
            ])->default('tidak_ada')->after('total_denda');

            // Catatan & dokumentasi kerusakan
            $table->text('catatan_kerusakan')->nullable()->after('hasil_inspeksi');
            $table->string('foto_kerusakan')->nullable()->after('catatan_kerusakan');
        });
    }

    public function down(): void
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropColumn([
                'denda_kerusakan',
                'total_denda',
                'status_denda',
                'catatan_kerusakan',
                'foto_kerusakan',
            ]);
        });
    }
};
