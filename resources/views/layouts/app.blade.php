<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body class="bg-gray-100 min-h-screen">
    {{-- <nav class="bg-indigo-600 text-white px-6 py-3 flex justify-between">

        <span class="font-bold">💰 Kasir</span>

        <a href="{{route('home')}}" class="hover:underline">Riwayat Transaksi</a>
        <a href="{{route('transactions.create')}}">Transaksi</a>
        <form action="{{route('logout')}}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    
    </nav> --}}
    <nav class="bg-indigo-600 shadow-md fixed top-0 inset-x-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-14 items-center">
            <!-- Logo / Brand -->
            <div class="flex items-center space-x-2">
                <span class="text-white text-lg font-semibold tracking-wide">💳 KasirApp</span>
            </div>

            <!-- Navigation -->
            <div class="flex items-center space-x-6">
                <a href="{{ route('transactions.create') }}"
                    class="text-white hover:text-yellow-300 font-medium transition">
                    Buat Transaksi
                </a>

                <a href="{{ route('transactions.index') }}"
                    class="text-white hover:text-yellow-300 font-medium transition">
                    Riwayat
                </a>
            </div>

            <!-- User + Logout -->
            <div class="flex items-center space-x-4">
                <span class="text-sm text-white">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span class="ml-1 px-2 py-0.5 text-xs rounded bg-yellow-400 text-gray-800">
                        {{ ucfirst(auth()->user()->getRoleNames()->first()) }}
                    </span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold shadow-sm transition">
                        Keluar
                    </button>
                </form>
            </div>
            </div>
        </div>
    </nav>

    <!-- spacer biar konten ga ketutupan navbar -->
    <div class="h-14"></div>

    <main class="py-6">
        @yield('content')
    </main>
</body>