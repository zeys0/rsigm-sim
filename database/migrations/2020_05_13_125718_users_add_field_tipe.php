<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersAddFieldTipe extends Migration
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
                $table->string('tipe', 45)->nullable()->after('email');
                $table->dropColumn('salt');
                $table->dropColumn('activation_code');
                $table->dropColumn('forgotten_password_code');
                $table->dropColumn('forgotten_password_time');
                $table->dropColumn('remember_code');
                $table->dropColumn('created_on');
                $table->dropColumn('last_login');
                $table->dropColumn('anggota_id');
                $table->dropColumn('cabang_id');
                $table->dropColumn('full_name');
                $table->dropColumn('ip_address');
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
                $table->dropColumn('tipe');
                $table->string('salt', 45)->nullable();
                $table->string('activation_code', 45)->nullable();
                $table->string('forgotten_password_code', 45)->nullable();
                $table->string('forgotten_password_time', 45)->nullable();
                $table->string('remember_code', 45)->nullable();
                $table->string('created_on', 45)->nullable();
                $table->string('last_login', 45)->nullable();
                $table->string('anggota_id', 45)->nullable();
                $table->string('cabang_id', 45)->nullable();
                $table->string('full_name', 45)->nullable();
                $table->string('ip_address', 45)->nullable();
            }
        );
    }
}
