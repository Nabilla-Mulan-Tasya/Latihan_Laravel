<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingNavLink;
use Illuminate\Http\Request;

class LandingNavController extends Controller
{
    public function index()
    {
        $items = LandingNavLink::orderBy('position')->get();
        return view('admin.landing.nav.index', compact('items'));
    }

    public function create()
    {
        return view('admin.landing.nav.create');
    }

    public function store(Request $request)
    {
        LandingNavLink::create($request->only(['label', 'url', 'position', 'status']));
        return redirect()->back()->with('success', 'Navigation link added successfully.');
    }

    public function update(Request $request, $id)
    {
        $item = LandingNavLink::findOrFail($id);
        $item->update($request->only(['label', 'url', 'position', 'status']));

        return redirect()->back()->with('success', 'Navigation link updated successfully.');
    }

    public function destroy($id)
    {
        LandingNavLink::destroy($id);
        return redirect()->back()->with('success', 'Navigation link deleted successfully.');
    }
}
