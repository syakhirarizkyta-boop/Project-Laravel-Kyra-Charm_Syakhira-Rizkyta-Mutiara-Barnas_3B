@extends('layout.admin')

@section('title', 'Tambah Kategori Aksesoris')
@section('subtitle', 'Buat kelompok kategori baru untuk aksesoris Kyra Charm')

@section('content')
    <div class="card p-4" style="max-width: 640px;">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            @include('admin.kategori._form', ['tombolSimpan' => 'Simpan Kategori Baru'])
        </form>
    </div>
@endsection
