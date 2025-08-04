
@extends('layouts.app')
@section('title', 'Edit Data PTK') @section('title-page', 'Form Edit Data PTK')
@section('content')<form action="{{ route('ptk.update', $pegawai->id) }}" method="POST">@csrf @method('PUT') @include('ptk._form', ['pegawai' => $pegawai])</form>@endsection

{{-- File Parsial Form: resources/views/ptk/_form.blade.php --}}
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <label class="block text-sm"><span class="text-gray-700">Nama Lengkap</span><input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pegawai->nama_lengkap ?? '') }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block text-sm"><span class="text-gray-700">NIK</span><input type="text" name="nik" value="{{ old('nik', $pegawai->nik ?? '') }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block text-sm"><span class="text-gray-700">NPWP</span><input type="text" name="npwp" value="{{ old('npwp', $pegawai->npwp ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Tempat Lahir</span><input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pegawai->tempat_lahir ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Tanggal Lahir</span><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Jenis Kelamin</span>
            <select name="jenis_kelamin" class="block w-full mt-1 text-sm form-select">
                <option value="L" {{ (old('jenis_kelamin', $pegawai->jenis_kelamin ?? '') == 'L') ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ (old('jenis_kelamin', $pegawai->jenis_kelamin ?? '') == 'P') ? 'selected' : '' }}>Perempuan</option>
            </select>
        </label>
        <label class="block text-sm"><span class="text-gray-700">Pendidikan Terakhir</span><input type="text" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $pegawai->pendidikan_terakhir ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">No. Urut SK</span><input type="text" name="no_urut_sk" value="{{ old('no_urut_sk', $pegawai->no_urut_sk ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">TMT Awal Bekerja</span><input type="date" name="tmt_awal_bekerja" value="{{ old('tmt_awal_bekerja', $pegawai->tmt_awal_bekerja ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Upah</span><input type="number" name="upah" value="{{ old('upah', $pegawai->upah ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Jabatan</span><input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan ?? '') }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block text-sm"><span class="text-gray-700">Unit Kerja</span>
            <select name="unit_kerja_id" class="block w-full mt-1 text-sm form-select" required>
                @foreach($unitKerjas as $unit)<option value="{{ $unit->id }}" {{ (isset($pegawai) && $pegawai->unit_kerja_id == $unit->id) ? 'selected' : '' }}>{{ $unit->nama_unit_kerja }}</option>@endforeach
            </select>
        </label>
        <label class="block text-sm"><span class="text-gray-700">No. HP</span><input type="text" name="no_hp" value="{{ old('no_hp', $pegawai->no_hp ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
        <label class="block text-sm"><span class="text-gray-700">Lokasi Kerja</span><input type="text" name="lokasi_kerja" value="{{ old('lokasi_kerja', $pegawai->lokasi_kerja ?? '') }}" class="block w-full mt-1 text-sm form-input" /></label>
    </div>
    <div class="mt-6">
        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Simpan</button>
        <a href="{{ route('ptk.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</a>
    </div>
</div>