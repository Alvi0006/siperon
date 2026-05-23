<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('instansi');
            $table->string('kategori');
            $table->integer('jumlah');
            $table->date('tanggal');
            $table->time('jam')->nullable();
            $table->string('cluster')->nullable();
            $table->string('hari')->nullable();
            $table->string('layanan');
            $table->string('layanan_awal')->nullable();
            $table->string('sesi');
            $table->string('tontonan')->nullable();
            $table->string('surat')->nullable();
            $table->text('catatan')->nullable();
            $table->text('alasan')->nullable();
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
