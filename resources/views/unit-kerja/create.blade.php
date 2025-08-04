@extends('layouts.app')
@section('title', 'Tambah Unit Kerja')
@section('title-page', 'Tambah Unit Kerja Baru')

@section('content')
<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">
    <form action="{{ route('unit-kerja.store') }}" method="POST">
        @csrf
        <label class="block text-sm"><span class="text-gray-700">Nama Unit Kerja</span><input type="text" name="nama_unit_kerja" class="block w-full mt-1 text-sm form-input" required /></label>
        <label class="block mt-4 text-sm"><span class="text-gray-700">Deskripsi</span><textarea name="deskripsi" class="block w-full mt-1 text-sm form-textarea"></textarea></label>
        <div class="mt-6"><button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Simpan</button></div>
    </form>
</div>
@endsection
