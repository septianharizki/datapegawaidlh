@extends('layouts.app')
@section('title', 'Edit Data PPPK')
@section('title-page', 'Form Edit Data PPPK')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <form action="{{ route('pppk.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <label class="block text-sm">
                <span class="text-gray-700">Nama Lengkap</span>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pegawai->nama_lengkap) }}" class="block w-full mt-1 text-sm form-input" required />
            </label>
            <label class="block text-sm">
                <span class="text-gray-700">NIK</span>
                <input type="text" name="nik" value="{{ old('nik', $pegawai->nik) }}" class="block w-full mt-1 text-sm form-input" required />
            </label>
            <label class="block text-sm">
                <span class="text-gray-700">Jabatan</span>
                <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" class="block w-full mt-1 text-sm form-input" required />
            </label>
            <label class="block text-sm">
                <span class="text-gray-700">Unit Kerja</span>
                <select name="unit_kerja_id" class="block w-full mt-1 text-sm form-select" required>
                    <option value="" disabled>Pilih Unit Kerja</option>
                    @foreach($unitKerjas as $unit)
                        <option value="{{ $unit->id }}" {{ $pegawai->unit_kerja_id == $unit->id ? 'selected' : '' }}>
                            {{ $unit->nama_unit_kerja }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="mt-6">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Perbarui</button>
            <a href="{{ route('pppk.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</a>
        </div>
    </form>
</div>
@endsection
