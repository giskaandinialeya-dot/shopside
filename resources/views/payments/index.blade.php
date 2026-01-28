<x-app-layout>
    <x-slot name="title">Riwayat Pembayaran - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Riwayat Pembayaran') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('payments.create', $transaction) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Catat Pembayaran
                </a>
                <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kembali ke Transaksi
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Transaction Summary -->
    <div class="bg-white overflow-hidden shadow-sm rounded-xl mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Informasi Transaksi</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Pelanggan</label>
                            <p class="text-gray-900 font-semibold">{{ $transaction->customer->name }}</p>
                            <p class="text-sm text-gray-600">{{ $transaction->customer->phone }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Produk</label>
                            <p class="text-gray-900">{{ $transaction->product->name }}</p>
                            <p class="text-sm text-gray-600">{{ $transaction->quantity }} unit</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Total Harga</label>
                            <p class="text-lg font-semibold text-gray-900">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Sisa Hutang</label>
                            <p class="text-lg font-semibold text-red-600">Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Status Transaksi</label>
                                <div class="mt-1">
                                    @if($transaction->status === 'active')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Aktif
                                        </span>
                                    @elseif($transaction->status === 'paid')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-500">Total Pembayaran</label>
                                <p class="text-lg font-semibold text-green-600">Rp {{ number_format($payments->sum('amount'), 0, ',', '.') }}</p>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-500">Jumlah Pembayaran</label>
                                <p class="text-gray-900">{{ $payments->count() }} pembayaran</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    <!-- Payment History Table -->
    <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Daftar Pembayaran</h3>

                    @if($payments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            No
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal Pembayaran
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Cicilan Ke-
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jatuh Tempo
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Catatan
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($payments as $index => $payment)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ $index + 1 }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $payment->payment_date->format('d/m/Y') }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $payment->payment_date->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    Cicilan ke-{{ $payment->installment->installment_number }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ $payment->installment->due_date->format('d/m/Y') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-green-600">
                                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">
                                                    {{ $payment->notes ?? '-' }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                            Total Pembayaran:
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-green-600">
                                                Rp {{ number_format($payments->sum('amount'), 0, ',', '.') }}
                                            </div>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pembayaran</h3>
                            <p class="mt-1 text-sm text-gray-500">Mulai dengan mencatat pembayaran cicilan pertama.</p>
                            <div class="mt-6">
                                <a href="{{ route('payments.create', $transaction) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Catat Pembayaran
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
</x-app-layout>
