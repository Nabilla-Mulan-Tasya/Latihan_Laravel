<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // $data = Mahasiswa::all();
        // return view('mahasiswa.index', compact('data'));

        $data = Mahasiswa::with('kelas')->get();
        $kelas = Kelas::all(); 
        return view('mahasiswa.index', compact('data','kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50|unique:mahasiswa,nim',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->back()->with('success', 'Data mahasiswa berhasil ditambahkan');
    }


    // ✅ Edit
    public function edit($id)
{
    $mhs = Mahasiswa::findOrFail($id);
    $kelas = Kelas::all(); // tambahkan ini agar kelas tersedia di view

    return view('mahasiswa.edit', compact('mhs', 'kelas'));
}


    // ✅ Update
   public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'nim'  => 'required|string|max:50',
        'kelas_id' => 'required|exists:kelas,id'
    ]);

    $mhs = Mahasiswa::findOrFail($id);
    $mhs->update([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'kelas_id' => $request->kelas_id
    ]);

    return redirect()->route('mahasiswa.index')->with('success','Data berhasil diupdate!');
}


    // ✅ Delete
    public function destroy($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->delete();

        return redirect()->route('mahasiswa.index')->with('success','Data berhasil dihapus!');
    }

}
