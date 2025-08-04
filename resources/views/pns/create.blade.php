@extends('layouts.app')
@section('title', 'Tambah Data PNS')
@section('title-page', 'Form Tambah Data PNS')
@section('content')
    <form action="{{ route('pns.store') }}" method="POST">
        @csrf
        @include('pns._form')
    </form>
@endsection