<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BookingImport;
use App\Models\Booking;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    public function index()
    {
        return view('import');
    }
    
    public function indexData()
    {
        $data = \App\Models\Booking::orderBy('tanggal', 'desc')->get();
        return view('index', compact('data'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv|max:4096'
        ]);

        if ($request->input('preview') === '1') {
            $preview = $this->previewRows($request->file('file')->getRealPath());

            return back()
                ->with('preview_rows', $preview)
                ->with('info', 'Preview data berhasil dibuat. Periksa format, lalu klik Import Sekarang.');
        }

        $before = Booking::count();
        Excel::import(new BookingImport, $request->file('file'));
        $imported = max(Booking::count() - $before, 0);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'nama_admin' => Auth::user()?->name,
            'role' => Auth::user()?->role,
            'jenis_aktivitas' => 'import',
            'keterangan' => "Import Excel sebanyak {$imported} baris.",
        ]);

        return redirect()->route('booking.data')->with('success', "Data berhasil diimport: {$imported} baris.");
    }

    private function previewRows(string $path): array
    {
        $spreadsheet = IOFactory::load($path);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        $headers = array_map(fn ($value) => strtolower(trim((string) $value)), array_shift($rows) ?: []);

        return collect($rows)
            ->take(8)
            ->map(function ($row) use ($headers) {
                $values = array_values($row);
                $assoc = [];

                foreach (array_values($headers) as $index => $header) {
                    if ($header !== '') {
                        $assoc[$header] = $values[$index] ?? null;
                    }
                }

                return $assoc;
            })
            ->values()
            ->all();
    }

    public function data()
    {
        $data = Booking::orderBy('tanggal', 'desc')
                    ->orderBy('sesi', 'asc')
                    ->get();

        return view('data', compact('data'));
    }
}
