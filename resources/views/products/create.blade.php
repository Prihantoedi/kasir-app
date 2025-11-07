@extends('layouts.app')

@section('content')
<div class="p-6 max-w-lg mx-auto bg-white shadow-md rounded-lg">
  <h1 class="text-2xl font-bold mb-4">Tambah Produk</h1>
  <form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="block text-sm font-medium">Nama Produk</label>
      <input type="text" name="name" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="mb-3">
      <label class="block text-sm font-medium">Barcode</label>
      <input type="text" name="barcode" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="mb-3">
      <label class="block text-sm font-medium">Harga</label>
      <input type="number" name="price" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="mb-3">
      <label class="block text-sm font-medium">Stok</label>
      <input type="number" name="stock" class="w-full border rounded-lg px-3 py-2">
    </div>
    <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Simpan</button>
  </form>
</div>
@endsection
