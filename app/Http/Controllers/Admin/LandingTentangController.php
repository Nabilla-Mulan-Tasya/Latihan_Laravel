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
     * Simpan data Tentang baru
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

        // upload image ke storage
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

                // hapus file lama
                if ($tentang->value && Storage::disk('public')->exists($tentang->value)) {
                    Storage::disk('public')->delete($tentang->value);
                }

                $tentang->value = $request->file('value')->store('landing', 'public');
            }
        } else {
            $tentang->value = $request->value;
        }

        $tentang->status = $request->status ?? 1;
        $tentang->save();

        return redirect()->back()->with('success', 'Data Tentang berhasil diperbarui');
    }
}
