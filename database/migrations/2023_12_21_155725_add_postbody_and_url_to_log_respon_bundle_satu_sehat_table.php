<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPostbodyAndUrlToLogResponBundleSatuSehatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_respon_bundle_satu_sehat', function (Blueprint $table) {
            $table->json('postbody')->after('pasien_id')->nullable();
            $table->string('url')->after('status_post')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_respon_bundle_satu_sehat', function (Blueprint $table) {
            $table->dropColumn('postbody');
            $table->dropColumn('url');
        });
    }
}
