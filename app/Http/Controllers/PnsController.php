<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PnsController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::where('status', 'PNS')->with('unitKerja')->latest()->paginate(10);
        return view('pns.index', compact('pegawais'));
    }

    public function create()
    {
        $unitKerjas = UnitKerja::all();
        return view('pns.create', compact('unitKerjas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nip' => 'required|string|unique:pegawais,nip',
            'jabatan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
        ]);

        $data = $request->all();
        $data['status'] = 'PNS'; // Set status secara otomatis

        Pegawai::create($data);

        return redirect()->route('pns.index')->with('success', 'Data PNS berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $unitKerjas = UnitKerja::all();
        return view('pns.edit', compact('pegawai', 'unitKerjas'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nip' => ['required', 'string', Rule::unique('pegawais')->ignore($pegawai->id)],
            'jabatan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
        ]);
        
        $pegawai->update($request->all());

        return redirect()->route('pns.index')->with('success', 'Data PNS berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();
        return redirect()->route('pns.index')->with('success', 'Data PNS berhasil dihapus.');
    }
}
