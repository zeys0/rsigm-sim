<?php

use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMenuHapusKunjungan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $maxNumber = DB::table('users_menu')->max('menu_number') + 1;

        DB::statement(
            "INSERT INTO users_menu 
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber, 'Hapus Kunjungan', 'Menu untuk melakukan penghapusan transaksi kunjungan.', 'fas fa-file-alt', '/kunjungan', 78, 0, now(), now());"    
        );    
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Hapus Kunjungan';"
        );
    }
}
