@extends('layouts.app')

@section('content')
<div class="p-6 max-w-lg mx-auto bg-white shadow-md rounded-lg">
  <h1 class="text-2xl font-bold mb-4">Detail Produk</h1>

  <div class="space-y-2">
    <div><span class="font-semibold">Nama Produk:</span> {{ $product->name }}</div>
    <div><span class="font-semibold">Barcode:</span> {{ $product->barcode }}</div>
    <div><span class="font-semibold">Harga:</span> Rp {{ number_format($product->price, 0, ',', '.') }}</div>
    <div><span class="font-semibold">Stok:</span> {{ $product->stock }}</div>
  </div>

  <div class="mt-6 flex justify-between">
    <a href="{{ route('products.index') }}"
       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">Kembali</a>
    <a href="{{ route('products.edit', $product->id) }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Edit Produk</a>
  </div>
</div>
@endsection
