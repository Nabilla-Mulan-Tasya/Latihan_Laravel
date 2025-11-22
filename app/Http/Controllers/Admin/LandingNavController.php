<?php

namespace App\Http\Controllers;

use App\Models\LandingNavLink;
use Illuminate\Http\Request;

class LandingNavController extends Controller
{
    public function index()
    {
        $navLinks = LandingNavLink::orderBy('position')->get();
        return view('admin.landing.navigation.index', compact('navLinks'));
    }

    public function store(Request $request)
    {
        LandingNavLink::create($request->only(['label', 'url', 'position', 'status']));
        return redirect()->back()->with('success', 'Navigation link added successfully.');
    }

    public function update(Request $request, $id)
    {
        $link = LandingNavLink::findOrFail($id);
        $link->update($request->only(['label', 'url', 'position', 'status']));

        return redirect()->back()->with('success', 'Navigation link updated successfully.');
    }

    public function destroy($id)
    {
        LandingNavLink::destroy($id);
        return redirect()->back()->with('success', 'Navigation link deleted successfully.');
    }
}
