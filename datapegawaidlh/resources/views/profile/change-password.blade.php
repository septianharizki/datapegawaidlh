@extends('layouts.app')

@section('title', 'Ubah Password')
@section('title-page', 'Ubah Password')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md md:w-1/2">
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('profile.change-password') }}" method="POST">
        @csrf
        <!-- Password Saat Ini -->
        <label class="block text-sm">
            <span class="text-gray-700">Password Saat Ini</span>
            <input type="password" name="current_password" class="block w-full mt-1 text-sm form-input" required />
        </label>

        <!-- Password Baru -->
        <label class="block mt-4 text-sm">
            <span class="text-gray-700">Password Baru</span>
            <input type="password" name="password" class="block w-full mt-1 text-sm form-input" required />
        </label>

        <!-- Konfirmasi Password Baru -->
        <label class="block mt-4 text-sm">
            <span class="text-gray-700">Konfirmasi Password Baru</span>
            <input type="password" name="password_confirmation" class="block w-full mt-1 text-sm form-input" required />
        </label>

        <div class="mt-6">
            <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-indigo-600 border border-transparent rounded-lg active:bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:shadow-outline-indigo">
                Simpan Perubahan
            </button>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 bg-gray-200 border border-transparent rounded-lg active:bg-gray-200 hover:bg-gray-300 focus:outline-none focus:shadow-outline-gray">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection