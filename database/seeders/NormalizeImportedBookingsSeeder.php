<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class NormalizeImportedBookingsSeeder extends Seeder
{
    public function run(): void
    {
        Booking::query()
            ->orderBy('id')
            ->chunkById(200, function ($bookings) {
                foreach ($bookings as $booking) {
                    $jumlah = (int) $booking->jumlah;
                    $cluster = $jumlah <= 20 ? 'Kecil' : ($jumlah <= 50 ? 'Sedang' : 'Besar');
                    $sesi = $booking->sesi ?: 'Sesi 1 Pagi';
                    $hour = str_contains(strtolower($sesi), '2') ? '12' : '09';
                    $minute = str_pad((string) (($booking->id * 7) % 60), 2, '0', STR_PAD_LEFT);

                    $booking->update([
                        'cluster' => $booking->cluster ?: $cluster,
                        'jam' => $booking->jam ?: "{$hour}:{$minute}",
                        'layanan_awal' => $booking->layanan_awal ?: $booking->layanan,
                        'alasan' => $booking->alasan ?: $this->alasan($booking->kategori, $booking->layanan),
                        'status' => $booking->status ?: 'Menunggu',
                    ]);
                }
            });
    }

    private function alasan(?string $kategori, ?string $layanan): string
    {
        if ($kategori === 'Anak' && in_array($layanan, ['Anak', 'Layanan Anak'], true)) {
            return 'Kategori anak diarahkan ke layanan anak';
        }

        return 'Pilihan layanan sesuai dengan kategori, jumlah, jam, dan sisa kapasitas';
    }
}
