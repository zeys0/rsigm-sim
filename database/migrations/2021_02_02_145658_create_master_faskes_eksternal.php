<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterFaskesEksternal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up()
    {
        Schema::create('master_faskes_eksternal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama', 100);
            $table->text('alamat');
            $table->string('telepon', 50);
            $table->timestamps();
            $table->softDeletes();
        });

        $maxNumber = DB::table('users_menu')->max('menu_number') + 1;

        DB::raw(
            "INSERT INTO users_menu 
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES 
            ((SELECT (MAX(menu_number)+1) as maxid from s_menu), 'Faskes Eksternal', 'Menu untuk mengakses data Fasker Eksternal', 'sub-item', '/admin/faskesEksternal', 19, 2, now(), now());"    
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_faskes_eksternal');
        
        DB::statement(
            "DELETE FROM users_menu WHERE menu_name IN('Faskes Eksternal');"
        );

    }
}
