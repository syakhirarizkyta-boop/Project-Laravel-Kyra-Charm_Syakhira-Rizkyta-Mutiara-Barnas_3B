@extends('layout.admin')

@section('title', 'Edit Data Produk')
@section('subtitle', 'Perbarui informasi, harga, stok, atau foto produk')

@section('content')
    <div class="card p-4">
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.produk._form', ['tombolSimpan' => 'Perbarui Produk'])
        </form>
    </div>
@endsection
