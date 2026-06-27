<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\KategoriAlat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailAlatTest extends TestCase
{
    use RefreshDatabase;

    private function buatAlat(array $overrides = []): Alat
    {
        $kategori = KategoriAlat::create(['nama_kategori' => 'Traktor']);

        return Alat::create(array_merge([
            'kode_alat'       => 'T-DET-001',
            'nama_alat'       => 'Traktor Detail Test',
            'deskripsi'       => 'Alat test untuk halaman detail.',
            'harga_sewa'      => 150000,
            'stok'            => 2,
            'kondisi'         => 'baik',
            'status'          => 'tersedia',
            'layak_disewa'    => 'ya',
            'status_kesehatan'=> 'baik',
            'jam_operasional' => 40,
            'threshold_jam'   => 200,
            'id_kategori'     => $kategori->id_kategori,
        ], $overrides));
    }

    /** Halaman detail dapat diakses publik (tanpa login) dan mengembalikan 200 */
    public function test_detail_alat_accessible_by_public(): void
    {
        $alat = $this->buatAlat();

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
    }

    /** Halaman detail memuat nama alat yang benar */
    public function test_detail_alat_shows_correct_tool_name(): void
    {
        $alat = $this->buatAlat(['nama_alat' => 'Combinator Panen XL']);

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('Combinator Panen XL');
    }

    /** Halaman detail menampilkan harga sewa yang diformat */
    public function test_detail_alat_shows_price(): void
    {
        $alat = $this->buatAlat(['harga_sewa' => 250000]);

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('250.000'); // number_format separator
    }

    /** Halaman detail menampilkan metric IoT: jam operasional & threshold */
    public function test_detail_alat_shows_iot_metrics(): void
    {
        $alat = $this->buatAlat(['jam_operasional' => 80, 'threshold_jam' => 400]);

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('80');
        $response->assertSee('400');
    }

    /** Halaman detail menampilkan deskripsi alat */
    public function test_detail_alat_shows_description(): void
    {
        $alat = $this->buatAlat(['deskripsi' => 'Alat pemanen padi modern yang efisien.']);

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('Alat pemanen padi modern yang efisien.');
    }

    /** 404 jika id_alat tidak ada */
    public function test_detail_alat_returns_404_for_unknown_id(): void
    {
        $response = $this->get(route('katalog.show', 9999));

        $response->assertStatus(404);
    }

    /** Alat yang terkunci menampilkan overlay lock */
    public function test_detail_alat_locked_shows_status(): void
    {
        $alat = $this->buatAlat([
            'status'       => 'maintenance',
            'layak_disewa' => 'tidak',
        ]);

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('Sedang Perawatan');
    }

    /** Pelanggan login melihat tombol Sewa */
    public function test_logged_in_pelanggan_sees_sewa_button(): void
    {
        $alat = $this->buatAlat();

        $user = User::create([
            'name'     => 'Petani Tes',
            'email'    => 'petani@test.com',
            'password' => bcrypt('password'),
            'role'     => 2,
        ]);

        $response = $this->actingAs($user)->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('Ajukan Sewa Sekarang');
    }

    /** Tamu melihat tombol Login --}}
    public function test_guest_sees_login_button(): void
    {
        $alat = $this->buatAlat();

        $response = $this->get(route('katalog.show', $alat->id_alat));

        $response->assertStatus(200);
        $response->assertSee('Login untuk Sewa');
    }
}
