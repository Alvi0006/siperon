<?php

namespace App\Imports;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use PhpOffice\PhpSpreadsheet\Shared\Date;


class BookingImport implements ToModel, WithHeadingRow, WithChunkReading
{
    private static int $sequence = 0;
    private function generateNomorPendaftaran(): string
    {
        $tahun = now()->year;

        $lastBooking = Booking::where('nomor_pendaftaran', 'like', 'KR-' . $tahun . '-%')
            ->orderByRaw("
                CAST(
                    REPLACE(nomor_pendaftaran, 'KR-" . $tahun . "-', '')
                AS INTEGER) DESC
            ")
            ->first();

        if (!$lastBooking) {
            $nextNumber = 1000;
        } else {

            preg_match('/(\d+)$/', $lastBooking->nomor_pendaftaran, $matches);

            $lastNumber = isset($matches[1]) ? (int) $matches[1] : 999;

            $nextNumber = $lastNumber + self::$sequence;
        }

        return 'KR-' . $tahun . '-' . $nextNumber;
    }

    public function model(array $row)
    {
        self::$sequence++;
        $jumlah = (int) ($row['jumlah'] ?? 0);
        $tanggalValue = $row['tanggal'] ?? now()->toDateString();

        if (is_numeric($tanggalValue)) {

            $tanggal = Date::excelToDateTimeObject($tanggalValue)
                ->format('Y-m-d');

        } else {

            $tanggalValue = str_replace('-', '/', trim($tanggalValue));

            try {

                $tanggal = Carbon::createFromFormat(
                    'd/m/Y',
                    $tanggalValue
                )->format('Y-m-d');

            } catch (\Exception $e) {

                $tanggal = Carbon::parse($tanggalValue)
                    ->format('Y-m-d');
            }
        }

        if ($jumlah <= 30) {
            $cluster = 'Kecil';
        } elseif ($jumlah <= 60) {
            $cluster = 'Sedang';
        } else {
            $cluster = 'Besar';
        }

        $jam = substr((string) ($row['jam'] ?? '09:00'), 0, 5);
        $sesi = $row['sesi'] ?? (($jam >= '09:00' && $jam <= '11:49') ? 'Sesi 1 / Pagi' : 'Sesi 2 / Siang');
        $layanan = match ($row['layanan'] ?? 'Layanan Umum') {
            'Teater', 'Gedung Teater', 'Audio Visual', 'Audio Virtual', 'Layanan Teater' => 'Layanan Teater',
            'Anak', 'Layanan Anak' => 'Layanan Anak',
            default => 'Layanan Umum',
        };

        return new Booking([
            'created_by' => in_array(Auth::user()?->role, ['admin', 'super_admin', 'admin_umum', 'admin_anak', 'admin_teater'], true) ? Auth::id() : null,
            'role_input' => Auth::user()?->role,
            'nama_admin_input' => in_array(Auth::user()?->role, ['admin', 'super_admin', 'admin_umum', 'admin_anak', 'admin_teater'], true) ? Auth::user()?->name : null,
            'nomor_pendaftaran' => $row['nomor_pendaftaran'] ?? $this->generateNomorPendaftaran(),
            'tanggal' => $tanggal,
            'hari' => $row['hari'] ?? Carbon::parse($tanggal)->locale('id')->translatedFormat('l'),
            'jam' => $jam,
            'instansi' => $row['instansi'] ?? 'Instansi belum diisi',
            'kategori' => $row['kategori'] ?? 'Umum',
            'jumlah' => $jumlah,
            'jumlah_dijadwalkan' => min($jumlah, 60),
            'jumlah_dialihkan' => max($jumlah - 60, 0),
            'cluster' => $cluster,
            'layanan' => $layanan,
            'layanan_awal' => $layanan,
            'whatsapp' => preg_replace('/\D/', '', (string) ($row['whatsapp'] ?? $row['nomor_whatsapp'] ?? '')),
            'sesi' => $sesi,
            'catatan' => $row['catatan'] ?? '-',
            'catatan_admin' => $row['catatan_admin'] ?? null,
            'alasan' => $row['rekomendasi'] ?? 'Data import dinormalisasi otomatis.',
            'status' => $row['status'] ?? 'Menunggu',
        ]);
    }

    public function chunkSize(): int
    {
        return 2000;
    }
}
