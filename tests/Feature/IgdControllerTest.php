<?php

namespace Tests\Feature;

use App\Repositories\LogIgdRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\IgdService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Mockery;
use Tests\TestCase;

class IgdControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    /** @var \Mockery\MockInterface */
    private $logIgdRepo;
    /** @var \Mockery\MockInterface */
    private $riwayatPasienRepo;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(IgdService::class);
        $this->app->instance(IgdService::class, $this->service);

        $this->logIgdRepo        = Mockery::mock(LogIgdRepository::class);
        $this->riwayatPasienRepo = Mockery::mock(RiwayatPasienRepository::class);
        $this->app->instance(LogIgdRepository::class, $this->logIgdRepo);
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

    // ── Update kunjungan IGD ─────────────────────────────────────────────────

    public function test_update_igd_berhasil()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(response()->json(['status' => true, 'message' => 'Update data sukses.']));

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('igd/update', [
                'log_id'    => 1,
                'dokter_id' => 1,
            ])
            ->assertStatus(200)
            ->assertJson(['status' => true]);
    }

    public function test_update_igd_gagal_dari_service()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(response()->json(['status' => false, 'message' => 'Update data gagal.']));

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('igd/update', ['log_id' => 999])
            ->assertStatus(200)
            ->assertJson(['status' => false]);
    }

    // ── Show detail kunjungan IGD ────────────────────────────────────────────

    public function test_show_detail_igd_memerlukan_autentikasi()
    {
        $this->get('igd/dataDetailIgd?id=1')
            ->assertRedirect();
    }
}
