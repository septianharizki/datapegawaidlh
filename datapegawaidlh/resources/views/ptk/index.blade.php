@extends('layouts.app')

@section('title', 'Data PTK')
@section('title-page', 'Manajemen Data PTK')

@section('content')
<div class="w-full overflow-hidden rounded-lg shadow-xs">
    <div class="w-full overflow-x-auto">
        <div class="flex justify-between items-center mb-4">
            <form action="{{ route('ptk.index') }}" method="GET" class="flex-1">
                <input type="text" name="search" placeholder="Cari nama atau NIK..."
                    class="w-1/2 px-4 py-2 text-sm border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    value="{{ request('search') }}">
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                    Cari
                </button>
            </form>
            <a href="{{ route('ptk.create') }}"
                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                Tambah PTK
            </a>
        </div>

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
                @forelse ($pegawais as $pegawai)
                    <tr class="text-gray-700">
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $pegawai->nama_lengkap }}</p>
                            <p class="text-xs text-gray-600">{{ $pegawai->nik }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                        <td class="px-4 py-3 text-sm">{{ $pegawai->unitKerja->nama_unit_kerja ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('ptk.edit', $pegawai->id) }}"
                                    class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                <form action="{{ route('ptk.destroy', $pegawai->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-center">Tidak ada data ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-4 py-3">
            {{ $pegawais->appends(['search' => request('search')])->links() }}
        </div>
    </div>
</div>
@endsection
