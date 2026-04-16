<?php

namespace Tests\Unit\Services;

use App\Repositories\BillingRepository;
use App\Repositories\LogPendaftaranRepository;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogTindakanRepository;
use App\Repositories\PasienRepository;
use App\Repositories\RekamMedisRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\SatuSehatRepository;
use App\Services\BillingService;
use App\Services\BpjsVclaimService;
use App\Services\FarmasiService;
use App\Services\IgdService;
use App\Services\KlinikIntegrasiService;
use App\Services\OralScreeningService;
use App\Services\PendaftaranService;
use App\Services\RadiologiService;
use App\Services\RawatInapService;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * Unit test untuk PendaftaranService::validateNewPasien()
 *
 * Method ini bertanggung jawab memvalidasi identitas pasien baru
 * sebelum pendaftaran dibuat.
 */
class PendaftaranServiceValidateTest extends TestCase
{
    private function makeService(array $overrides = []): PendaftaranService
    {
        $pasienRepo = $overrides['pasienRepository'] ?? $this->createMock(PasienRepository::class);

        return new PendaftaranService(
            $this->createMock(RiwayatPasienRepository::class),
            $this->createMock(LogPendaftaranRepository::class),
            $this->createMock(LogRadiologiRepository::class),
            $this->createMock(LogSpesialisRepository::class),
            $this->createMock(LogTindakanRepository::class),
            $this->createMock(IgdService::class),
            $this->createMock(OralScreeningService::class),
            $pasienRepo,
            $this->createMock(RawatInapService::class),
            $this->createMock(KlinikIntegrasiService::class),
            $this->createMock(RadiologiService::class),
            $this->createMock(FarmasiService::class),
            $this->createMock(BillingService::class),
            $this->createMock(BpjsVclaimService::class),
            $this->createMock(RekamMedisRepository::class),
            $this->createMock(SatuSehatRepository::class),
        );
    }

    private function makeRequest(array $data): Request
    {
        return new Request($data);
    }

    // -------------------------------------------------------------------------
    // Pasien lama (pasien_id sudah ada) — skip validasi
    // -------------------------------------------------------------------------

    /** @test */
    public function skip_validation_when_pasien_id_is_set()
    {
        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->expects($this->never())
            ->method('isPasienIdentityRegistered');

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest(['pasien_id' => 99]);

        // Tidak boleh throw exception
        $service->validateNewPasien($request);
        $this->assertTrue(true);
    }

    // -------------------------------------------------------------------------
    // Pasien baru tanpa identitas
    // -------------------------------------------------------------------------

    /** @test */
    public function throws_when_no_identity_and_patient_is_adult()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessageRegExp('/Tanda Pengenal/');

        $service = $this->makeService();
        $request = $this->makeRequest([
            'tipe_pasien' => 'Dewasa',
            // ktp, sim, passport kosong semua
        ]);

        $service->validateNewPasien($request);
    }

    /** @test */
    public function allows_registration_without_identity_for_pediatric_patient()
    {
        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->expects($this->never())
            ->method('isPasienIdentityRegistered');

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest([
            'tipe_pasien' => 'Pediatric',
            // ktp, sim, passport kosong — Pediatric boleh tanpa identitas
        ]);

        $service->validateNewPasien($request);
        $this->assertTrue(true);
    }

    // -------------------------------------------------------------------------
    // Pasien baru dengan identitas yang sudah terdaftar
    // -------------------------------------------------------------------------

    /** @test */
    public function throws_when_ktp_already_registered()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Pasien sudah terdaftar');

        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->method('isPasienIdentityRegistered')->willReturn(true);

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest(['ktp' => '1234567890123456']);

        $service->validateNewPasien($request);
    }

    /** @test */
    public function throws_when_sim_already_registered()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Pasien sudah terdaftar');

        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->method('isPasienIdentityRegistered')->willReturn(true);

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest(['sim' => 'SIM123456789']);

        $service->validateNewPasien($request);
    }

    /** @test */
    public function throws_when_passport_already_registered()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Pasien sudah terdaftar');

        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->method('isPasienIdentityRegistered')->willReturn(true);

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest(['passport' => 'B1234567']);

        $service->validateNewPasien($request);
    }

    // -------------------------------------------------------------------------
    // Pasien baru dengan identitas yang belum terdaftar
    // -------------------------------------------------------------------------

    /** @test */
    public function allows_registration_when_identity_not_yet_registered()
    {
        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->method('isPasienIdentityRegistered')->willReturn(false);

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest(['ktp' => '1234567890123456']);

        $service->validateNewPasien($request);
        $this->assertTrue(true);
    }

    /** @test */
    public function passes_ktp_sim_passport_correctly_to_repository()
    {
        $ktp      = '1234567890123456';
        $sim      = 'SIM999';
        $passport = 'PASS999';

        $pasienRepo = $this->createMock(PasienRepository::class);
        $pasienRepo->expects($this->once())
            ->method('isPasienIdentityRegistered')
            ->with($ktp, $sim, $passport)
            ->willReturn(false);

        $service = $this->makeService(['pasienRepository' => $pasienRepo]);
        $request = $this->makeRequest([
            'ktp'      => $ktp,
            'sim'      => $sim,
            'passport' => $passport,
        ]);

        $service->validateNewPasien($request);
    }
}
