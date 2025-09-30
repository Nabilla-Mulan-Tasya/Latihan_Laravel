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
        dosen::create($request->only('nama', 'nid','MataKuliah'));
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
        'MataKuliah'  => 'required'
    ]);

    $dsn = dosen::findOrFail($id);
    $dsn->update($request->only('nama', 'nid','MataKuliah'));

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
