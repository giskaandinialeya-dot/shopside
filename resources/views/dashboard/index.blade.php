<x-app-layout>
    <x-slot name="title">Dashboard - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="">
            
            @if(session('error'))
                <x-alert type="error" :message="session('error')" class="mb-6" />
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Penjualan Card -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium bg-white bg-opacity-20 px-3 py-1 rounded-full">+12%</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90 mb-1">Total Penjualan</h3>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    <div class="mt-4 flex items-center text-sm opacity-80">
                        <span>Semua transaksi</span>
                    </div>
                </div>

                <!-- Total Piutang Card -->
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium bg-white bg-opacity-20 px-3 py-1 rounded-full">-5%</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90 mb-1">Total Piutang</h3>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalDebt, 0, ',', '.') }}</p>
                    <div class="mt-4 flex items-center text-sm opacity-80">
                        <span>Belum lunas</span>
                    </div>
                </div>

                <!-- Pelanggan Aktif Card -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium bg-white bg-opacity-20 px-3 py-1 rounded-full">+8%</span>
                    </div>
                    <h3 class="text-sm font-medium opacity-90 mb-1">Pelanggan Aktif</h3>
                    <p class="text-3xl font-bold">{{ $activeCustomers }}</p>
                    <div class="mt-4 flex items-center text-sm opacity-80">
                        <span>Dengan transaksi aktif</span>
                    </div>
                </div>

                <!-- Tunggakan Card -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        @if($overdueCount > 0)
                            <span class="text-sm font-medium bg-white bg-opacity-20 px-3 py-1 rounded-full">!</span>
                        @endif
                    </div>
                    <h3 class="text-sm font-medium opacity-90 mb-1">Jumlah Tunggakan</h3>
                    <p class="text-3xl font-bold">{{ $overdueCount }}</p>
                    <div class="mt-4 flex items-center text-sm opacity-80">
                        <span>Cicilan jatuh tempo</span>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Statistics Chart -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 flex flex-col h-full">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Statistik Penjualan & Pembayaran</h3>
                    
                    <div class="relative flex-1 min-h-[500px]">
                        <canvas id="salesChart"></canvas>
                    </div>

                    <div class="mt-6 flex items-center justify-center space-x-6">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                            <span class="text-sm text-gray-600">Penjualan</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm text-gray-600">Pembayaran</span>
                        </div>
                    </div>
                </div>

                <!-- Latest Transactions Sidebar -->
                <div class="bg-white rounded-xl shadow-sm p-6 flex flex-col h-full">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Transaksi Terbaru</h3>
                    
                    @if($recentTransactions->count() > 0)
                        <div class="space-y-3 flex-1 overflow-y-auto">
                            @foreach($recentTransactions as $transaction)
                                <div class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg transition border border-gray-100">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold text-sm">
                                            {{ substr($transaction->customer->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $transaction->customer->name }}
                                        </p>
                                        <p class="text-xs text-gray-500 truncate">
                                            {{ $transaction->product->name }}
                                        </p>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ number_format($transaction->total_price / 1000, 0) }}k
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <a href="{{ route('transactions.index') }}" class="mt-4 block text-center text-sm text-blue-600 hover:text-blue-800 font-medium py-2 border-t border-gray-100">
                            Lihat Semua →
                        </a>
                    @else
                        <div class="flex-1 flex items-center justify-center">
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-500">Belum ada transaksi</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions Table -->
            <div class="mt-6 bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Semua Transaksi Terbaru</h3>
                    <a href="{{ route('transactions.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        Lihat Semua
                    </a>
                </div>
                
                @if($recentTransactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Produk
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($recentTransactions as $transaction)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $transaction->customer->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $transaction->product->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($transaction->status === 'active')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Aktif
                                                </span>
                                            @elseif($transaction->status === 'paid')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Lunas
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Dibatalkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('transactions.show', $transaction) }}" class="text-blue-600 hover:text-blue-900">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">Belum ada transaksi</p>
                @endif
            </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Prepare data for chart
        const salesData = @json($monthlySales);
        const paymentsData = @json($monthlyPayments);
        
        // Create labels (months)
        const months = [];
        const salesValues = [];
        const paymentValues = [];
        
        // Get last 6 months
        for (let i = 5; i >= 0; i--) {
            const date = new Date();
            date.setMonth(date.getMonth() - i);
            const monthKey = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0');
            months.push(date.toLocaleDateString('id-ID', { month: 'short' }));
            
            // Find sales for this month
            const sale = salesData.find(s => s.month === monthKey);
            salesValues.push(sale ? sale.total : 0);
            
            // Find payments for this month
            const payment = paymentsData.find(p => p.month === monthKey);
            paymentValues.push(payment ? payment.total : 0);
        }
        
        // Create chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Penjualan',
                        data: salesValues,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Pembayaran',
                        data: paymentValues,
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
