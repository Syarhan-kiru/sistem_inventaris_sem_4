<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->char('kode_bm',30)->primary();
            $table->date('tgl_bm');
            $table ->char('bm_kode_supplier',30);
        });
        Schema::create('dt_barang_masuk',function(Blueprint $table){
        $table->id();
        $table->char('dt_kode_bm');
        $table->char('kode_barang',30);
        $table->string('nama_barang',30);
        $table->integer('quantity');
        });
        Schema::create('temp_barang_masuk',function (Blueprint $table){
        $table->id();
        $table->char('tmp_kode_user',30);
        $table->char('kode_barang',30);
        $table->string('nama_barang',30);
        $table->integer('quantity');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
        Schema::dropIfExists('dt_barang_masuk');
        Schema::dropIfExists('temp_barang_masuk');
    }
};
