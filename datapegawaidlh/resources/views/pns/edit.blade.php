@extends('layouts.app')
@section('title', 'Edit Data PNS')
@section('title-page', 'Form Edit Data PNS')
@section('content')
    <form action="{{ route('pns.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pns._form')
    </form>
@endsection

{{-- File Parsial Form: resources/views/pns/_form.blade.php --}}
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <label class="block text-sm"><span class="text-gray-700">Nama Lengkap</span><input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pegawai->nama_lengkap ?? '') }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block text-sm"><span class="text-gray-700">NIP</span><input type="text" name="nip" value="{{ old('nip', $pegawai->nip ?? '') }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block text-sm"><span class="text-gray-700">Pangkat</span><input type="text" name="pangkat" value="{{ old('pangkat', $pegawai->pangkat ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Golongan Ruang</span><input type="text" name="gol_ruang" value="{{ old('gol_ruang', $pegawai->gol_ruang ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Jabatan</span><input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan ?? '') }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block text-sm"><span class="text-gray-700">Unit Kerja</span>
            <select name="unit_kerja_id" class="block w-full mt-1 text-sm form-select" required>
                @foreach($unitKerjas as $unit)
                    <option value="{{ $unit->id }}" {{ (isset($pegawai) && $pegawai->unit_kerja_id == $unit->id) ? 'selected' : '' }}>{{ $unit->nama_unit_kerja }}</option>
                @endforeach
            </select>
        </label>
        <label class="block text-sm"><span class="text-gray-700">Latihan Jabatan</span><input type="text" name="latihan_jabatan" value="{{ old('latihan_jabatan', $pegawai->latihan_jabatan ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Pendidikan Terakhir</span><input type="text" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $pegawai->pendidikan_terakhir ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
    </div>
    <div class="mt-6">
        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Simpan</button>
    </div>
</div>
