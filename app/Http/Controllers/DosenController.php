<?php

namespace App\Http\Controllers;

use App\Models\dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $data = dosen::all();
        return view('dosen.index', compact('data'));
    }

    public function store(Request $request)
    {
    $request->validate([
       'nama' => 'required|string|max:100',
        'nid' => 'required|string|max:50',
        'MataKuliah' => 'required|string|max:100',
        'alamat' => 'required|string|max:255',
    ]);

    dosen::create($request->only('nama', 'nid','MataKuliah','alamat'));
    return redirect()->back();
    }

// Edit
public function edit($id)
{
    $dsn = dosen::findOrFail($id);
    return view('dosen.edit', compact('dsn'));
}

// Update
public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'nid'  => 'required',
        'MataKuliah'  => 'required',
        'alamat' => 'required'
    ]);

    $dsn = dosen::findOrFail($id);
    $dsn->update($request->only('nama', 'nid','MataKuliah', 'alamat'));

    return redirect()->route('dosen.index')
                     ->with('success', 'Data berhasil diupdate!');
}

// Delete
public function destroy($id)
{
    $dsn = dosen::findOrFail($id);
    $dsn->delete();

    return redirect()->route('dosen.index')
                     ->with('success', 'Data berhasil dihapus!');
}

}
