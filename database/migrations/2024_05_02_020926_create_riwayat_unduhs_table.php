<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('riwayat_unduhs', function (Blueprint $table) {
            $table->id();
            $table->string('resource_id');
            $table->string('resource_url'); 
            $table->string('package_id')->nullable(); 
            $table->string('package_name')->nullable(); 
            $table->string('package_title')->nullable(); 
            $table->string('group_id')->nullable(); 
            $table->string('group_name')->nullable(); 
            $table->string('group_title')->nullable();
            $table->string('organization_id')->nullable(); 
            $table->string('organization_name')->nullable(); 
            $table->string('organization_title')->nullable(); 
            $table->string('nama');
            $table->string('asal_provinsi'); 
            $table->string('asal_kota'); 
            $table->string('jenis_kelamin');
            $table->string('pekerjaan');
            $table->string('email');
            $table->text('keperluan');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('riwayat_unduhs');
    }
};
