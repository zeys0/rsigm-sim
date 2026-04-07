<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use App\Repositories\BillingRepository;

class BillingRepositoryTest extends TestCase
{
    use MockeryPHPUnitIntegration;
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_finalize_billing_updates_status_done()
    {
        $logPendaftaranId = 99;
        $userId = 1;

        $mock = Mockery::mock('alias:App\LogBilling');
        $mock->shouldReceive('where')
            ->once()
            ->with('log_pendaftaran_id', '=', $logPendaftaranId)
            ->andReturnSelf();
        $mock->shouldReceive('update')
            ->once()
            ->with(['status' => 'Done', 'user_id' => $userId])
            ->andReturn(1);

        $repository = new BillingRepository;
        $repository->finalizeBilling($logPendaftaranId, $userId);
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_finalize_billing_passes_correct_user_id()
    {
        $logPendaftaranId = 42;
        $userId = 7;

        $mock = Mockery::mock('alias:App\LogBilling');
        $mock->shouldReceive('where')
            ->once()
            ->with('log_pendaftaran_id', '=', $logPendaftaranId)
            ->andReturnSelf();
        $mock->shouldReceive('update')
            ->once()
            ->with(Mockery::on(function ($data) use ($userId) {
                return $data['status'] === 'Done' && $data['user_id'] === $userId;
            }))
            ->andReturn(1);

        $repository = new BillingRepository;
        $repository->finalizeBilling($logPendaftaranId, $userId);
    }
}
