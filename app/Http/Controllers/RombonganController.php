<?php

namespace App\Http\Controllers;

use App\Models\Rombongan;
use Illuminate\Http\Request;

class RombonganController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $data = Rombongan::all();
        return view('rombongan.index', compact('data'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('rombongan.create');
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        Rombongan::create([
            'nama_instansi' => $request->nama_instansi,
            'jumlah' => $request->jumlah,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
            'layanan' => $request->layanan,
        ]);

        return redirect('/rombongan')->with('success', 'Data berhasil disimpan');
    }
}