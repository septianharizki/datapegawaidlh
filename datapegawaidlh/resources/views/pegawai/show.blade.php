@extends('layouts.app')

@section('title', 'Detail Pegawai')
@section('title-page', 'Detail Data Pegawai')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-700">{{ $pegawai->nama_lengkap }}</h2>
        <a href="{{ route('pegawai.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 bg-gray-200 border border-transparent rounded-lg active:bg-gray-200 hover:bg-gray-300 focus:outline-none focus:shadow-outline-gray">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
            <div class="flex flex-col"><span class="text-sm text-gray-500">Status</span><span class="font-semibold">{{ $pegawai->status }}</span></div>
            <div class="flex flex-col"><span class="text-sm text-gray-500">Jabatan</span><span class="font-semibold">{{ $pegawai->jabatan }}</span></div>
            <div class="flex flex-col"><span class="text-sm text-gray-500">Unit Kerja</span><span class="font-semibold">{{ $pegawai->unitKerja->nama_unit_kerja ?? 'N/A' }}</span></div>
            <div class="flex flex-col"><span class="text-sm text-gray-500">Jenis Kelamin</span><span class="font-semibold">{{ $pegawai->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span></div>
            
            @if($pegawai->status == 'PNS')
            <div class="flex flex-col"><span class="text-sm text-gray-500">NIP</span><span class="font-semibold">{{ $pegawai->nip ?? '-' }}</span></div>
            <div class="flex flex-col"><span class="text-sm text-gray-500">Pangkat</span><span class="font-semibold">{{ $pegawai->pangkat ?? '-' }}</span></div>
            <div class="flex flex-col"><span class="text-sm text-gray-500">Golongan</span><span class="font-semibold">{{ $pegawai->gol_ruang ?? '-' }}</span></div>
            <div class="flex flex-col"><span class="text-sm text-gray-500">TMT Pangkat</span><span class="font-semibold">{{ $pegawai->tmt_pangkat ? \Carbon\Carbon::parse($pegawai->tmt_pangkat)->format('d F Y') : '-' }}</span></div>
            @endif

            @if($pegawai->status == 'PTK' || $pegawai->status == 'PPPK')
            <div class="flex flex-col"><span class="text-sm text-gray-500">NIK</span><span class="font-semibold">{{ $pegawai->nik ?? '-' }}</span></div>
            @endif
        </div>
    </div>
</div>
@endsection