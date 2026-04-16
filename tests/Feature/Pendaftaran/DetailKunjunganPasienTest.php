<?php

namespace Tests\Feature\Pendaftaran;

use App\LogPendaftaran;
use App\RiwayatPasien;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Test untuk route: GET /pendaftaran/{id}/{tipe?}/{idRekamMedis?}
 * Controller: PendaftaranController@detailKunjunganPasien
 *
 * Menggunakan DatabaseTransactions — setiap test di-wrap dalam transaksi
 * yang di-rollback otomatis, sehingga tidak memodifikasi data permanen.
 */
class DetailKunjunganPasienTest extends TestCase
{
    use DatabaseTransactions;

    // -------------------------------------------------------------------------
    // Auth
    // -------------------------------------------------------------------------

    /** @test */
    public function unauthenticated_user_is_redirected_to_login()
    {
        $pendaftaran = factory(LogPendaftaran::class)->create();

        $response = $this->get("/pendaftaran/{$pendaftaran->id}");

        $response->assertRedirect('/login');
    }

    // -------------------------------------------------------------------------
    // Not Found
    // -------------------------------------------------------------------------

    /** @test */
    public function returns_error_when_pendaftaran_id_does_not_exist()
    {
        $user = factory(User::class)->create();

        $response = $this->actingAs($user)->get('/pendaftaran/999999');

        // Saat ini controller tidak punya 404 guard — test ini mendokumentasikan
        // bahwa akses ke ID tidak valid menghasilkan error (bukan halaman normal).
        // Jika sudah diperbaiki dengan findOrFail(), ubah assertion ke assertNotFound().
        $this->assertNotEquals(200, $response->status());
    }

    // -------------------------------------------------------------------------
    // Successful Load
    // -------------------------------------------------------------------------

    /** @test */
    public function authenticated_user_can_access_detail_kunjungan()
    {
        $user        = factory(User::class)->create();
        $pendaftaran = factory(LogPendaftaran::class)->create();

        $response = $this->actingAs($user)->get("/pendaftaran/{$pendaftaran->id}");

        $response->assertStatus(200);
    }

    /** @test */
    public function detail_kunjungan_loads_with_tipe_parameter()
    {
        $user        = factory(User::class)->create();
        $pendaftaran = factory(LogPendaftaran::class)->create();

        $response = $this->actingAs($user)->get("/pendaftaran/{$pendaftaran->id}/Billing");

        $response->assertStatus(200);
    }

    /** @test */
    public function view_receives_required_data()
    {
        $user        = factory(User::class)->create();
        $pendaftaran = factory(LogPendaftaran::class)->create();

        $response = $this->actingAs($user)->get("/pendaftaran/{$pendaftaran->id}");

        $response->assertStatus(200);
        $response->assertViewHas('logPendaftaran');
        $response->assertViewHas('form');
        $response->assertViewHas('riwayatPasienList');
        $response->assertViewHas('unitList');
    }

    /** @test */
    public function view_logpendaftaran_matches_requested_id()
    {
        $user        = factory(User::class)->create();
        $pendaftaran = factory(LogPendaftaran::class)->create();

        $response = $this->actingAs($user)->get("/pendaftaran/{$pendaftaran->id}");

        $response->assertStatus(200);
        $this->assertEquals(
            $pendaftaran->id,
            $response->viewData('logPendaftaran')->id
        );
    }

    // -------------------------------------------------------------------------
    // Riwayat Pasien (berbagai log_type)
    // -------------------------------------------------------------------------

    /** @test */
    public function detail_kunjungan_with_empty_riwayat_pasien_returns_empty_form()
    {
        $user        = factory(User::class)->create();
        $pendaftaran = factory(LogPendaftaran::class)->create();
        // Tidak ada riwayat_pasien yang dibuat

        $response = $this->actingAs($user)->get("/pendaftaran/{$pendaftaran->id}");

        $response->assertStatus(200);
        $this->assertEmpty($response->viewData('form'));
        $this->assertEmpty($response->viewData('riwayatPasienList'));
    }

    /** @test */
    public function riwayat_pasien_pendaftaran_type_does_not_add_to_form()
    {
        $user        = factory(User::class)->create();
        $pendaftaran = factory(LogPendaftaran::class)->create();

        // Tipe 'Pendaftaran' tidak memiliki case di switch → tidak masuk $form
        RiwayatPasien::create([
            'log_pendaftaran_id' => $pendaftaran->id,
            'unit_id'            => 1,
            'pasien_id'          => $pendaftaran->pasien_id,
            'pasien_type'        => 'pasien',
            'nomor_rm'           => $pendaftaran->nomor_rm,
            'log_type'           => 'Pendaftaran',
            'log_table'          => 'log_pendaftaran',
            'log_id'             => $pendaftaran->id,
            'log_status'         => 'Ready',
            'nomor_referensi'    => '',
            'datetime'           => now(),
            'total_cost'         => 0,
            'sort_riwayat_pasien'=> 0,
        ]);

        $response = $this->actingAs($user)->get("/pendaftaran/{$pendaftaran->id}");

        $response->assertStatus(200);
        $this->assertEmpty($response->viewData('form'));
    }
}
