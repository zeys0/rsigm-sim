    <?php

    use Illuminate\Support\Facades\Schema;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Database\Migrations\Migration;

    class CreateLogPembelianDetailTable extends Migration
    {
        /**
         * Run the migrations.
         *
         * @return void
         */
        public function up()
        {
            Schema::create('log_pembelian_detail', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('pembelian_id');
            $table->unsignedBigInteger('master_obat_id');
            $table->string('nomor_batch', 100);
            $table->date('expired_date');
            $table->integer('jumlah');
            $table->decimal('harga_beli', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('pembelian_id')->references('id')->on('log_pembelian');
            $table->foreign('master_obat_id')->references('id')->on('master_obat');
    });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::dropIfExists('log_pembelian_detail');
        }
    }
