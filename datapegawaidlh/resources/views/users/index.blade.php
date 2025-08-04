@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('title-page', 'Manajemen Pengguna')

@section('content')
<div class="w-full overflow-hidden rounded-lg shadow-xs">
    <div class="w-full overflow-x-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Daftar Semua Pengguna</h3>
            <a href="{{ route('users.create') }}" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-indigo-600 border border-transparent rounded-lg active:bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:shadow-outline-indigo">
                Tambah User Baru
            </a>
        </div>
        @if (session('success'))
            <div class="px-4 py-2 mb-4 text-sm font-medium text-green-800 bg-green-200 rounded-lg">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="px-4 py-2 mb-4 text-sm font-medium text-red-800 bg-red-200 rounded-lg">{{ session('error') }}</div>
        @endif
        <table class="w-full whitespace-no-wrap">
            <thead>
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y">
                @forelse($users as $user)
                <tr class="text-gray-700">
                    <td class="px-4 py-3 text-sm">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $user->username }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if(!empty($user->getRoleNames()))
                            @foreach($user->getRoleNames() as $role)
                                <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full">{{ $role }}</span>
                            @endforeach
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('users.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus user ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-3 text-center text-gray-500">Tidak ada data untuk ditampilkan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">{{ $users->links() }}</div>
    </div>
</div>
@endsection