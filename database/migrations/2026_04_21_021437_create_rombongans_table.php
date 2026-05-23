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
        Schema::create('rombongans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi');
            $table->integer('jumlah');
            $table->string('kategori'); // TK, SD, SMP, dll
            $table->date('tanggal');
            $table->string('layanan'); // umum, anak, teater
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rombongans');
    }
};
