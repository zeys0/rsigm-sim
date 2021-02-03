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

        $statement = DB::select("SHOW TABLE STATUS LIKE 'users_menu'");
        $nextId = $statement[0]->Auto_increment;

        DB::insert(
            "INSERT INTO users_menu 
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            (". $nextId .", 'Faskes Eksternal', 'Menu untuk mengakses data Fasker Eksternal', 'sub-item', '/admin/faskesEksternal', 19, 2, now(), now());"    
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

        $statement = DB::select("SHOW TABLE STATUS LIKE 'users_menu'");
        $nextId = $statement[0]->Auto_increment;
        
        DB::statement(
            "DELETE FROM users_menu WHERE menu_number IN(". ($nextId-1) .");"
        );

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT =". ($nextId-1) .";");
    }
}
