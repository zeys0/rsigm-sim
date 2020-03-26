<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersAddFieldKelompokMahasiswaId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'users', 
            function (Blueprint $table) {
                $table->bigInteger('kelompok_mahasiswa_id')->nullable()->after('users_groups_id');
                $table->index('kelompok_mahasiswa_id');
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(
            'users',
            function (Blueprint $table) {
                $table->dropColumn('kelompok_mahasiswa_id');
            }
        );
    }
}
