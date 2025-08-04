@extends('layouts.app')

@section('title', 'Edit Data Pegawai')
@section('title-page', 'Edit Data Pegawai')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md" x-data="{ status: '{{ old('status', $pegawai->status) }}' }">
    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <h4 class="mb-4 text-lg font-semibold text-gray-600">Data Pokok</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <label class="block text-sm"><span class="text-gray-700">Nama Lengkap</span><input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pegawai->nama_lengkap) }}" class="block w-full mt-1 text-sm form-input" required /></label>
            <label class="block text-sm"><span class="text-gray-700">Status Pegawai</span>
                <select name="status" x-model="status" class="block w-full mt-1 text-sm form-select" required>
                    <option value="PNS">PNS</option>
                    <option value="PPPK">PPPK</option>
                    <option value="PTK">PTK</option>
                </select>
            </label>
            <label class="block text-sm"><span class="text-gray-700">Jabatan</span><input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" class="block w-full mt-1 text-sm form-input" required /></label>
            <label class="block text-sm"><span class="text-gray-700">Unit Kerja</span>
                <select name="unit_kerja_id" class="block w-full mt-1 text-sm form-select" required>
                    @foreach($unitKerjas as $unit)
                        <option value="{{ $unit->id }}" {{ (old('unit_kerja_id', $pegawai->unit_kerja_id) == $unit->id) ? 'selected' : '' }}>{{ $unit->nama_unit_kerja }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        {{-- Data Khusus PNS --}}
        <div x-show="status === 'PNS'" x-transition>
            <h4 class="my-4 text-lg font-semibold text-gray-600">Data PNS</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="block text-sm"><span class="text-gray-700">NIP</span><input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" class="block w-full mt-1 text-sm form-input" /></label>
                <label class="block text-sm"><span class="text-gray-700">Pangkat</span><input type="text" name="pangkat" value="{{ old('pangkat', $pegawai->pangkat) }}" class="block w-full mt-1 text-sm form-input" /></label>
                <label class="block text-sm"><span class="text-gray-700">Golongan Ruang</span><input type="text" name="gol_ruang" value="{{ old('gol_ruang', $pegawai->gol_ruang) }}" class="block w-full mt-1 text-sm form-input" /></label>
                <label class="block text-sm"><span class="text-gray-700">TMT Pangkat</span><input type="date" name="tmt_pangkat" value="{{ old('tmt_pangkat', $pegawai->tmt_pangkat) }}" class="block w-full mt-1 text-sm form-input" /></label>
            </div>
        </div>

        {{-- Data Khusus PTK --}}
        <div x-show="status === 'PTK'" x-transition>
            <h4 class="my-4 text-lg font-semibold text-gray-600">Data PTK</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="block text-sm"><span class="text-gray-700">NIK</span><input type="text" name="nik" value="{{ old('nik', $pegawai->nik) }}" class="block w-full mt-1 text-sm form-input" /></label>
                <label class="block text-sm"><span class="text-gray-700">Upah</span><input type="number" name="upah" value="{{ old('upah', $pegawai->upah) }}" class="block w-full mt-1 text-sm form-input" /></label>
            </div>
        </div>
        
        <div class="mt-6">
            <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-indigo-600 border border-transparent rounded-lg active:bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:shadow-outline-indigo">Perbarui Pegawai</button>
            <a href="{{ route('pegawai.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
