<?php

namespace Tests\Feature;

use App\Repositories\LogSpesialisRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\SpesialisService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Mockery;
use Tests\TestCase;

class SpesialisControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    /** @var \Mockery\MockInterface */
    private $logSpesialisRepo;
    /** @var \Mockery\MockInterface */
    private $riwayatPasienRepo;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(SpesialisService::class);
        $this->app->instance(SpesialisService::class, $this->service);

        $this->logSpesialisRepo  = Mockery::mock(LogSpesialisRepository::class);
        $this->riwayatPasienRepo = Mockery::mock(RiwayatPasienRepository::class);
        $this->app->instance(LogSpesialisRepository::class, $this->logSpesialisRepo);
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

    // ── Update kunjungan spesialis ───────────────────────────────────────────

    public function test_update_spesialis_berhasil()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(response()->json(['status' => true, 'message' => 'Update data sukses.']));

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('spesialis/update', [
                'log_id'    => 1,
                'dokter_id' => 1,
            ])
            ->assertStatus(200)
            ->assertJson(['status' => true]);
    }

    public function test_update_spesialis_gagal_dari_service()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(response()->json(['status' => false, 'message' => 'Update data gagal.']));

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('spesialis/update', ['log_id' => 999])
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    // ── Show detail kunjungan spesialis ──────────────────────────────────────

    public function test_show_detail_spesialis_memerlukan_autentikasi()
    {
        $this->get('spesialis/1')
            ->assertRedirect();
    }
}
