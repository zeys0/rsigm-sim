<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMenuSediaanToMasterMenusFarmasi extends Migration
{
    public function up()
    {
        DB::beginTransaction();

        try {
            // Ambil nomor terakhir
            $nextNumber = DB::table('users_menu')->max('menu_number') + 1;

            // Cari parent "Master Data Farmasi"
            $parent = DB::table('users_menu')
                ->where('menu_name', 'Master Data Farmasi')
                ->first();

            if ($parent) {
                // INSERT SUB-MENU SEDIAAN
                $subMenuId = DB::table('users_menu')->insertGetId([
                    'menu_number'      => $nextNumber,
                    'menu_name'        => 'Sediaan',
                    'menu_description' => 'Menu untuk data sediaan',
                    'menu_icon'        => 'sub-item',
                    'menu_link'        => '/admin/sediaan',
                    'menu_sort'        => 7,
                    'menu_is_main'     => $parent->menu_number,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                // Berikan akses ke Admin
                DB::table('users_groups_get_menu')->insert([
                    'users_groups_id' => 1,
                    'users_menu_id'   => $subMenuId,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function down()
    {
        $menu = DB::table('users_menu')
            ->where('menu_name', 'Sediaan')
            ->first();

        if ($menu) {
            DB::table('users_groups_get_menu')
                ->where('users_menu_id', $menu->id)
                ->delete();

            DB::table('users_menu')
                ->where('id', $menu->id)
                ->delete();
        }
    }
}

