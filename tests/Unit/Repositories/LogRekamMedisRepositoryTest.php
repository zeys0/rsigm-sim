<?php

namespace Tests\Unit\Repositories;

use App\LogRekamMedis;
use App\Repositories\LogRekamMedisRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LogRekamMedisRepositoryTest extends TestCase
{
    use DatabaseTransactions;

    /** @var LogRekamMedisRepository */
    protected $repo;

    /** @var LogRekamMedis */
    protected $existing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repo = app(LogRekamMedisRepository::class);
        $this->existing = LogRekamMedis::first() ?? LogRekamMedis::create([
            'log_pendaftaran_id' => 99999,
            'tipe'               => 'Rawat Jalan',
            'pasien_id'          => 99999,
            'user_id'            => 99999,
            'tanggal_mulai'      => now()->toDateTimeString(),
            'status'             => 'Selesai',
        ]);
    }

    public function test_get_returns_record_by_id()
    {
        $result = $this->repo->get($this->existing->id);

        $this->assertNotNull($result);
        $this->assertEquals($this->existing->id, $result->id);
    }

    public function test_get_with_correct_tipe_returns_record()
    {
        $result = $this->repo->get($this->existing->id, $this->existing->tipe);

        $this->assertNotNull($result);
        $this->assertEquals($this->existing->id, $result->id);
    }

    public function test_get_with_wrong_tipe_returns_null()
    {
        $wrongTipe = $this->existing->tipe === 'Rawat Inap' ? 'Spesialis' : 'Rawat Inap';

        $result = $this->repo->get($this->existing->id, $wrongTipe);

        $this->assertNull($result);
    }

    public function test_get_returns_null_for_nonexistent_id()
    {
        $result = $this->repo->get(PHP_INT_MAX);

        $this->assertNull($result);
    }

    public function test_get_or_fail_throws_for_nonexistent_id()
    {
        $this->expectException(ModelNotFoundException::class);

        $this->repo->getOrFail(PHP_INT_MAX);
    }

    public function test_get_or_fail_returns_record()
    {
        $result = $this->repo->getOrFail($this->existing->id);

        $this->assertEquals($this->existing->id, $result->id);
    }

    public function test_get_by_pendaftaran_returns_record()
    {
        $record = LogRekamMedis::whereNotNull('log_pendaftaran_id')->first();

        $result = $this->repo->getByPendaftaran($record->log_pendaftaran_id);

        $this->assertNotNull($result);
        $this->assertEquals($record->log_pendaftaran_id, $result->log_pendaftaran_id);
    }

    public function test_get_by_pendaftaran_with_tipe_filter()
    {
        $record = LogRekamMedis::whereNotNull('log_pendaftaran_id')->first();

        $result = $this->repo->getByPendaftaran($record->log_pendaftaran_id, $record->tipe);

        $this->assertNotNull($result);
        $this->assertEquals($record->tipe, $result->tipe);
    }

    public function test_get_by_pendaftaran_returns_null_for_nonexistent()
    {
        $result = $this->repo->getByPendaftaran(PHP_INT_MAX);

        $this->assertNull($result);
    }

    public function test_create_persists_record()
    {
        $data = [
            'log_pendaftaran_id' => $this->existing->log_pendaftaran_id,
            'tipe'               => 'Rawat Inap',
            'pasien_id'          => $this->existing->pasien_id,
            'user_id'            => $this->existing->user_id,
            'information'        => json_encode(['test' => true]),
            'status'             => 'Ready',
        ];

        $result = $this->repo->create($data);

        $this->assertInstanceOf(LogRekamMedis::class, $result);
        $this->assertNotNull($result->id);
        $this->assertEquals('Rawat Inap', $result->tipe);
        $this->assertDatabaseHas('log_rekam_medis', ['id' => $result->id, 'tipe' => 'Rawat Inap']);
    }

    public function test_update_by_id_updates_record()
    {
        $newInformation = json_encode(['updated' => true]);

        $this->repo->updateById($this->existing->id, ['information' => $newInformation]);

        $this->assertDatabaseHas('log_rekam_medis', [
            'id'          => $this->existing->id,
            'information' => $newInformation,
        ]);
    }

    public function test_update_by_id_with_tipe_filter_only_updates_matching_tipe()
    {
        $wrongTipe = $this->existing->tipe === 'Rawat Inap' ? 'Spesialis' : 'Rawat Inap';
        $original  = $this->existing->information;

        $this->repo->updateById($this->existing->id, ['information' => '{"should":"not update"}'], $wrongTipe);

        $this->assertDatabaseHas('log_rekam_medis', [
            'id'          => $this->existing->id,
            'information' => $original,
        ]);
    }

    public function test_get_in_range_returns_query_builder()
    {
        $record = LogRekamMedis::whereNotNull('tanggal_mulai')->first();
        if (!$record) {
            $this->markTestSkipped('Tidak ada record dengan tanggal_mulai di DB test');
        }

        $date   = substr($record->tanggal_mulai, 0, 10);
        $result = $this->repo->getInRange($date, $date, $record->tipe);

        $this->assertGreaterThan(0, $result->count());
    }

    public function test_get_in_range_with_eager_loading()
    {
        $record = LogRekamMedis::whereNotNull('tanggal_mulai')->first();
        if (!$record) {
            $this->markTestSkipped('Tidak ada record dengan tanggal_mulai di DB test');
        }

        $date   = substr($record->tanggal_mulai, 0, 10);
        $result = $this->repo->getInRange($date, $date, $record->tipe, ['pasien', 'dokter']);

        $this->assertGreaterThan(0, $result->count());
    }

    public function test_get_in_range_returns_empty_for_out_of_range_date()
    {
        $result = $this->repo->getInRange('1990-01-01', '1990-01-02', 'Rawat Inap');

        $this->assertEquals(0, $result->count());
    }
}
