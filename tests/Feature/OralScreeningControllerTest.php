<?php

namespace Tests\Feature;

use App\Services\OralScreeningService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Mockery;
use Tests\TestCase;

class OralScreeningControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(OralScreeningService::class);
        $this->app->instance(OralScreeningService::class, $this->service);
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

    // ── Update kunjungan Oral Screening ──────────────────────────────────────

    public function test_update_oral_screening_berhasil()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(['status' => true, 'message' => 'OK', 'errors' => []]);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('oralScreening/update', ['log_id' => 1])
            ->assertStatus(200)
            ->assertJson(['status' => true, 'message' => 'Update data sukses.']);
    }

    public function test_update_oral_screening_gagal_dari_service()
    {
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(['status' => false, 'message' => 'Validasi gagal', 'errors' => ['field' => 'required']]);

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('oralScreening/update', ['log_id' => 999])
            ->assertStatus(200)
            ->assertJson(['status' => false, 'message' => 'Update data gagal.']);
    }
}
