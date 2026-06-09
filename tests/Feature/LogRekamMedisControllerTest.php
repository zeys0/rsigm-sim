<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LogRekamMedisControllerTest extends TestCase
{
    use DatabaseTransactions;

    private function aktingUser()
    {
        $user = factory(User::class)->create();
        return $this->actingAs($user)->withHeaders(['Accept' => 'application/json']);
    }

    private function insertFixture(): array
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('pasien')->insertOrIgnore([
            'id'               => 9900,
            'nama'             => 'Pasien Test LRM',
            'nomor_rm'         => 'TEST900',
            'tanggal_lahir'    => '1990-01-01',
            'kelamin'          => 'Laki-laki',
            'status_pernikahan'=> 'Belum Menikah',
            'alamat'           => 'Jl. Test No.1',
            'telp'             => '08000000000',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        DB::table('log_pendaftaran')->insertOrIgnore([
            'id'                => 9900,
            'nomor_pendaftaran' => 'TEST-9900',
            'pasien_id'         => 9900,
            'datetime'          => now(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $logId = DB::table('log_rekam_medis')->insertGetId([
            'log_pendaftaran_id' => 9900,
            'tipe'               => 'Oral Screening',
            'master_form'        => 'oral-screening',
            'pasien_id'          => 9900,
            'status'             => 'Ready',
            'information'        => '{}',
            'total'              => 0,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        return ['log_id' => $logId];
    }

    // ── show ─────────────────────────────────────────────────────────────────

    public function test_show_menampilkan_form_rekam_medis()
    {
        $fixture = $this->insertFixture();

        $this->aktingUser()
            ->withoutMiddleware()
            ->get("logRekamMedis/detail/{$fixture['log_id']}")
            ->assertStatus(200)
            ->assertViewIs('pages.formRekamMedis');
    }

    public function test_show_returns_404_jika_id_tidak_ada()
    {
        $this->aktingUser()
            ->withoutMiddleware()
            ->get('logRekamMedis/detail/999999999')
            ->assertStatus(404);
    }

    public function test_show_memerlukan_autentikasi()
    {
        $fixture = $this->insertFixture();

        $this->get("logRekamMedis/detail/{$fixture['log_id']}")
            ->assertRedirect();
    }

    // ── showUnit ─────────────────────────────────────────────────────────────

    public function test_show_unit_menampilkan_rekam_medis_detail_per_unit()
    {
        $fixture = $this->insertFixture();

        $this->aktingUser()
            ->withoutMiddleware()
            ->get("logRekamMedis/unit/detail/{$fixture['log_id']}")
            ->assertStatus(200)
            ->assertViewIs('pages.rekamMedisDetailPerUnit');
    }

    public function test_show_unit_returns_404_jika_id_tidak_ada()
    {
        $this->aktingUser()
            ->withoutMiddleware()
            ->get('logRekamMedis/unit/detail/999999999')
            ->assertStatus(404);
    }
}
