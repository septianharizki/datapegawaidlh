@extends('layouts.app')
@section('title', 'Data PPPK')
@section('title-page', 'Manajemen Data PPPK')

@section('content')
<div class="w-full overflow-hidden rounded-lg shadow-xs">
    <div class="w-full overflow-x-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Daftar Pegawai Pemerintah dengan Perjanjian Kerja</h3>
            <a href="{{ route('pppk.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                Tambah PPPK
            </a>
        </div>
        @if (session('success'))
            <div class="px-4 py-2 mb-4 text-sm text-green-800 bg-green-200 rounded-lg">{{ session('success') }}</div>
        @endif
        <table class="w-full whitespace-no-wrap">
            <thead>
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3">Nama / NIK</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">Unit Kerja</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y">
                @forelse($pegawais as $pegawai)
                <tr class="text-gray-700">
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $pegawai->nama_lengkap }}</p>
                        <p class="text-xs text-gray-600">{{ $pegawai->nik }}</p>
                    </td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->unitKerja->nama_unit_kerja ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-sm">
                        {{-- Aksi akan ditambahkan nanti --}}
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-3 text-center">Tidak ada data PPPK untuk ditampilkan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">{{ $pegawais->links() }}</div>
    </div>
</div>
@endsection
