<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MasterFarmasiMenus extends Migration
{
    public function up()
    {
        DB::beginTransaction();

        try {
            // Ambil nomor terakhir untuk menu utama
            $nextNumber = DB::table('users_menu')->max('menu_number') + 1;

            // INSERT PARENT MENU
            $parentMenuNumber = $nextNumber;
            $parentId = DB::table('users_menu')->insertGetId([
                'menu_number'      => $parentMenuNumber,
                'menu_name'        => "Master Data Farmasi",
                'menu_description' => "Menu untuk master data farmasi",
                'menu_icon'        => "fas fa-capsules",
                'menu_link'        => "#menu-farmasi",
                'menu_sort'        => 9,
                'menu_is_main'     => 0,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Berikan akses parent ke Admin
            DB::table('users_groups_get_menu')->insert([
                'users_groups_id' => 1,
                'users_menu_id'   => $parentId,
            ]);

            $nextNumber++;

            // UPDATE MENU EKSISTING
            $existingUpdates = [
                ['old' => 'Kategori Obat', 'new' => 'Kategori Obat', 'sort' => 1],
                ['old' => 'Satuan Obat',   'new' => 'Satuan Obat',   'sort' => 2],
                ['old' => 'Suplier Obat',  'new' => 'Suplier Obat', 'sort' => 5],
                ['old' => 'Obat',          'new' => 'Data Obat',     'sort' => 6],
            ];

            foreach ($existingUpdates as $upd) {
                DB::table('users_menu')
                    ->where('menu_name', $upd['old'])
                    ->update([
                        'menu_name'    => $upd['new'],
                        'menu_is_main' => $parentMenuNumber,
                        'menu_sort'    => $upd['sort'],
                        'updated_at'   => now(),
                    ]);
            }

            // INSERT SUB-MENU BARU
            $newSubMenus = [
                ['name' => 'Golongan Obat',     'link' => '/admin/golongan',   'sort' => 3],
                ['name' => 'Rute Pemberian',    'link' => '/admin/rute',       'sort' => 4],
                ['name' => 'Stock Opname',      'link' => '/admin/stock',      'sort' => 7],
                ['name' => 'Pemusnahan Barang', 'link' => '/admin/pemusnahan', 'sort' => 8],
                ['name' => 'Pembelian Barang',  'link' => '/admin/pembelian',  'sort' => 9],
            ];

            foreach ($newSubMenus as $sub) {
                $subMenuId = DB::table('users_menu')->insertGetId([
                    'menu_number'      => $nextNumber,
                    'menu_name'        => $sub['name'],
                    'menu_description' => "Menu untuk " . strtolower($sub['name']),
                    'menu_icon'        => "sub-item",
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
        $parent = DB::table('users_menu')
            ->where('menu_name', 'Master Data Farmasi')
            ->first();

        if ($parent) {
            $menuIds = DB::table('users_menu')
                ->where('id', $parent->id)
                ->orWhere('menu_is_main', $parent->menu_number)
                ->pluck('id');

            DB::table('users_groups_get_menu')
                ->whereIn('users_menu_id', $menuIds)
                ->delete();

            DB::table('users_menu')
                ->whereIn('id', $menuIds)
                ->delete();
        }
    }
}
