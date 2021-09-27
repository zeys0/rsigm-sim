<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFileTypeSizeColumnRadiologiImage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'radiologi_image',
            function (Blueprint $table) {
                $table->string('file_type', 45)->after('image')->nullable();
                $table->integer('file_size')->after('file_type')->default(0);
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
            'radiologi_image',
            function (Blueprint $table) {
                $table->dropColumn('file_type');
                $table->dropColumn('file_size');
            }
        );
    }
}
