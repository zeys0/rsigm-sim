<?php

namespace Tests\Feature\Pendaftaran;

use App\Pasien;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Test untuk route: POST /pendaftaran/create
 * Controller: PendaftaranController@createPendaftaranPasien
 *
 * Menggunakan DatabaseTransactions — setiap test di-wrap dalam transaksi
 * yang di-rollback otomatis, sehingga tidak memodifikasi data permanen.
 */
class CreatePendaftaranPasienTest extends TestCase
{
    use DatabaseTransactions;

    // -------------------------------------------------------------------------
    // Auth
    // -------------------------------------------------------------------------

    /** @test */
    public function unauthenticated_user_cannot_create_pendaftaran()
    {
        $response = $this->postJson('/pendaftaran/create', []);

        // JSON request ke route auth → 401
        $response->assertStatus(401);
    }

    // -------------------------------------------------------------------------
    // Payload helper — semua field FormRequest required untuk pasien baru
    // -------------------------------------------------------------------------

    private function validPayloadBase(): array
    {
        return [
            'nama'              => 'Budi Santoso',
            'alamat'            => 'Jl. Test No. 1',
            'agama'             => 'Islam',
            'golongan_darah'    => 'O',
            'tanggal_lahir'     => '1990-01-01',
            'kelamin'           => 'L',
            'status_pernikahan' => 'Belum Menikah',
            'keluhan'           => 'Sakit gigi',
            'alergi'            => '-',
            'ras_id'            => 1,
            'instalasi_id'      => '2',
            'unit_id'           => '1',
        ];
    }

    // -------------------------------------------------------------------------
    // Validasi KTP — ditangani controller (setelah FormRequest lulus)
    // -------------------------------------------------------------------------

    /** @test */
    public function fails_when_ktp_is_missing_for_new_patient()
    {
        $user = factory(User::class)->create();

        $payload = $this->validPayloadBase();
        // ktp tidak dikirim — FormRequest lulus, controller validation gagal

        $response = $this->actingAs($user)->postJson('/pendaftaran/create', $payload);

        $response->assertStatus(200);
        $this->assertFalse($response->json('status'));
        $this->assertNotEmpty($response->json('message'));
    }

    /** @test */
    public function fails_when_ktp_is_not_16_digits_for_new_patient()
    {
        $user = factory(User::class)->create();

        $payload = array_merge($this->validPayloadBase(), ['ktp' => '1234']);

        $response = $this->actingAs($user)->postJson('/pendaftaran/create', $payload);

        $response->assertStatus(200);
        $this->assertFalse($response->json('status'));
        $this->assertStringContainsString('16', $response->json('message'));
    }

    /** @test */
    public function fails_when_ktp_contains_non_numeric_characters()
    {
        $user = factory(User::class)->create();

        $payload = array_merge($this->validPayloadBase(), ['ktp' => 'ABCD123456789012']);

        $response = $this->actingAs($user)->postJson('/pendaftaran/create', $payload);

        $response->assertStatus(200);
        $this->assertFalse($response->json('status'));
    }

    /** @test */
    public function fails_when_ktp_old_is_missing_for_existing_patient()
    {
        $user   = factory(User::class)->create();
        $pasien = factory(Pasien::class)->create();

        // pasien_id ada → FormRequest tidak wajibkan nama/alamat/dll
        // tapi keluhan & instalasi_id & unit_id tetap wajib
        $response = $this->actingAs($user)->postJson('/pendaftaran/create', [
            'pasien_id'    => $pasien->id,
            'instalasi_id' => '2',
            'unit_id'      => '1',
            'keluhan'      => 'Sakit gigi',
            // ktp_old tidak dikirim → controller validation gagal
        ]);

        $response->assertStatus(200);
        $this->assertFalse($response->json('status'));
    }

    // -------------------------------------------------------------------------
    // Validasi FormRequest (field wajib untuk pasien baru)
    // -------------------------------------------------------------------------

    /** @test */
    public function fails_when_required_fields_missing_for_new_patient()
    {
        $user = factory(User::class)->create();

        // Hanya kirim ktp yang valid, tapi field lain tidak ada
        $response = $this->actingAs($user)->postJson('/pendaftaran/create', [
            'ktp' => '1234567890123456',
        ]);

        // FormRequest validation gagal → response error
        $response->assertStatus(422);
    }

    /** @test */
    public function fails_when_instalasi_id_is_missing()
    {
        $user = factory(User::class)->create();

        $response = $this->actingAs($user)->postJson('/pendaftaran/create', [
            'nama'          => 'Budi',
            'alamat'        => 'Jl. Test',
            'agama'         => 'Islam',
            'golongan_darah'=> 'O',
            'tanggal_lahir' => '1990-01-01',
            'kelamin'       => 'L',
            'status_pernikahan' => 'Belum Menikah',
            'alergi'        => '-',
            'ras_id'        => 1,
            'ktp'           => '1234567890123456',
            // instalasi_id tidak dikirim
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['instalasi_id']);
    }

    // -------------------------------------------------------------------------
    // Response structure
    // -------------------------------------------------------------------------

    /** @test */
    public function response_always_has_status_and_message_keys_when_formrequest_passes()
    {
        $user = factory(User::class)->create();

        // Kirim payload yang lolos FormRequest (ktp sengaja dihilangkan)
        // sehingga controller yang mengembalikan JSON {status, message}
        $response = $this->actingAs($user)->postJson('/pendaftaran/create', $this->validPayloadBase());

        $response->assertJsonStructure(['status', 'message']);
    }
}
