@extends('layout.admin')

@section('title', 'Tambah Aksesoris Baru')
@section('subtitle', 'Tambahkan koleksi aksesoris baru ke katalog Kyra Charm')

@section('content')
    <div class="card p-4">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.produk._form', ['tombolSimpan' => 'Simpan Produk Baru'])
        </form>
    </div>
@endsection
