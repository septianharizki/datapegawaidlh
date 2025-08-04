<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PtkController extends Controller
{
    /**
     * Menampilkan daftar semua PTK dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        $query = Pegawai::where('status', 'PTK')->with('unitKerja');

        // Fitur Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        $pegawais = $query->latest()->paginate(10);
        return view('ptk.index', compact('pegawais'));
    }

    /**
     * Menampilkan form untuk menambah data PTK baru.
     */
    public function create()
    {
        $unitKerjas = UnitKerja::all();
        return view('ptk.create', compact('unitKerjas'));
    }

    /**
     * Menyimpan data PTK baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:pegawais,nik',
        ]);

        $data = $request->all();
        $data['status'] = 'ptk'; // Set status secara otomatis

        Pegawai::create($data);

        return redirect()->route('ptk.index')->with('success', 'Data PTK berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengubah data PTK.
     */
    public function edit($id)
    {
        $pegawai = Pegawai::where('status', 'PTK')->findOrFail($id);
        $unitKerjas = UnitKerja::all();
        return view('ptk.edit', compact('pegawai', 'unitKerjas'));
    }

    /**
     * Memperbarui data PTK di database.
     */
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => ['required', 'string', 'max:20', Rule::unique('pegawais')->ignore($pegawai->id)],
        ]);
        
        $pegawai->update($request->all());

        return redirect()->route('ptk.index')->with('success', 'Data PTK berhasil diperbarui.');
    }

    /**
     * Menghapus data PTK dari database.
     */
    public function destroy($id)
    {
        Pegawai::findOrFail($id)->delete();
        return redirect()->route('ptk.index')->with('success', 'Data PTK berhasil dihapus.');
    }
}
