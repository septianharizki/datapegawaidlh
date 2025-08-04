@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')
@section('title-page', 'Tambah Pengguna Baru')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <label class="block text-sm"><span class="text-gray-700">Nama Lengkap</span><input type="text" name="name" class="block w-full mt-1 text-sm form-input" placeholder="John Doe" required /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Username</span><input type="text" name="username" class="block w-full mt-1 text-sm form-input" placeholder="johndoe" required /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Password</span><input type="password" name="password" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Peran (Role)</span>
            <select name="roles" class="block w-full mt-1 text-sm form-select" required>
                <option value="" disabled selected>Pilih Peran</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}">{{ $role }}</option>
                @endforeach
            </select>
        </label>
        <div class="mt-6">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('users.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</a>
        </div>
    </form>
</div>
@endsection