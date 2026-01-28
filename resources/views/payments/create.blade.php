<x-app-layout>
    <x-slot name="title">Catat Pembayaran Cicilan - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Catat Pembayaran Cicilan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Transaction Summary -->
    <div class="bg-white overflow-hidden shadow-sm rounded-xl mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Informasi Transaksi</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                            <label class="text-sm font-medium text-gray-500">Sisa Hutang</label>
                            <p class="text-lg font-semibold text-red-600">Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

    <!-- Unpaid Installments List -->
    <div class="bg-white overflow-hidden shadow-sm rounded-xl mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Cicilan yang Belum Dibayar</h3>

                    @if($unpaidInstallments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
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
                                            Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($unpaidInstallments as $installment)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $installment->installment_number }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ $installment->due_date->format('d/m/Y') }}
                                                </div>
                                                @if($installment->isOverdue())
                                                    <div class="text-xs text-red-600">
                                                        Terlambat {{ $installment->getDaysOverdue() }} hari
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-gray-900">
                                                    Rp {{ number_format($installment->amount, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($installment->isOverdue())
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                        Terlambat
                                                    </span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Belum Bayar
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">Semua cicilan sudah dibayar lunas.</p>
                            <a href="{{ route('transactions.show', $transaction) }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Lihat Detail Transaksi
                            </a>
                        </div>
                    @endif
                </div>
            </div>

    <!-- Payment Form -->
    @if($unpaidInstallments->count() > 0)
        <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">Form Pembayaran</h3>

                        <form method="POST" action="{{ route('payments.store') }}">
                            @csrf

                            <!-- Installment Selection -->
                            <div class="mb-4">
                                <label for="installment_id" class="block font-medium text-sm text-gray-700">
                                    Pilih Cicilan <span class="text-red-600">*</span>
                                </label>
                                <select id="installment_id" name="installment_id" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Cicilan --</option>
                                    @foreach($unpaidInstallments as $installment)
                                        <option value="{{ $installment->id }}" data-amount="{{ $installment->amount }}" {{ old('installment_id') == $installment->id ? 'selected' : '' }}>
                                            Cicilan ke-{{ $installment->installment_number }} - Jatuh Tempo: {{ $installment->due_date->format('d/m/Y') }} - Rp {{ number_format($installment->amount, 0, ',', '.') }}
                                            @if($installment->isOverdue())
                                                (Terlambat {{ $installment->getDaysOverdue() }} hari)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('installment_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="mb-4">
                                <label for="amount" class="block font-medium text-sm text-gray-700">
                                    Jumlah Pembayaran <span class="text-red-600">*</span>
                                </label>
                                <input type="number" id="amount" name="amount" step="0.01" min="1" value="{{ old('amount') }}" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" placeholder="Masukkan jumlah pembayaran" required>
                                @error('amount')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">Jumlah pembayaran tidak boleh melebihi jumlah cicilan yang dipilih.</p>
                            </div>

                            <!-- Payment Date -->
                            <div class="mb-4">
                                <label for="payment_date" class="block font-medium text-sm text-gray-700">
                                    Tanggal Pembayaran <span class="text-red-600">*</span>
                                </label>
                                <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                                @error('payment_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="mb-4">
                                <label for="notes" class="block font-medium text-sm text-gray-700">
                                    Catatan
                                </label>
                                <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="flex items-center justify-end mt-6">
                                <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-3">
                                    Batal
                                </a>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Simpan Pembayaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
    @endif

    <!-- Auto-fill amount when installment is selected -->
    <script>
        document.getElementById('installment_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const amount = selectedOption.getAttribute('data-amount');
            if (amount) {
                document.getElementById('amount').value = amount;
            }
        });
    </script>
</x-app-layout>
