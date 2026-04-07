<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use App\Repositories\LogDepositRepository;

class LogDepositRepositoryTest extends TestCase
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
    public function test_create_top_up_creates_correct_log()
    {
        $mahasiswaId  = 10;
        $saldo        = 500000;
        $updatedSaldo = 750000;
        $userId       = 3;

        $fakeLog = new \stdClass;

        $mock = Mockery::mock('alias:App\LogDeposit');
        $mock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) use ($mahasiswaId, $saldo, $updatedSaldo, $userId) {
                return $data['mahasiswa_id'] === $mahasiswaId
                    && $data['log_type']     === 'Top Up Deposit'
                    && $data['deposit_in']   === $saldo
                    && $data['deposit_out']  === 0
                    && $data['sisa_saldo']   === $updatedSaldo
                    && $data['user_id']      === $userId
                    && $data['log_id']       === 0
                    && $data['log_tabel']    === '';
            }))
            ->andReturn($fakeLog);

        $repository = new LogDepositRepository;
        $result = $repository->createTopUp($mahasiswaId, $saldo, $updatedSaldo, $userId);

        $this->assertSame($fakeLog, $result);
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_create_billing_payment_creates_correct_log()
    {
        $mahasiswaId  = 10;
        $logBillingId = 55;
        $amount       = 200000;
        $updatedSaldo = 300000;
        $userId       = 3;

        $fakeLog = new \stdClass;

        $mock = Mockery::mock('alias:App\LogDeposit');
        $mock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) use ($mahasiswaId, $logBillingId, $amount, $updatedSaldo, $userId) {
                return $data['mahasiswa_id'] === $mahasiswaId
                    && $data['log_type']     === 'Billing'
                    && $data['log_table']    === 'log_billing'
                    && $data['log_id']       === $logBillingId
                    && $data['deposit_out']  === $amount
                    && $data['sisa_saldo']   === $updatedSaldo
                    && $data['user_id']      === $userId
                    && $data['keterangan']   === 'Pembayaran Kunjungan';
            }))
            ->andReturn($fakeLog);

        $repository = new LogDepositRepository;
        $result = $repository->createBillingPayment($mahasiswaId, $logBillingId, $amount, $updatedSaldo, $userId);

        $this->assertSame($fakeLog, $result);
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_create_top_up_deposit_out_is_zero()
    {
        $mock = Mockery::mock('alias:App\LogDeposit');
        $mock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) {
                return $data['deposit_out'] === 0;
            }))
            ->andReturn(new \stdClass);

        $repository = new LogDepositRepository;
        $repository->createTopUp(1, 100000, 100000, 1);
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_create_billing_payment_has_no_deposit_in()
    {
        $mock = Mockery::mock('alias:App\LogDeposit');
        $mock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) {
                return !array_key_exists('deposit_in', $data);
            }))
            ->andReturn(new \stdClass);

        $repository = new LogDepositRepository;
        $repository->createBillingPayment(1, 1, 100000, 0, 1);
    }
}
