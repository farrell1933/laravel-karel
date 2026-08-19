<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $siswas = Siswa::all();
        return view('welcome', compact('siswas'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('create');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
        ]);

        return redirect('/');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('edit', compact('siswa'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
        ]);

        return redirect('/');
    }

    // Hapus data
    public function destroy($id)
    {
        Siswa::destroy($id);
        return redirect('/');
    }
}