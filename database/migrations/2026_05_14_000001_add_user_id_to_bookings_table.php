<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        DB::table('bookings')->whereIn('layanan', ['Teater', 'Gedung Teater', 'Audio Visual', 'Audio Virtual'])->update(['layanan' => 'Layanan Teater']);
        DB::table('bookings')->where('layanan', 'Anak')->update(['layanan' => 'Layanan Anak']);
        DB::table('bookings')->where('layanan', 'Umum')->update(['layanan' => 'Layanan Umum']);
        DB::table('bookings')->whereIn('layanan_awal', ['Teater', 'Gedung Teater', 'Audio Visual', 'Audio Virtual'])->update(['layanan_awal' => 'Layanan Teater']);
        DB::table('bookings')->where('layanan_awal', 'Anak')->update(['layanan_awal' => 'Layanan Anak']);
        DB::table('bookings')->where('layanan_awal', 'Umum')->update(['layanan_awal' => 'Layanan Umum']);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
