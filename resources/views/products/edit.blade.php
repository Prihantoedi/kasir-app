@extends('layouts.app')

@section('content')
<div class="p-6 max-w-lg mx-auto bg-white shadow-md rounded-lg">
  <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>
  <form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="block text-sm font-medium">Nama Produk</label>
      <input type="text" name="name" value="{{ old('name', $product->name) }}"
             class="w-full border rounded-lg px-3 py-2">
    </div>

    <div class="mb-3">
      <label class="block text-sm font-medium">Barcode</label>
      <input type="text" name="barcode" value="{{ old('barcode', $product->bardcode) }}"
             class="w-full border rounded-lg px-3 py-2">
    </div>

    <div class="mb-3">
      <label class="block text-sm font-medium">Harga</label>
      <input type="number" name="price" value="{{ old('price', $product->price) }}"
             class="w-full border rounded-lg px-3 py-2">
    </div>

    <div class="mb-3">
      <label class="block text-sm font-medium">Stok</label>
      <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
             class="w-full border rounded-lg px-3 py-2">
    </div>

    <div class="flex justify-end space-x-2">
      <a href="{{ route('products.index') }}"
         class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">Batal</a>
      <button type="submit"
              class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Simpan Perubahan</button>
    </div>
  </form>
</div>
@endsection
