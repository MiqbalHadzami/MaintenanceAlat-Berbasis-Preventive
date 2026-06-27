<?php

namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data sampel kota beserta tarif ongkir alat berat pertanian
        $dataKota = [
            [
                'nama_kota' => 'Kota Karawang',
                'tarif_ongkir' => 100000.00,
            ],
            [
                'nama_kota' => 'Kota Bekasi',
                'tarif_ongkir' => 50000.00,
            ],
            [
                'nama_kota' => 'DKI Jakarta',
                'tarif_ongkir' => 120000.00,
            ],
            [
                'nama_kota' => 'Kota Depok',
                'tarif_ongkir' => 90000.00,
            ],
            [
                'nama_kota' => 'Kota Bogor',
                'tarif_ongkir' => 100000.00,
            ],
        ];

        // Looping untuk memasukkan data ke database
        foreach ($dataKota as $kota) {
            Wilayah::create($kota);
        }
    }
}