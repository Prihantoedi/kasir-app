<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Alpine.js for mobile menu -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>


<body class="bg-gray-100 min-h-screen">
    <nav x-data="{ mobileMenuOpen: false }" class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-800 shadow-lg fixed top-0 inset-x-0 z-50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo / Brand -->
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                        <i class="fas fa-cash-register text-white text-xl"></i>
                    </div>
                    <span class="text-white text-xl font-bold tracking-wide">KasirApp</span>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200 hover:scale-105 group">
                        <i class="fas fa-chart-line text-lg group-hover:scale-110 transition-transform"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('transactions.create') }}"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200 hover:scale-105 group">
                        <i class="fas fa-plus-circle text-lg group-hover:scale-110 transition-transform"></i>
                        <span>Buat Transaksi</span>
                    </a>

                    <a href="{{ route('transactions.index') }}"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200 hover:scale-105 group">
                        <i class="fas fa-history text-lg group-hover:scale-110 transition-transform"></i>
                        <span>Riwayat</span>
                    </a>

                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('products.index') }}"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200 hover:scale-105 group">
                                <i class="fas fa-box text-lg group-hover:scale-110 transition-transform"></i>
                                <span>Produk</span>
                            </a>
                            <a href="{{ route('cashiers.index') }}"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200 hover:scale-105 group">
                                <i class="fas fa-users text-lg group-hover:scale-110 transition-transform"></i>
                                <span>Kasir</span>
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- User + Logout -->
                <div class="flex items-center space-x-3">
                    <div class="hidden sm:flex items-center space-x-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/20">
                        <div class="bg-white/20 p-2 rounded-full">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-white text-sm font-semibold">{{ auth()->user()->name }}</span>
                            <span class="text-xs text-indigo-200">
                                <i class="fas fa-shield-alt mr-1"></i>
                                {{ ucfirst(auth()->user()->getRoleNames()->first()) }}
                            </span>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center space-x-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105 group">
                            <i class="fas fa-sign-out-alt group-hover:translate-x-1 transition-transform"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white hover:bg-white/20 p-2 rounded-lg transition-all">
                        <i class="fas fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                        <i class="fas fa-times text-xl" x-show="mobileMenuOpen"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-2"
                 class="md:hidden pb-4 space-y-2 border-t border-white/20 mt-2 pt-4">
                <a href="{{ route('dashboard') }}"
                    @click="mobileMenuOpen = false"
                    class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('transactions.create') }}"
                    @click="mobileMenuOpen = false"
                    class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200">
                    <i class="fas fa-plus-circle"></i>
                    <span>Buat Transaksi</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                    @click="mobileMenuOpen = false"
                    class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200">
                    <i class="fas fa-history"></i>
                    <span>Riwayat</span>
                </a>

                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('products.index') }}"
                            @click="mobileMenuOpen = false"
                            class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200">
                            <i class="fas fa-box"></i>
                            <span>Produk</span>
                        </a>
                        <a href="{{ route('cashiers.index') }}"
                            @click="mobileMenuOpen = false"
                            class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:bg-white/20 font-medium transition-all duration-200">
                            <i class="fas fa-users"></i>
                            <span>Kasir</span>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- spacer biar konten ga ketutupan navbar -->
    <div class="h-16"></div>

    <main class="py-6">
        @yield('content')
    </main>
</body>