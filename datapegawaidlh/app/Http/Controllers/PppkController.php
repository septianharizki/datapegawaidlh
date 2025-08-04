<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PppkController extends Controller
{
    /**
     * Menampilkan daftar semua pegawai PPPK.
     */
    public function index()
    {
        $pegawais = Pegawai::where('status', 'PPPK')->with('unitKerja')->latest()->paginate(10);
        return view('pppk.index', compact('pegawais'));
    }

    /**
     * Menampilkan form untuk menambah data PPPK baru.
     * Catatan: Form ini masih sederhana karena detail kolom belum lengkap.
     */
    public function create()
    {
        $unitKerjas = UnitKerja::all();
        return view('pppk.create', compact('unitKerjas'));
    }

    /**
     * Menyimpan data PPPK baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|unique:pegawais,nik',
            'jabatan' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
        ]);

        $data = $request->all();
        $data['status'] = 'PPPK'; // Set status secara otomatis

        Pegawai::create($data);

        return redirect()->route('pppk.index')->with('success', 'Data PPPK berhasil ditambahkan.');
    }

    // Fungsi edit, update, dan destroy akan kita tambahkan nanti saat form sudah lengkap.
}
