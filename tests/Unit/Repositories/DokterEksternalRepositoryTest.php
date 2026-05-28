<?php

namespace Tests\Unit\Repositories;

use App\MasterDokterEksternal;
use App\Repositories\DokterEksternalRepository;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DokterEksternalRepositoryTest extends TestCase
{
    use DatabaseTransactions;

    /** @var DokterEksternalRepository */
    private $repository;

    public function setUp(): void
    {
        parent::setUp();
        $this->repository = new DokterEksternalRepository();
    }

    private function buatDokter(array $override = []): MasterDokterEksternal
    {
        return MasterDokterEksternal::create(array_merge([
            'nama'    => 'Dr. PHPTEST_UNIK_' . uniqid(),
            'alamat'  => 'Jl. Test No. 1',
            'telepon' => '08123456789',
        ], $override));
    }

    public function test_create_menyimpan_data_baru_ke_database()
    {
        $result = $this->repository->create([
            'nama'    => 'Dr. Ahmad Fauzi',
            'alamat'  => 'Jl. Merdeka No. 10',
            'telepon' => '08111222333',
        ]);

        $this->assertInstanceOf(MasterDokterEksternal::class, $result);
        $this->assertDatabaseHas('master_dokter_eksternal', [
            'nama'    => 'Dr. Ahmad Fauzi',
            'alamat'  => 'Jl. Merdeka No. 10',
            'telepon' => '08111222333',
        ]);
    }

    public function test_create_mengembalikan_instance_dengan_id()
    {
        $result = $this->repository->create([
            'nama'    => 'Dr. Siti',
            'alamat'  => 'Jl. Mawar No. 5',
            'telepon' => '08500000001',
        ]);

        $this->assertNotNull($result->id);
    }

    public function test_update_mengubah_data_yang_sudah_ada()
    {
        $dokter = $this->buatDokter();

        $result = $this->repository->update($dokter->id, [
            'nama'    => 'Dr. Test Updated',
            'alamat'  => 'Jl. Baru No. 99',
            'telepon' => '08999000111',
        ]);

        $this->assertTrue((bool) $result);
        $this->assertDatabaseHas('master_dokter_eksternal', [
            'id'      => $dokter->id,
            'nama'    => 'Dr. Test Updated',
            'alamat'  => 'Jl. Baru No. 99',
            'telepon' => '08999000111',
        ]);
    }

    public function test_delete_melakukan_soft_delete()
    {
        $dokter = $this->buatDokter();

        $result = $this->repository->delete($dokter->id);

        $this->assertTrue((bool) $result);
        $this->assertSoftDeleted('master_dokter_eksternal', ['id' => $dokter->id]);
    }

    public function test_delete_tidak_menghapus_data_secara_permanen()
    {
        $dokter = $this->buatDokter();

        $this->repository->delete($dokter->id);

        $this->assertDatabaseHas('master_dokter_eksternal', ['id' => $dokter->id]);
    }

    public function test_query_mengembalikan_semua_data_aktif()
    {
        $countAwal = $this->repository->query()->count();

        $this->buatDokter();
        $this->buatDokter();

        $this->assertEquals($countAwal + 2, $this->repository->query()->count());
    }

    public function test_query_tidak_mengembalikan_data_yang_dihapus()
    {
        $aktif   = $this->buatDokter();
        $dihapus = $this->buatDokter();
        $dihapus->delete();

        $ids = $this->repository->query()->pluck('id');

        $this->assertContains($aktif->id, $ids);
        $this->assertNotContains($dihapus->id, $ids);
    }

    public function test_get_list_mengembalikan_data_sesuai_pencarian()
    {
        $keyword = 'PHPTEST_SRCH_' . uniqid();
        $this->buatDokter(['nama' => 'Dr. ' . $keyword]);
        $this->buatDokter(['nama' => 'Dr. PHPTEST_LAIN_' . uniqid()]);

        $result = $this->repository->getList($keyword, 10);

        $this->assertCount(1, $result);
        $this->assertStringContainsString($keyword, $result->first()->nama);
    }

    public function test_get_list_pencarian_case_insensitive()
    {
        $keyword = 'PHPTEST_CI_' . uniqid();
        $this->buatDokter(['nama' => 'Dr. ' . $keyword]);

        $result = $this->repository->getList(strtolower($keyword), 10);

        $this->assertCount(1, $result);
    }

    public function test_get_list_membatasi_jumlah_hasil_sesuai_limit()
    {
        $keyword = 'PHPTEST_LIMIT_' . uniqid();
        $this->buatDokter(['nama' => 'Dr. ' . $keyword . '_1']);
        $this->buatDokter(['nama' => 'Dr. ' . $keyword . '_2']);
        $this->buatDokter(['nama' => 'Dr. ' . $keyword . '_3']);

        $result = $this->repository->getList($keyword, 2);

        $this->assertCount(2, $result);
    }

    public function test_get_list_hasil_mengandung_field_id_nama_text()
    {
        $keyword = 'PHPTEST_FIELD_' . uniqid();
        $this->buatDokter(['nama' => 'Dr. ' . $keyword]);

        $result = $this->repository->getList($keyword, 10);
        $item   = $result->first();

        $this->assertNotNull($item->id);
        $this->assertStringContainsString($keyword, $item->nama);
        $this->assertEquals($item->nama, $item->text);
    }
}
