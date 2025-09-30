<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = mataKuliah::all();
        return view('mataKuliah.index', compact('data'));
    }

    public function store(Request $request)
    {
        mataKuliah::create($request->only('matkul', 'deskripsi'));
        return redirect()->back();
    }

// Edit
public function edit($id)
{
    $mk = mataKuliah::findOrFail($id);
    return view('mataKuliah.edit', compact('mk'));
}

// Update
public function update(Request $request, $id)
{
    $request->validate([
        'matkul' => 'required',
        'deskripsi'  => 'required'
    ]);

    $mk = mataKuliah::findOrFail($id);
    $mk->update($request->only('matkul', 'deskripsi'));

    return redirect()->route('mataKuliah.index')
                     ->with('success', 'Data berhasil diupdate!');
}

// Delete
public function destroy($id)
{
    $mk = mataKuliah::findOrFail($id);
    $mk->delete();

    return redirect()->route('mataKuliah.index')
                     ->with('success', 'Data berhasil dihapus!');
}

}
