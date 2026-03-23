@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4 sm:p-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center space-x-3 mb-2">
            <div class="bg-indigo-100 p-3 rounded-lg">
                <i class="fas fa-user-plus text-indigo-600 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Tambah Kasir Baru</h1>
                <p class="text-gray-500 text-sm">Buat akun kasir baru untuk sistem</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <form action="{{ route('cashiers.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Nama Kasir -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user mr-2 text-indigo-600"></i>
                    Nama Kasir <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror"
                       placeholder="Masukkan nama kasir">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-2 text-indigo-600"></i>
                    Email <span class="text-gray-400 text-xs">(Opsional)</span>
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('email') border-red-500 @enderror"
                       placeholder="Masukkan email kasir (opsional)">
                <p class="mt-1 text-xs text-gray-500 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    Email digunakan untuk notifikasi dan recovery akun
                </p>
                @error('email')
                    <p class="mt-1 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2 text-indigo-600"></i>
                    Password <span class="text-red-500">*</span>
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('password') border-red-500 @enderror"
                       placeholder="Masukkan password">
                @error('password')
                    <p class="mt-1 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2 text-indigo-600"></i>
                    Konfirmasi Password <span class="text-red-500">*</span>
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                       placeholder="Konfirmasi password">
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Kasir
                </button>
                <a href="{{ route('cashiers.index') }}"
                   class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="flex items-start space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-lightbulb text-blue-600"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-blue-900 mb-1">Tips</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                        <span>Gunakan nama yang jelas dan mudah diingat untuk kasir</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                        <span>Password harus kuat dan aman, minimal 8 karakter</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                        <span>Kasir akan dapat melakukan transaksi setelah akun dibuat</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection


