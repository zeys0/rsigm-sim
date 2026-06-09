<?php

namespace Tests\Feature;

use App\LogPendaftaran;
use App\Services\PendaftaranService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Mockery;
use Tests\TestCase;

class PendaftaranControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(PendaftaranService::class);
        $this->app->instance(PendaftaranService::class, $this->service);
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

    private function payloadDasar(array $overrides = []): array
    {
        return array_merge([
            'pasien_id'   => 1,
            'ktp_old'     => '1234567890123456',
            'keluhan'     => 'Sakit gigi',
            'instalasi_id' => 2,
            'unit_id'     => 5,
        ], $overrides);
    }

    // ── Rawat Jalan (instalasi_id = 2) ──────────────────────────────────────

    public function test_create_kunjungan_rawat_jalan_berhasil()
    {
        $this->service->shouldReceive('validateNewPasien')->once();
        $this->service->shouldReceive('createPendaftaran')->once()->andReturn(123);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'instalasi_id' => 2,
                'unit_id'      => 5,
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'pendaftaranId' => 123]);
    }

    // ── Rawat Inap (instalasi_id = 3) ───────────────────────────────────────

    public function test_create_kunjungan_rawat_inap_berhasil()
    {
        $this->service->shouldReceive('validateNewPasien')->once();
        $this->service->shouldReceive('createPendaftaran')->once()->andReturn(124);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'instalasi_id' => 3,
                'unit_id'      => null,
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'pendaftaranId' => 124]);
    }

    // ── IGD (instalasi_id = 1) ───────────────────────────────────────────────

    public function test_create_kunjungan_igd_berhasil()
    {
        $this->service->shouldReceive('validateNewPasien')->once();
        $this->service->shouldReceive('createPendaftaran')->once()->andReturn(125);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'instalasi_id' => 1,
                'igd_type'     => 3,
                'unit_id'      => null,
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'pendaftaranId' => 125]);
    }

    // ── Klinik Integrasi (instalasi_id = 4) ─────────────────────────────────

    public function test_create_kunjungan_klinik_integrasi_berhasil()
    {
        $this->service->shouldReceive('validateNewPasien')->once();
        $this->service->shouldReceive('createPendaftaran')->once()->andReturn(126);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'instalasi_id'     => 4,
                'klinik_integrasi' => 20,
                'unit_id'          => null,
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'pendaftaranId' => 126]);
    }

    // ── Radiologi (instalasi_id = 5) ─────────────────────────────────────────

    public function test_create_kunjungan_radiologi_berhasil()
    {
        $this->service->shouldReceive('validateNewPasien')->once();
        $this->service->shouldReceive('createPendaftaran')->once()->andReturn(127);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'instalasi_id' => 5,
                'radiologi'    => 23,
                'unit_id'      => null,
                'keluhan'      => null, // radiologi tidak wajib
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => true, 'pendaftaranId' => 127]);
    }

    // ── Validasi gagal ───────────────────────────────────────────────────────

    public function test_create_gagal_jika_ktp_kosong()
    {
        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'ktp_old' => null,
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    public function test_create_gagal_jika_ktp_kurang_dari_16_digit()
    {
        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar([
                'ktp_old' => '12345',
            ]))
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    public function test_create_gagal_jika_service_throw_exception()
    {
        $this->service->shouldReceive('validateNewPasien')->once();
        $this->service->shouldReceive('createPendaftaran')->once()
            ->andThrow(new \Exception('DB error'));

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('pendaftaran/create', $this->payloadDasar())
            ->assertStatus(200)
            ->assertJson(['status' => false, 'message' => 'Simpan data gagal.']);
    }
}
