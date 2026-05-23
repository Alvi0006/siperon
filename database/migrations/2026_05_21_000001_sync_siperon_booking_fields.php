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
            if (! Schema::hasColumn('bookings', 'nomor_pendaftaran')) {
                $table->string('nomor_pendaftaran')->nullable()->unique()->after('user_id');
            }
            if (! Schema::hasColumn('bookings', 'whatsapp')) {
                $table->string('whatsapp', 20)->nullable()->after('layanan');
            }
            if (! Schema::hasColumn('bookings', 'catatan_admin')) {
                $table->text('catatan_admin')->nullable()->after('catatan');
            }
            if (! Schema::hasColumn('bookings', 'jumlah_dijadwalkan')) {
                $table->unsignedInteger('jumlah_dijadwalkan')->nullable()->after('jumlah');
            }
            if (! Schema::hasColumn('bookings', 'jumlah_dialihkan')) {
                $table->unsignedInteger('jumlah_dialihkan')->default(0)->after('jumlah_dijadwalkan');
            }
        });

        $year = now()->year;
        DB::table('bookings')->orderBy('id')->get()->each(function ($booking, int $index) use ($year) {
            DB::table('bookings')
                ->where('id', $booking->id)
                ->update([
                    'nomor_pendaftaran' => $booking->nomor_pendaftaran ?: sprintf('KR-%s-%03d', $year, $index + 1),
                    'jumlah_dijadwalkan' => $booking->jumlah_dijadwalkan ?: min((int) $booking->jumlah, 60),
                    'jumlah_dialihkan' => max(((int) $booking->jumlah) - 60, 0),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            foreach (['jumlah_dialihkan', 'jumlah_dijadwalkan', 'catatan_admin', 'whatsapp', 'nomor_pendaftaran'] as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
