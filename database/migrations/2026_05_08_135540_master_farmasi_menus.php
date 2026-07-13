<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MasterFarmasiMenus extends Migration
{
    // menu lama yang dipindah ke group farmasi
    private function existingMenuUpdates()
    {
        return [
            [
                'old_name'   => 'Kategori Obat',
                'new_name'   => 'Kategori Obat',
                'old_link'   => '/admin/obat-kategori',
                'new_link'   => '/admin/obat-kategori',
                'old_sort'   => 13,
                'new_sort'   => 1,
                'old_parent' => 2,
            ],
            [
                'old_name'   => 'Satuan Obat',
                'new_name'   => 'Satuan Obat',
                'old_link'   => '/admin/obat-satuan',
                'new_link'   => '/admin/obat-satuan',
                'old_sort'   => 12,
                'new_sort'   => 2,
                'old_parent' => 2,
            ],
            [
                'old_name'   => 'Suplier Obat',
                'new_name'   => 'Suplier Obat',
                'old_link'   => '/admin/masterObatSupplier',
                'new_link'   => '/admin/masterObatSupplier',
                'old_sort'   => 14,
                'new_sort'   => 3,
                'old_parent' => 2,
            ],
            [
                'old_name'   => 'Obat',
                'new_name'   => 'Data Obat',
                'old_link'   => '/admin/masterObat',
                'new_link'   => '/admin/masterObat',
                'old_sort'   => 15,
                'new_sort'   => 8,
                'old_parent' => 2,
            ],
        ];
    }

    // menu baru yang ditambahkan di group farmasi
    private function newSubMenus()
    {
        return [
            ['name' => 'Golongan Obat',    'link' => '/admin/golongan',  'sort' => 4],
            ['name' => 'Rute Pemberian',   'link' => '/admin/rute',      'sort' => 5],
            ['name' => 'Pembelian Barang', 'link' => '/admin/pembelian', 'sort' => 9],
            ['name' => 'Stock Opname',     'link' => '/admin/stock',     'sort' => 10],
        ];
    }

    public function up()
    {
        DB::beginTransaction();

        try {
            $nextNumber = (int) DB::table('users_menu')->max('menu_number') + 1;

            // buat parent menu farmasi dulu
            $parentMenuNumber = $nextNumber;

            $parentId = DB::table('users_menu')->insertGetId([
                'menu_number'      => $parentMenuNumber,
                'menu_name'        => 'Master Data Farmasi',
                'menu_description' => 'Menu untuk master data farmasi',
                'menu_icon'        => 'fas fa-capsules',
                'menu_link'        => '#menu-farmasi',
                'menu_sort'        => 9,
                'menu_is_main'     => 0,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // kasih akses ke admin
            DB::table('users_groups_get_menu')->insert([
                'users_groups_id' => 1,
                'users_menu_id'   => $parentId,
            ]);

            $nextNumber++;

            // pindahkan menu lama ke bawah parent farmasi
            foreach ($this->existingMenuUpdates() as $upd) {
                DB::table('users_menu')
                    ->where('menu_name', $upd['old_name'])
                    ->where('menu_link', $upd['old_link'])
                    ->update([
                        'menu_name'    => $upd['new_name'],
                        'menu_link'    => $upd['new_link'],
                        'menu_is_main' => $parentMenuNumber,
                        'menu_sort'    => $upd['new_sort'],
                        'updated_at'   => now(),
                    ]);
            }

            // tambah sub menu baru
            foreach ($this->newSubMenus() as $sub) {
                $subMenuId = DB::table('users_menu')->insertGetId([
                    'menu_number'      => $nextNumber,
                    'menu_name'        => $sub['name'],
                    'menu_description' => 'Menu untuk ' . strtolower($sub['name']),
                    'menu_icon'        => 'sub-item',
                    'menu_link'        => $sub['link'],
                    'menu_sort'        => $sub['sort'],
                    'menu_is_main'     => $parentMenuNumber,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                DB::table('users_groups_get_menu')->insert([
                    'users_groups_id' => 1,
                    'users_menu_id'   => $subMenuId,
                ]);

                $nextNumber++;
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function down()
    {
        DB::beginTransaction();

        try {
            $parent = DB::table('users_menu')
                ->where('menu_name', 'Master Data Farmasi')
                ->first();

            if (! $parent) {
                throw new \RuntimeException('Parent menu "Master Data Farmasi" tidak ditemukan, mungkin belum di-migrate.');
            }

            // kembalikan menu lama ke posisi semula
            foreach ($this->existingMenuUpdates() as $upd) {
                $affected = DB::table('users_menu')
                    ->where('menu_name', $upd['new_name'])
                    ->where('menu_link', $upd['new_link'])
                    ->update([
                        'menu_name'    => $upd['old_name'],
                        'menu_link'    => $upd['old_link'],
                        'menu_sort'    => $upd['old_sort'],
                        'menu_is_main' => $upd['old_parent'],
                        'updated_at'   => now(),
                    ]);

                if ($affected === 0) {
                    \Illuminate\Support\Facades\Log::warning("rollback: menu '{$upd['new_name']}' tidak ditemukan, dilewati.");
                }
            }

            // hapus sub menu baru beserta aksesnya
            $newMenuLinks = array_column($this->newSubMenus(), 'link');

            $newMenuIds = DB::table('users_menu')
                ->whereIn('menu_link', $newMenuLinks)
                ->pluck('id');

            if ($newMenuIds->isNotEmpty()) {
                DB::table('users_groups_get_menu')
                    ->whereIn('users_menu_id', $newMenuIds)
                    ->delete();

                DB::table('users_menu')
                    ->whereIn('id', $newMenuIds)
                    ->delete();
            }

            // hapus parent beserta aksesnya
            DB::table('users_groups_get_menu')
                ->where('users_menu_id', $parent->id)
                ->delete();

            DB::table('users_menu')
                ->where('id', $parent->id)
                ->delete();

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
