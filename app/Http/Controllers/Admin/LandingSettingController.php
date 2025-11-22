<?php

namespace App\Http\Controllers;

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
}
