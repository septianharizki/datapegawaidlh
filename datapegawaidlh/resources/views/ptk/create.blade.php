
@extends('layouts.app')
@section('title', 'Tambah Data PTK') @section('title-page', 'Form Tambah Data PTK')
@section('content')<form action="{{ route('ptk.store') }}" method="POST">@csrf @include('ptk._form')</form>@endsection
