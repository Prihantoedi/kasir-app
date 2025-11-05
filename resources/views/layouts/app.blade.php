<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-indigo-600 text-white px-6 py-3 flex justify-between">
        <span class="font-bold">💰 Kasir</span>
        {{-- <a href="{{ route('transactions.index') }}" class="hover:underline">Riwayat Transaksi</a> --}}
        <a href="{{route('home')}}" class="hover:underline">Riwayat Transaksi</a>
        <a href="{{route('transactions.create')}}">Transaksi</a>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>
</body>
</html>
