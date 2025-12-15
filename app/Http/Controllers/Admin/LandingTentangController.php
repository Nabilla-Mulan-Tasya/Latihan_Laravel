<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingTentang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingTentangController extends Controller
{
    /**
     * Menampilkan tabel kelola Tentang
     */
    public function index()
    {
        $tentangs = LandingTentang::orderBy('key')->get();
        return view('admin.landing.tentang.index', compact('tentangs'));
    }

    /**
     * TAMBAHAN: Simpan data Tentang baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|unique:landing_tentangs,key',
            'status' => 'required|boolean',
            'value' => 'nullable',
        ]);

        $value = $request->value;
        $type  = 'text';

        // TAMBAHAN: upload image ke storage (sesuai modul)
        if ($request->hasFile('value')) {
            $value = $request->file('value')->store('landing', 'public');
            $type  = 'image';
        }

        LandingTentang::create([
            'key' => $request->key,
            'value' => $value,
            'type' => $type,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Data Tentang berhasil ditambahkan');
    }

    /**
     * Update data Tentang 
     */
    public function update(Request $request, $id)
    {
        $tentang = LandingTentang::findOrFail($id);

        if ($tentang->type === 'image') {
            if ($request->hasFile('value')) {

                // TAMBAHAN: hapus file lama
                if ($tentang->value && Storage::disk('public')->exists($tentang->value)) {
                    Storage::disk('public')->delete($tentang->value);
                }

                $path = $request->file('value')->store('landing', 'public');
                $tentang->value = $path;
            }
        } else {
            $tentang->value = $request->value;
        }

        // TAMBAHAN STATUS
        $tentang->status = $request->status ?? 1;

        $tentang->save();

        return redirect()->back()->with('success', 'Data Tentang berhasil diperbarui');
    }
}
