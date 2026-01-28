<x-app-layout>
    <x-slot name="title">Daftar Tunggakan - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Daftar Tunggakan') }}
            </h2>
        </div>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('overdues.index') }}" class="mb-6">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-1">
                                <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Filter berdasarkan Pelanggan
                                </label>
                                <select 
                                    name="customer_id" 
                                    id="customer_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                                    <option value="">-- Semua Pelanggan --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex gap-2 items-end">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Filter
                                </button>
                                @if(request('customer_id'))
                                    <a href="{{ route('overdues.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <!-- Summary Statistics -->
                    @if($overdues->count() > 0)
                        <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="text-sm text-yellow-800 font-medium">Total Tunggakan</div>
                                <div class="text-2xl font-bold text-yellow-900">{{ $overdues->count() }}</div>
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                                <div class="text-sm text-orange-800 font-medium">Tunggakan Sedang (8-30 hari)</div>
                                <div class="text-2xl font-bold text-orange-900">
                                    {{ $overdues->filter(fn($o) => $o->days_overdue >= 8 && $o->days_overdue <= 30)->count() }}
                                </div>
                            </div>
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="text-sm text-red-800 font-medium">Tunggakan Berat (>30 hari)</div>
                                <div class="text-2xl font-bold text-red-900">
                                    {{ $overdues->filter(fn($o) => $o->days_overdue > 30)->count() }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Overdues Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggan
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Produk
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Cicilan Ke-
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jumlah
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jatuh Tempo
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Hari Terlambat
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($overdues as $overdue)
                                    @php
                                        // Determine severity class based on days overdue
                                        $severityClass = '';
                                        if ($overdue->days_overdue <= 7) {
                                            $severityClass = 'bg-yellow-50 hover:bg-yellow-100';
                                        } elseif ($overdue->days_overdue <= 30) {
                                            $severityClass = 'bg-orange-50 hover:bg-orange-100';
                                        } else {
                                            $severityClass = 'bg-red-50 hover:bg-red-100';
                                        }
                                    @endphp
                                    <tr class="{{ $severityClass }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $overdue->creditTransaction->customer->name }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $overdue->creditTransaction->customer->phone }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">
                                                {{ $overdue->creditTransaction->product->name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $overdue->installment_number }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">
                                                Rp {{ number_format($overdue->amount, 0, ',', '.') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $overdue->due_date->format('d/m/Y') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($overdue->days_overdue <= 7)
                                                    bg-yellow-100 text-yellow-800
                                                @elseif($overdue->days_overdue <= 30)
                                                    bg-orange-100 text-orange-800
                                                @else
                                                    bg-red-100 text-red-800
                                                @endif
                                            ">
                                                {{ $overdue->days_overdue }} hari
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <x-action-dropdown>
                                                <x-action-dropdown-link :href="route('transactions.show', $overdue->creditTransaction)" color="blue">
                                                    Detail Transaksi
                                                </x-action-dropdown-link>
                                                <x-action-dropdown-link :href="route('payments.create', $overdue->creditTransaction)" color="gray">
                                                    Bayar
                                                </x-action-dropdown-link>
                                            </x-action-dropdown>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                            @if(request('customer_id'))
                                                Tidak ada tunggakan untuk pelanggan yang dipilih.
                                            @else
                                                Tidak ada tunggakan saat ini. Semua cicilan dibayar tepat waktu!
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Legend -->
                    @if($overdues->count() > 0)
                        <div class="mt-6 flex flex-wrap gap-4 text-sm">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-yellow-100 border border-yellow-200 rounded mr-2"></div>
                                <span class="text-gray-700">Ringan (1-7 hari)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-orange-100 border border-orange-200 rounded mr-2"></div>
                                <span class="text-gray-700">Sedang (8-30 hari)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-red-100 border border-red-200 rounded mr-2"></div>
                                <span class="text-gray-700">Berat (>30 hari)</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
</x-app-layout>

