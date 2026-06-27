<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Perbaikan: Nama tabel disesuaikan menjadi 'kategori_alat'
        $kategoriTraktorId = DB::table('kategori_alat')->insertGetId([
            'nama_kategori' => 'Traktor',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kategoriMesinPemanenId = DB::table('kategori_alat')->insertGetId([
            'nama_kategori' => 'Mesin Pemotong',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Perbaikan: Melengkapi data kolom sesuai dengan migration asli
        DB::table('alat')->insert([
            [
                'id_kategori'      => $kategoriTraktorId,
                'kode_alat'        => 'TRK-001',
                'nama_alat'        => 'Traktor Tangan',
                'deskripsi'        => 'Traktor tangan modern cocok untuk lahan sawah basah.',
                'harga_sewa'       => 150000,
                'stok'             => 5,
                'kondisi'          => 'baik',
                'gambar'           => null,
                'status'           => 'tersedia',
                'jam_operasional'  => 0,
                'threshold_jam'    => 50,
                'skor_kesehatan'   => 100,
                'status_kesehatan' => 'baik',
                'layak_disewa'     => 'ya',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'id_kategori'      => $kategoriTraktorId,
                'kode_alat'        => 'TRK-002',
                'nama_alat'        => 'Traktor Roda Empat',
                'deskripsi'        => 'Traktor roda empat skala besar untuk lahan kering dan luas.',
                'harga_sewa'       => 250000,
                'stok'             => 2,
                'kondisi'          => 'baik',
                'gambar'           => null,
                'status'           => 'tersedia',
                'jam_operasional'  => 0,
                'threshold_jam'    => 50,
                'skor_kesehatan'   => 100,
                'status_kesehatan' => 'baik',
                'layak_disewa'     => 'ya',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'id_kategori'      => $kategoriMesinPemanenId,
                'kode_alat'        => 'MPM-001',
                'nama_alat'        => 'Mesin Pemotong Padi',
                'deskripsi'        => 'Mesin pemotong padi otomatis untuk efisiensi panen.',
                'harga_sewa'       => 300000,
                'stok'             => 3,
                'kondisi'          => 'baik',
                'gambar'           => null,
                'status'           => 'tersedia',
                'jam_operasional'  => 0,
                'threshold_jam'    => 50,
                'skor_kesehatan'   => 100,
                'status_kesehatan' => 'baik',
                'layak_disewa'     => 'ya',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);
    }
}
