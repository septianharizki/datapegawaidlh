<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with('unitKerja')->latest()->paginate(10);
        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $unitKerjas = UnitKerja::all();
        return view('pegawai.create', compact('unitKerjas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'status' => 'required|in:PNS,PPPK,PTK',
            'jabatan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'nip' => 'nullable|string|unique:pegawais,nip',
            'nik' => 'nullable|string|unique:pegawais,nik',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(Pegawai $pegawai)
    {
        return view('pegawai.show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai)
    {
        $unitKerjas = UnitKerja::all();
        return view('pegawai.edit', compact('pegawai', 'unitKerjas'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'status' => 'required|in:PNS,PPPK,PTK',
            'jabatan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'nip' => ['nullable', 'string', Rule::unique('pegawais')->ignore($pegawai->id)],
            'nik' => ['nullable', 'string', Rule::unique('pegawais')->ignore($pegawai->id)],
        ]);

        $pegawai->update($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}