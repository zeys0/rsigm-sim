<?php

namespace Tests\Feature;

use App\Services\KlinikIntegrasiService;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class KlinikIntegrasiControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = Mockery::mock(KlinikIntegrasiService::class);
        $this->app->instance(KlinikIntegrasiService::class, $this->service);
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

    // ── Update kunjungan Klinik Integrasi ────────────────────────────────────

    public function test_update_klinik_integrasi_berhasil()
    {
        $this->service->shouldReceive('validate')->once()->andReturn(true);
        $this->service->shouldReceive('validateRequestPersetujuan')->once()->andReturnUsing(function ($r) { return $r; });
        $this->service
            ->shouldReceive('update')
            ->once()
            ->andReturn(response()->json(['status' => true, 'message' => 'Update data sukses.']));

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('klinikIntegrasi/update', ['log_id' => 1])
            ->assertStatus(200)
            ->assertJson(['status' => true]);
    }

    public function test_update_klinik_integrasi_gagal_jika_tidak_diizinkan()
    {
        $this->service->shouldReceive('validate')->once()->andReturn(false);
        $this->service->shouldReceive('update')->never();

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('klinikIntegrasi/update', ['log_id' => 1])
            ->assertStatus(200)
            ->assertJson([
                'status'  => false,
                'message' => 'Simpan data gagal. Pengguna tidak diizinkan mengubah data persetujuan',
            ]);
    }
}
