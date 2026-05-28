<?php

namespace Tests\Feature;

use App\MasterDokterEksternal;
use App\Services\DokterEksternalService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Mockery;
use Tests\TestCase;

class DokterEksternalControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(DokterEksternalService::class);
        $this->app->instance(DokterEksternalService::class, $this->service);
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function aktingUser()
    {
        $user = factory(User::class)->create();
        return $this->actingAs($user)->withHeaders(['Accept' => 'application/json']);
    }

    // ── index ────────────────────────────────────────────────────────────────

    public function test_index_menampilkan_halaman_data_dokter_eksternal()
    {
        $this->aktingUser()
            ->withoutMiddleware()
            ->get('/admin/dokterEksternal')
            ->assertStatus(200)
            ->assertViewIs('pages.dokter_eksternal.data_dokter_eksternal');
    }

    // ── store ────────────────────────────────────────────────────────────────

    public function test_store_berhasil_mengembalikan_json_status_true()
    {
        $this->service
            ->shouldReceive('store')
            ->once()
            ->andReturn(['status' => true, 'message' => 'Simpan data sukses.']);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/store', [
                'nama'    => 'Dr. Ahmad',
                'alamat'  => 'Jl. Merdeka No. 1',
                'telepon' => '08111222333',
            ])
            ->assertStatus(200)
            ->assertJson(['status' => true, 'message' => 'Simpan data sukses.']);
    }

    public function test_store_gagal_mengembalikan_json_status_false()
    {
        $this->service
            ->shouldReceive('store')
            ->once()
            ->andReturn(['status' => false, 'message' => 'Simpan data gagal.']);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/store', [
                'nama'    => 'Dr. Ahmad',
                'alamat'  => 'Jl. Merdeka No. 1',
                'telepon' => '08111222333',
            ])
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    public function test_store_validasi_nama_wajib_diisi()
    {
        $this->service->shouldNotReceive('store');

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/store', [
                'nama'    => '',
                'alamat'  => 'Jl. Merdeka No. 1',
                'telepon' => '08111222333',
            ])
            ->assertStatus(422);
    }

    public function test_store_validasi_alamat_wajib_diisi()
    {
        $this->service->shouldNotReceive('store');

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/store', [
                'nama'    => 'Dr. Ahmad',
                'alamat'  => '',
                'telepon' => '08111222333',
            ])
            ->assertStatus(422);
    }

    public function test_store_validasi_telepon_wajib_diisi()
    {
        $this->service->shouldNotReceive('store');

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/store', [
                'nama'    => 'Dr. Ahmad',
                'alamat'  => 'Jl. Merdeka No. 1',
                'telepon' => '',
            ])
            ->assertStatus(422);
    }

    // ── update ───────────────────────────────────────────────────────────────

    public function test_update_berhasil_mengembalikan_json_status_true()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(['status' => true, 'message' => 'Update data sukses.']);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/update/1', [
                'nama'    => 'Dr. Ahmad Updated',
                'alamat'  => 'Jl. Baru No. 9',
                'telepon' => '08999888777',
            ])
            ->assertStatus(200)
            ->assertJson(['status' => true, 'message' => 'Update data sukses.']);
    }

    public function test_update_validasi_nama_wajib_diisi()
    {
        $this->service->shouldNotReceive('update');

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('/admin/dokterEksternal/update/1', [
                'nama'    => '',
                'alamat'  => 'Jl. Baru',
                'telepon' => '08000',
            ])
            ->assertStatus(422);
    }

    // ── delete ───────────────────────────────────────────────────────────────

    public function test_delete_berhasil_mengembalikan_json_status_true()
    {
        $this->service
            ->shouldReceive('delete')
            ->once()
            ->with(1)
            ->andReturn(['status' => true, 'message' => 'Hapus data sukses.']);

        $this->aktingUser()
            ->withoutMiddleware()
            ->delete('/admin/dokterEksternal/delete/1')
            ->assertStatus(200)
            ->assertJson(['status' => true, 'message' => 'Hapus data sukses.']);
    }

    public function test_delete_gagal_mengembalikan_json_status_false()
    {
        $this->service
            ->shouldReceive('delete')
            ->once()
            ->andReturn(['status' => false, 'message' => 'Hapus data gagal.']);

        $this->aktingUser()
            ->withoutMiddleware()
            ->delete('/admin/dokterEksternal/delete/99')
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    // ── akses tanpa login ────────────────────────────────────────────────────

    public function test_store_tanpa_login_diarahkan_ke_halaman_login()
    {
        $this->post('/admin/dokterEksternal/store', [
            'nama'    => 'Dr. Ahmad',
            'alamat'  => 'Jl. Merdeka No. 1',
            'telepon' => '08111222333',
        ])->assertRedirect('/login');
    }

    public function test_index_tanpa_login_diarahkan_ke_halaman_login()
    {
        $this->get('/admin/dokterEksternal')
            ->assertRedirect('/login');
    }
}
