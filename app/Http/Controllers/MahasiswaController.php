<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function simpanSession(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        session([
            'nama' => $request->nama,
            'nim'  => $request->nim,
        ]);

        return redirect()->route('hasil');
    }

    public function tampilHasil()
    {
        $nama = session('nama', 'Belum ada data nama');
        $nim  = session('nim', 'Belum ada data NIM');

        return view('hasil', compact('nama', 'nim'));
    }
}