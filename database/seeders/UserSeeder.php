<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin di tabel users
        DB::table('users')->insert([
            'name' => 'Admin Maintenance',
            'email' => 'admin@gmail.com',
            'role' => 1, // Admin
            'status' => 1,
            'password' => Hash::make('admin123'),
            'no_hp' => '081111111111',
            'alamat' => 'Jl. Admin Sukses No.1',
            'google_id' => null,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Buat Akun Petani di tabel users dan ambil ID-nya untuk tabel petani
        $idUserPetani = DB::table('users')->insertGetId([
            'name' => 'Petani Makmur',
            'email' => 'petani@gmail.com',
            'role' => 2, // Petani
            'status' => 1,
            'password' => Hash::make('petani123'),
            'no_hp' => '082222222222',
            'alamat' => 'Jl. Sawah Hijau No.10, Karawang',
            'google_id' => null,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. PENTING: Masukkan juga data profil ke tabel 'petani' agar sinkron
        DB::table('petani')->insert([
            'id_user' => $idUserPetani, // Hubungkan dengan id dari tabel users
            'nama_petani' => 'Petani Makmur',
            'alamat' => 'Jl. Sawah Hijau No.10, Karawang',
            'no_hp' => '082222222222',
            'email' => 'petani@gmail.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
