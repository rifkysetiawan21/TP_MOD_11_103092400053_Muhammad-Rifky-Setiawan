<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class BiodataController extends Controller
{
    // Menampilkan halaman form
    public function index()
    {
        return view('biodata.form');
    }

    // Menyimpan data ke Database dan Session
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim'
        ]);

        $mahasiswa = Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim
        ]);

        session([
            'nama' => $mahasiswa->nama,
            'nim' => $mahasiswa->nim
        ]);

        return redirect()->route('biodata.hasil');
    }

    // Menampilkan data dari Session
    public function hasil()
    {
        if (!session()->has('nama') || !session()->has('nim')) {
            return redirect()->route('biodata.form');
        }

        return view('biodata.hasil');
    }
}
