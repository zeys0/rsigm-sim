<?php

namespace Tests\Feature;

use App\Repositories\LogRadiologiRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\RadiologiService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class RadiologiControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    /** @var \Mockery\MockInterface */
    private $logRadiologiRepo;
    /** @var \Mockery\MockInterface */
    private $riwayatPasienRepo;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(RadiologiService::class);
        $this->app->instance(RadiologiService::class, $this->service);

        $this->logRadiologiRepo  = Mockery::mock(LogRadiologiRepository::class);
        $this->riwayatPasienRepo = Mockery::mock(RiwayatPasienRepository::class);
        $this->app->instance(LogRadiologiRepository::class, $this->logRadiologiRepo);
        $this->app->instance(RiwayatPasienRepository::class, $this->riwayatPasienRepo);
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

    // ── Update kunjungan Radiologi ───────────────────────────────────────────

    public function test_update_radiologi_berhasil()
    {
        $this->service
            ->shouldReceive('update')
            ->once();

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('radiologi/update', [
                'dokter_interpretasi' => 1,
            ])
            ->assertStatus(200)
            ->assertJson(['status' => true, 'message' => 'Update data sukses.']);
    }

    public function test_update_radiologi_gagal_validasi_dokter_interpretasi_kosong()
    {
        $this->service->shouldReceive('update')->never();

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('radiologi/update', [])
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    // ── Show detail kunjungan radiologi ──────────────────────────────────────

    public function test_show_detail_radiologi_memerlukan_autentikasi()
    {
        $this->get('radiologi/1')
            ->assertRedirect();
    }
}
