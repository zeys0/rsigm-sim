<?php

namespace Tests\Unit\Services;

use App\Repositories\DokterEksternalRepository;
use App\Services\DokterEksternalService;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class DokterEksternalServiceTest extends TestCase
{
    /** @var \Mockery\MockInterface */
    private $repository;

    /** @var DokterEksternalService */
    private $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->repository = Mockery::mock(DokterEksternalRepository::class);
        $this->service    = new DokterEksternalService($this->repository);
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function buatRequest(array $data = []): Request
    {
        return new Request(array_merge([
            'nama'    => 'Dr. Test',
            'alamat'  => 'Jl. Test No. 1',
            'telepon' => '08123456789',
        ], $data));
    }

    // ── store ────────────────────────────────────────────────────────────────

    public function test_store_berhasil_mengembalikan_status_true()
    {
        $this->repository
            ->shouldReceive('create')
            ->once()
            ->with([
                'nama'    => 'Dr. Test',
                'alamat'  => 'Jl. Test No. 1',
                'telepon' => '08123456789',
            ])
            ->andReturn((object) ['id' => 1]);

        $result = $this->service->store($this->buatRequest());

        $this->assertTrue($result['status']);
        $this->assertEquals('Simpan data sukses.', $result['message']);
    }

    public function test_store_repository_mengembalikan_null_maka_status_false()
    {
        $this->repository
            ->shouldReceive('create')
            ->once()
            ->andReturn(null);

        $result = $this->service->store($this->buatRequest());

        $this->assertFalse($result['status']);
        $this->assertEquals('Simpan data gagal.', $result['message']);
    }

    public function test_store_exception_mengembalikan_status_false_dengan_pesan_error()
    {
        $this->repository
            ->shouldReceive('create')
            ->once()
            ->andThrow(new \Exception('Koneksi database gagal'));

        $result = $this->service->store($this->buatRequest());

        $this->assertFalse($result['status']);
        $this->assertEquals('Koneksi database gagal', $result['message']);
    }

    public function test_store_mengirim_field_yang_benar_ke_repository()
    {
        $request = $this->buatRequest([
            'nama'    => 'Dr. Khusus',
            'alamat'  => 'Jl. Khusus No. 7',
            'telepon' => '08777777777',
        ]);

        $this->repository
            ->shouldReceive('create')
            ->once()
            ->with([
                'nama'    => 'Dr. Khusus',
                'alamat'  => 'Jl. Khusus No. 7',
                'telepon' => '08777777777',
            ])
            ->andReturn((object) ['id' => 5]);

        $result = $this->service->store($request);

        $this->assertTrue($result['status']);
    }

    // ── update ───────────────────────────────────────────────────────────────

    public function test_update_berhasil_mengembalikan_status_true()
    {
        $request = $this->buatRequest(['id' => 1]);

        $this->repository
            ->shouldReceive('update')
            ->once()
            ->with(1, [
                'nama'    => 'Dr. Test',
                'alamat'  => 'Jl. Test No. 1',
                'telepon' => '08123456789',
            ])
            ->andReturn(true);

        $result = $this->service->update($request);

        $this->assertTrue($result['status']);
        $this->assertEquals('Update data sukses.', $result['message']);
    }

    public function test_update_repository_mengembalikan_false_maka_status_false()
    {
        $request = $this->buatRequest(['id' => 1]);

        $this->repository
            ->shouldReceive('update')
            ->once()
            ->andReturn(false);

        $result = $this->service->update($request);

        $this->assertFalse($result['status']);
        $this->assertEquals('Update data gagal.', $result['message']);
    }

    public function test_update_exception_mengembalikan_status_false()
    {
        $request = $this->buatRequest(['id' => 99]);

        $this->repository
            ->shouldReceive('update')
            ->once()
            ->andThrow(new \Exception('Record tidak ditemukan'));

        $result = $this->service->update($request);

        $this->assertFalse($result['status']);
        $this->assertEquals('Record tidak ditemukan', $result['message']);
    }

    // ── delete ───────────────────────────────────────────────────────────────

    public function test_delete_berhasil_mengembalikan_status_true()
    {
        $this->repository
            ->shouldReceive('delete')
            ->once()
            ->with(1)
            ->andReturn(true);

        $result = $this->service->delete(1);

        $this->assertTrue($result['status']);
        $this->assertEquals('Hapus data sukses.', $result['message']);
    }

    public function test_delete_repository_mengembalikan_false_maka_status_false()
    {
        $this->repository
            ->shouldReceive('delete')
            ->once()
            ->with(99)
            ->andReturn(false);

        $result = $this->service->delete(99);

        $this->assertFalse($result['status']);
        $this->assertEquals('Hapus data gagal.', $result['message']);
    }

    public function test_delete_exception_mengembalikan_status_false()
    {
        $this->repository
            ->shouldReceive('delete')
            ->once()
            ->andThrow(new \Exception('Tidak bisa menghapus data'));

        $result = $this->service->delete(1);

        $this->assertFalse($result['status']);
        $this->assertEquals('Tidak bisa menghapus data', $result['message']);
    }

    // ── getList ──────────────────────────────────────────────────────────────

    public function test_get_list_mendelegasikan_ke_repository_dengan_parameter_benar()
    {
        $expected = collect([
            (object) ['id' => 1, 'nama' => 'Dr. A', 'text' => 'Dr. A'],
        ]);

        $this->repository
            ->shouldReceive('getList')
            ->once()
            ->with('Dr.', 30)
            ->andReturn($expected);

        $result = $this->service->getList('Dr.', 30);

        $this->assertSame($expected, $result);
    }

    public function test_get_list_mengembalikan_koleksi_kosong_jika_tidak_ada_data()
    {
        $this->repository
            ->shouldReceive('getList')
            ->once()
            ->andReturn(collect([]));

        $result = $this->service->getList('xyz', 10);

        $this->assertCount(0, $result);
    }

    // ── query ────────────────────────────────────────────────────────────────

    public function test_query_mendelegasikan_ke_repository()
    {
        $mockQuery = Mockery::mock(\Illuminate\Database\Eloquent\Builder::class);

        $this->repository
            ->shouldReceive('query')
            ->once()
            ->andReturn($mockQuery);

        $result = $this->service->query();

        $this->assertSame($mockQuery, $result);
    }
}
