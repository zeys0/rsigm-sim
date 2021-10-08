<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create(
            'users', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('ip_address', 45)->nullable();
                $table->string('username', 150)->unique();
                $table->string('name')->nullable();
                $table->string('email', 150)->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('salt')->nullable();
                $table->string('activation_code')->nullable();
                $table->string('forgotten_password_code')->nullable();
                $table->string('forgotten_password_time')->nullable();
                $table->string('remember_code')->nullable();
                $table->string('created_on')->nullable();
                $table->string('last_login')->nullable();
                $table->string('active', 1)->nullable();
                $table->string('full_name', 150)->nullable();
                $table->string('anggota_id', 20)->nullable();
                $table->string('cabang_id', 20)->nullable();
                $table->bigInteger('users_groups_id')->unsigned();
                $table->rememberToken();
                $table->softDeletes();
                $table->timestamps();
            }
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
