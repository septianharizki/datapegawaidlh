<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $unitKerjas = UnitKerja::latest()->paginate(10);
        return view('unit-kerja.index', compact('unitKerjas'));
    }

    public function create()
    {
        return view('unit-kerja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit_kerja' => 'required|string|max:255|unique:unit_kerjas',
        ]);

        UnitKerja::create($request->all());
        return redirect()->route('unit-kerja.index')->with('success', 'Unit Kerja berhasil ditambahkan.');
    }

    public function edit(UnitKerja $unitKerja)
    {
        return view('unit-kerja.edit', compact('unitKerja'));
    }

    public function update(Request $request, UnitKerja $unitKerja)
    {
        $request->validate([
            'nama_unit_kerja' => ['required', 'string', 'max:255', Rule::unique('unit_kerjas')->ignore($unitKerja->id)],
        ]);

        $unitKerja->update($request->all());
        return redirect()->route('unit-kerja.index')->with('success', 'Unit Kerja berhasil diperbarui.');
    }

    public function destroy(UnitKerja $unitKerja)
    {
        $unitKerja->delete();
        return redirect()->route('unit-kerja.index')->with('success', 'Unit Kerja berhasil dihapus.');
    }
}