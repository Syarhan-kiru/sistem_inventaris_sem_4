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
        Schema::create('suplier', function (Blueprint $table) {
            $table->string('kode_suplier')->primary();
            $table->string('nama_suplier');
            $table->string('email_suplier');
            $table->string('nohp_suplier');
            $table->string('alamat_suplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suplier');
    }
};
