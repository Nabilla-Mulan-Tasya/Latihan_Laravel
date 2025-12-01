<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingSetting;
use Illuminate\Http\Request;

class LandingSettingController extends Controller
{
    public function index()
    {
        $settings = LandingSetting::all();
        return view('admin.landing.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->input('settings') as $key => $value) {
            LandingSetting::where('key', $key)->update(['value' => $value]);
        }

        return redirect()->back()->with('success', 'Landing settings updated successfully.');
    }

    public function store(Request $request)
{
    $request->validate([
        'key'    => 'required|string',
        'type'   => 'required|string',
        'value'  => 'nullable',
        'status' => 'required|boolean'
    ]);

    $value = $request->value;

    // Jika type = image, handle upload
    if ($request->type === 'image' && $request->hasFile('value')) {
        $value = $request->file('value')->store('landing', 'public');
    }

    LandingSetting::create([
        'key'   => $request->key,
        'value' => $value,
        'type'  => $request->type,
        'status'=> $request->status,
    ]);

    return redirect()->route('admin.landing.settings.index')
        ->with('success', 'Setting created successfully');
}
}
