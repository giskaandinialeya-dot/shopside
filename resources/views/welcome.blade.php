<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShopSide - Aplikasi Pengelolaan Pembelian Kredit</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gradient-to-br from-blue-50 via-white to-green-50">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="bg-blue-600 rounded-lg p-2">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">ShopSide</h1>
                            <p class="text-sm text-gray-500">Credit Management System</p>
                        </div>
                    </div>
                    <div class="flex space-x-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-white hover:bg-blue-700 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-white hover:bg-blue-700 transition">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="flex-grow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <!-- Main Hero -->
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                        Aplikasi Pengelolaan Data<br>
                        <span class="text-blue-600">Pembelian Barang Secara Kredit</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                        Sistem berbasis web yang memudahkan Anda mengelola transaksi kredit, cicilan pelanggan, dan laporan keuangan secara efisien dan terorganisir.
                    </p>
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-lg text-white hover:bg-blue-700 transition shadow-lg hover:shadow-xl">
                            Mulai Sekarang
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @endguest
                </div>

                <!-- Features Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                        <div class="bg-blue-100 rounded-lg w-12 h-12 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Manajemen Pelanggan</h3>
                        <p class="text-gray-600">Kelola data pelanggan dengan mudah, termasuk informasi kontak dan riwayat transaksi kredit.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                        <div class="bg-green-100 rounded-lg w-12 h-12 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Katalog Produk</h3>
                        <p class="text-gray-600">Atur produk yang dijual dengan detail harga, stok, dan informasi lengkap lainnya.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                        <div class="bg-yellow-100 rounded-lg w-12 h-12 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Transaksi Kredit</h3>
                        <p class="text-gray-600">Catat transaksi pembelian kredit dengan sistem cicilan yang fleksibel dan mudah dipantau.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                        <div class="bg-purple-100 rounded-lg w-12 h-12 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Pembayaran Cicilan</h3>
                        <p class="text-gray-600">Proses pembayaran cicilan dengan otomatis update saldo dan status transaksi.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                        <div class="bg-red-100 rounded-lg w-12 h-12 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Monitor Tunggakan</h3>
                        <p class="text-gray-600">Pantau cicilan yang jatuh tempo dan kelola tunggakan pelanggan secara real-time.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                        <div class="bg-indigo-100 rounded-lg w-12 h-12 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Lengkap</h3>
                        <p class="text-gray-600">Generate laporan penjualan dan pembayaran untuk analisis bisnis yang lebih baik.</p>
                    </div>
                </div>

                <!-- CTA Section -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl shadow-2xl p-12 text-center">
                    <h3 class="text-3xl font-bold text-white mb-4">
                        Siap Mengelola Bisnis Kredit Anda?
                    </h3>
                    <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                        Bergabunglah sekarang dan rasakan kemudahan mengelola transaksi kredit dengan sistem yang terintegrasi dan mudah digunakan.
                    </p>
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3 bg-white border border-transparent rounded-lg font-semibold text-lg text-blue-600 hover:bg-gray-50 transition shadow-lg">
                            Daftar Gratis
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-8 py-3 bg-white border border-transparent rounded-lg font-semibold text-lg text-blue-600 hover:bg-gray-50 transition shadow-lg">
                            Ke Dashboard
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @endguest
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <p class="text-gray-400">
                        &copy; {{ date('Y') }} ShopSide. Aplikasi Pengelolaan Pembelian Kredit.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
