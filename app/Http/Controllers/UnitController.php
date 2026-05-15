<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::all();
        return view('unit.index', compact('units'));
    }

    public function create()
    {
        return view('unit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_name' => 'required|string|max:100'
        ]);

        Unit::create($request->all());
        return redirect()->route('admin.unit.index');
    }

    public function edit(Unit $unit)
    {
        // $unit = Unit::findOrFail($id);
        return view('unit.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        // $unit = Unit::findOrFail($id);
        $request->validate([
            'unit_name' => 'required|string|max:100'
        ]);

        $unit->update([
            'unit_name' => $request->unit_name,
        ]);
        return redirect()->route('unit.index');
    }

    public function destroy($id)
    {
        Unit::destroy($id);
        return redirect()->route('unit.index');
    }
}
