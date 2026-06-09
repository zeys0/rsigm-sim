<?php

namespace Tests\Unit\Repositories;

use App\LogRekamMedis;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\LogRekamMedisRepository;
use App\Repositories\RawatInapRepository;
use Mockery;
use Tests\TestCase;

class RawatInapRepositoryTest extends TestCase
{
    /** @var \Mockery\MockInterface|LogRekamMedisRepository */
    protected $mockBase;

    /** @var RawatInapRepository */
    protected $repo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockBase = Mockery::mock(LogRekamMedisRepository::class);
        $this->repo     = new RawatInapRepository($this->mockBase);
    }

    protected function tearDown(): void
    {
        $this->addToAssertionCount(Mockery::getContainer()->mockery_getExpectationCount());
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_delegates_to_base_with_rawat_inap_tipe()
    {
        $mockRecord = Mockery::mock(LogRekamMedis::class);

        $this->mockBase->shouldReceive('get')
            ->once()
            ->with(123, LogType::RAWAT_INAP)
            ->andReturn($mockRecord);

        $result = $this->repo->get(123);

        $this->assertSame($mockRecord, $result);
    }

    public function test_get_returns_null_when_base_returns_null()
    {
        $this->mockBase->shouldReceive('get')
            ->once()
            ->with(999, LogType::RAWAT_INAP)
            ->andReturn(null);

        $result = $this->repo->get(999);

        $this->assertNull($result);
    }

    public function test_get_by_pendaftaran_delegates_to_base_with_rawat_inap_tipe()
    {
        $mockRecord = Mockery::mock(LogRekamMedis::class);

        $this->mockBase->shouldReceive('getByPendaftaran')
            ->once()
            ->with(456, LogType::RAWAT_INAP)
            ->andReturn($mockRecord);

        $result = $this->repo->getByPendaftaran(456);

        $this->assertSame($mockRecord, $result);
    }

    public function test_create_delegates_with_rawat_inap_tipe_and_ready_status()
    {
        $mockRecord = Mockery::mock(LogRekamMedis::class);

        $this->mockBase->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) {
                return $data['tipe']               === LogType::RAWAT_INAP
                    && $data['status']             === StatusTransaksi::READY
                    && $data['log_pendaftaran_id'] === 1
                    && $data['pasien_id']          === 2
                    && $data['user_id']            === 10;
            }))
            ->andReturn($mockRecord);

        $result = $this->repo->create(1, 10, 2, ['unit_id' => 19]);

        $this->assertSame($mockRecord, $result);
    }

    public function test_create_merges_detail_array()
    {
        $mockRecord = Mockery::mock(LogRekamMedis::class);

        $this->mockBase->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) {
                return isset($data['unit_id']) && $data['unit_id'] === 19
                    && isset($data['kamar_id']) && $data['kamar_id'] === 5;
            }))
            ->andReturn($mockRecord);

        $this->repo->create(1, 10, 2, ['unit_id' => 19, 'kamar_id' => 5]);
    }

    public function test_create_with_null_detail_does_not_throw()
    {
        $mockRecord = Mockery::mock(LogRekamMedis::class);

        $this->mockBase->shouldReceive('create')
            ->once()
            ->andReturn($mockRecord);

        $result = $this->repo->create(1, 10, 2, null);

        $this->assertSame($mockRecord, $result);
    }

    public function test_update_delegates_to_base_with_rawat_inap_tipe()
    {
        $this->mockBase->shouldReceive('updateById')
            ->once()
            ->with(
                789,
                ['information' => '{"key":"val"}', 'dokter_id' => 5],
                LogType::RAWAT_INAP
            );

        $this->repo->update(789, '{"key":"val"}', 5);
    }

    public function test_update_passes_null_dokter_id()
    {
        $this->mockBase->shouldReceive('updateById')
            ->once()
            ->with(
                789,
                ['information' => null, 'dokter_id' => null],
                LogType::RAWAT_INAP
            );

        $this->repo->update(789, null, null);
    }

    public function test_get_in_range_delegates_with_relationships()
    {
        $mockQuery = Mockery::mock('Illuminate\Database\Eloquent\Builder');

        $this->mockBase->shouldReceive('getInRange')
            ->once()
            ->with(
                '2026-01-01',
                '2026-12-31',
                LogType::RAWAT_INAP,
                Mockery::on(function ($with) {
                    return in_array('pasien', $with)
                        && in_array('dokter', $with)
                        && in_array('kamar.kamar_type', $with);
                })
            )
            ->andReturn($mockQuery);

        $result = $this->repo->getInRange('2026-01-01', '2026-12-31');

        $this->assertSame($mockQuery, $result);
    }
}
