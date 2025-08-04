<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKabupatensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kabupaten', function (Blueprint $table) {
            $table->string('id_provinsi', 2);
            $table->string('nama_provinsi');
            $table->string('id_kabupaten', 2);
            $table->string('nama_kabupaten');
            
            
            // Set primary key
            $table->primary(['id_provinsi', 'id_kabupaten']);

            // Set foreign key constraint
            $table->foreign('id_provinsi')->references('id_provinsi')->on('provinsi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kabupaten');
    }
}
