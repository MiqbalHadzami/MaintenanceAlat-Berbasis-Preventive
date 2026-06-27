<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\KategoriAlat;
use App\Models\Petani;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenyewaanFotoDiriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_rental_requires_foto_diri(): void
    {
        // 1. Create a category and available tool
        $kategori = KategoriAlat::create(['nama_kategori' => 'Traktor']);
        $alat = Alat::create([
            'kode_alat' => 'T-001',
            'nama_alat' => 'Traktor Bajak',
            'deskripsi' => 'Traktor bajak handal',
            'harga_sewa' => 100000,
            'status' => 'tersedia',
            'layak_disewa' => 'ya',
            'status_kesehatan' => 'baik',
            'id_kategori' => $kategori->id_kategori,
        ]);

        // 2. Create user with role pelanggan (2) and associated petani
        $user = User::create([
            'name' => 'Petani Budi',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 2,
        ]);

        Petani::create([
            'id_user' => $user->id,
            'nama_petani' => 'Petani Budi',
            'email' => 'budi@example.com',
        ]);

        // 3. Request without foto_diri
        $response = $this->actingAs($user, 'web')
            ->post(route('pelanggan.penyewaan.store'), [
                'id_alat' => $alat->id_alat,
                'tanggal_ambil' => date('Y-m-d'),
                'lama_sewa' => 3,
                'metode_pengiriman' => 'ambil_sendiri',
            ]);

        $response->assertSessionHasErrors('foto_diri');
    }

    public function test_rental_saves_foto_diri_to_storage_and_database(): void
    {
        // 1. Create a category and available tool
        $kategori = KategoriAlat::create(['nama_kategori' => 'Traktor']);
        $alat = Alat::create([
            'kode_alat' => 'T-002',
            'nama_alat' => 'Traktor Bajak 2',
            'deskripsi' => 'Traktor bajak handal 2',
            'harga_sewa' => 100000,
            'status' => 'tersedia',
            'layak_disewa' => 'ya',
            'status_kesehatan' => 'baik',
            'id_kategori' => $kategori->id_kategori,
        ]);

        // 2. Create user with role pelanggan (2) and associated petani
        $user = User::create([
            'name' => 'Petani Budi',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 2,
        ]);

        Petani::create([
            'id_user' => $user->id,
            'nama_petani' => 'Petani Budi',
            'email' => 'budi@example.com',
        ]);

        // Mock an uploaded file
        $file = UploadedFile::fake()->image('ktp_budi.jpg');

        // 3. Request with foto_diri
        $response = $this->actingAs($user, 'web')
            ->post(route('pelanggan.penyewaan.store'), [
                'id_alat' => $alat->id_alat,
                'tanggal_ambil' => date('Y-m-d'),
                'lama_sewa' => 3,
                'metode_pengiriman' => 'ambil_sendiri',
                'foto_diri' => $file,
            ]);

        $response->assertRedirect(route('pelanggan.penyewaan.index'));
        
        // Assert storage has the file under 'sewa_foto_diri'
        $this->assertDatabaseHas('penyewaan', [
            'lama_sewa' => 3,
            'status' => 'menunggu',
        ]);

        // Fetch created rental to get path
        $rental = \App\Models\Penyewaan::first();
        $this->assertNotNull($rental->foto_diri);
        
        // Verify storage file exists
        Storage::disk('public')->assertExists($rental->foto_diri);
    }
}
