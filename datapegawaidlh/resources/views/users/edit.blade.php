@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('title-page', 'Edit Pengguna')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label class="block text-sm"><span class="text-gray-700">Nama Lengkap</span><input type="text" name="name" value="{{ old('name', $user->name) }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Username</span><input type="text" name="username" value="{{ old('username', $user->username) }}" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Password</span><input type="password" name="password" class="block w-full mt-1 text-sm form-input" placeholder="Kosongkan jika tidak ingin diubah" /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Peran (Role)</span>
            <select name="roles" class="block w-full mt-1 text-sm form-select" required>
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ in_array($role, $userRoles) ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>
        </label>
        <div class="mt-6">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Perbarui</button>
            <a href="{{ route('users.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</a>
        </div>
    </form>
</div>
@endsection
