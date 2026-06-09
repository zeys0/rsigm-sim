<?php

namespace Tests\Feature;

use App\Repositories\RawatInapRepository;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class RawatInapControllerTest extends TestCase
{
    use DatabaseTransactions;

    /** @var \Mockery\MockInterface */
    private $repository;

    public function setUp(): void
    {
        parent::setUp();
        $this->repository = Mockery::mock(RawatInapRepository::class);
        $this->app->instance(RawatInapRepository::class, $this->repository);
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

    // ── Update berhasil ─────────────────────────────────────────────────────

    public function test_update_rawat_inap_berhasil()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        $logId = DB::table('log_rekam_medis')->insertGetId([
            'log_pendaftaran_id' => 1,
            'tipe'               => 'Rawat Inap',
            'pasien_id'          => 1,
            'status'             => 'Ready',
            'information'        => '{}',
            'total'              => 0,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->repository->shouldReceive('updateKetersediaanKamar')->once();

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('rawatInap/update', [
                'log_id'    => $logId,
                'kamar_id'  => null,
                'dokter_id' => null,
                'keterangan'=> 'Test update',
            ])
            ->assertStatus(200)
            ->assertJson(['status' => true, 'message' => 'Update data sukses.']);
    }

    public function test_update_rawat_inap_gagal_jika_log_id_tidak_ada()
    {
        $this->repository->shouldReceive('updateKetersediaanKamar')->never();

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('rawatInap/update', ['log_id' => 999999999])
            ->assertStatus(200)
            ->assertJson(['status' => false, 'message' => 'Update data gagal.']);
    }

    // ── Tenaga medis wajib diisi jika ada tindakan ──────────────────────────

    public function test_update_rawat_inap_gagal_jika_tindakan_tanpa_tenaga_medis()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        $logId = DB::table('log_rekam_medis')->insertGetId([
            'log_pendaftaran_id' => 1,
            'tipe'               => 'Rawat Inap',
            'pasien_id'          => 1,
            'status'             => 'Ready',
            'information'        => '{}',
            'total'              => 0,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->aktingUser()
            ->withoutMiddleware()
            ->post('rawatInap/update', [
                'log_id'         => $logId,
                'tindakan_id'    => 1,
                'biaya_tindakan' => 50000,
                // tenaga_medis_id dan sebagai sengaja tidak diisi
            ])
            ->assertStatus(200)
            ->assertJson(['status' => false, 'message' => 'Mohon, masukan nama atau status tenaga medis']);
    }
}
