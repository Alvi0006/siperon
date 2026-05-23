<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class PklExampleBookingSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'instansi' => 'UIN ANTASARI BANJARMASIN',
                'kategori' => 'Mahasiswa',
                'jumlah' => 45,
                'tanggal' => '2023-12-07',
                'jam' => '09:03',
                'cluster' => 'Sedang',
                'layanan' => 'Teater',
                'layanan_awal' => 'Teater',
                'sesi' => 'Sesi 1 (09:00)',
                'tontonan' => 'Film',
                'surat' => null,
                'catatan' => null,
                'alasan' => 'Pilihan layanan sesuai dengan kategori, jumlah, jam, dan sisa kapasitas',
                'status' => 'Menunggu',
            ],
            [
                'instansi' => 'DINAS PERPUSTAKAAN UT TIMUR',
                'kategori' => 'Umum',
                'jumlah' => 4,
                'tanggal' => '2023-12-07',
                'jam' => '09:17',
                'cluster' => 'Kecil',
                'layanan' => 'Teater',
                'layanan_awal' => 'Teater',
                'sesi' => 'Sesi 1 (09:00)',
                'tontonan' => 'Dokumenter',
                'surat' => null,
                'catatan' => null,
                'alasan' => 'Pilihan layanan sesuai dengan kategori, jumlah, jam, dan sisa kapasitas',
                'status' => 'Menunggu',
            ],
            [
                'instansi' => 'TK PKK PELAMBUAN',
                'kategori' => 'Anak',
                'jumlah' => 40,
                'tanggal' => '2023-12-07',
                'jam' => '09:42',
                'cluster' => 'Sedang',
                'layanan' => 'Anak',
                'layanan_awal' => 'Anak',
                'sesi' => 'Sesi 1 (09:00)',
                'tontonan' => 'Film',
                'surat' => null,
                'catatan' => null,
                'alasan' => 'Kategori anak diarahkan ke layanan anak',
                'status' => 'Menunggu',
            ],
        ];

        foreach ($rows as $row) {
            Booking::updateOrCreate(
                ['instansi' => $row['instansi'], 'tanggal' => $row['tanggal']],
                $row
            );
        }
    }
}
