<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('bookings')->whereIn('layanan', ['Teater', 'Gedung Teater', 'Audio Visual', 'Audio Virtual'])->update(['layanan' => 'Layanan Teater']);
        DB::table('bookings')->whereIn('layanan_awal', ['Teater', 'Gedung Teater', 'Audio Visual', 'Audio Virtual'])->update(['layanan_awal' => 'Layanan Teater']);
    }

    public function down(): void
    {
        //
    }
};
