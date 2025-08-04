@extends('layouts.app')
@section('title', 'Data PNS')
@section('title-page', 'Manajemen Data PNS')

@section('content')
<div class="w-full overflow-hidden rounded-lg shadow-xs">
    <div class="w-full overflow-x-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Daftar Pegawai Negeri Sipil</h3>
            <a href="{{ route('pns.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Tambah PNS</a>
        </div>
        @if (session('success'))
            <div class="px-4 py-2 mb-4 text-sm text-green-800 bg-green-200 rounded-lg">{{ session('success') }}</div>
        @endif
        <table class="w-full whitespace-no-wrap">
            <thead>
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3">Nama / NIP</th>
                    <th class="px-4 py-3">Pangkat</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y">
                @forelse($pegawais as $pegawai)
                <tr class="text-gray-700">
                    <td class="px-4 py-3"><p class="font-semibold">{{ $pegawai->nama_lengkap }}</p><p class="text-xs text-gray-600">{{ $pegawai->nip }}</p></td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->pangkat }} ({{ $pegawai->gol_ruang }})</td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                    <td class="px-4 py-3 text-sm">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('pns.edit', $pegawai->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form action="{{ route('pns.destroy', $pegawai->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-3 text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">{{ $pegawais->links() }}</div>
    </div>
</div>
@endsection