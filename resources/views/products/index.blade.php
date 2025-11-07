@extends('layouts.app')

@section('content')
<div class="p-6">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold text-gray-800">Daftar Produk</h1>
    <div class="flex space-x-2">
      <form method="GET" action="{{ route('products.index') }}" class="flex">
        <input type="text" name="search" placeholder="Cari nama / barcode..."
               value="{{ request('search') }}"
               class="w-48 sm:w-64 border border-gray-300 rounded-l-lg px-3 py-1.5 focus:ring-indigo-500 focus:border-indigo-500"
               />
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 rounded-r-lg">
          Cari
        </button>
      </form>
      <a href="{{ route('products.create') }}"
         class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-lg shadow-sm">
         + Tambah Produk
      </a>
    </div>
    {{-- <a href="{{ route('products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">+ Tambah Produk</a> --}}
  </div>

  <table class="w-full border-collapse bg-white shadow-md rounded-lg overflow-hidden">
    <thead class="bg-gray-100 text-gray-700">
      <tr>
        <th class="px-4 py-2 text-left">Barcode</th>
        <th class="px-4 py-2 text-left">Nama Produk</th>
        <th class="px-4 py-2 text-left">Harga</th>
        <th class="px-4 py-2 text-left">Stok</th>
        <th class="px-4 py-2 text-center">Aksi</th>
      </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
            <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-2">{{ $product->bardcode }}</td>
            <td class="px-4 py-2">{{ $product->name }}</td>
            <td class="px-4 py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
            <td class="px-4 py-2">{{ $product->stock }}</td>
            <td class="px-4 py-2 text-center">
                <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-200 text-white-600 px-4 py-1.5 rounded-lg hover:underline mr-2">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus produk ini?')" class="bg-red-600 text-white px-4 py-1.5 rounded-lg hover:underline">Hapus</button>
                </form>
            </td>
            </tr>
        @empty
          <tr><td colspan="5" class="text-center py-4 text-gray-500">Tidak ada produk ditemukan.</td></tr>
        @endforelse
    </tbody>
  </table>

  <div class="mt-4">
    {{ $products->links() }}
  </div>
</div>
@endsection
