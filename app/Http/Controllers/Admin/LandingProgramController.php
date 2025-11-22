<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingProgram;
use Illuminate\Http\Request;

class LandingProgramController extends Controller
{
    public function index()
    {
        $program = LandingProgram::orderBy('position')
                                 ->get();

        return view('admin.landing.program.index', compact('program'));
    }

    public function create()
    {
        return view('admin.landing.program.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'position' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('landing/programs', 'public');
        }

        LandingProgram::create($data);

        return redirect()->route('admin.landing.program.index')->with('success', 'Program added');
    }

    public function edit($id)
    {
        $program = LandingProgram::findOrFail($id);

        return view('admin.landing.program.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $program = LandingProgram::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'position' => 'required|integer',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('landing/programs', 'public');
        }

        $program->update($data);

        return redirect()->route('admin.landing.program.index')->with('success', 'Program updated');
    }

    public function destroy($id)
    {
        LandingProgram::findOrFail($id)->delete();

        return back()->with('success', 'Program removed');
    }
}
