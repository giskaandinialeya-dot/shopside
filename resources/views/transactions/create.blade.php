<x-app-layout>
    <x-slot name="title">Buat Transaksi Kredit - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Buat Transaksi Kredit') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('transactions.store') }}" id="transactionForm">
                        @csrf

                        <!-- Customer Selection -->
                        <div class="mb-4">
                            <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Pelanggan <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="customer_id" 
                                id="customer_id" 
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('customer_id') border-red-500 @enderror"
                            >
                                <option value="">Pilih Pelanggan</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} - {{ $customer->phone }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Product Selection -->
                        <div class="mb-4">
                            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Produk <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="product_id" 
                                id="product_id" 
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('product_id') border-red-500 @enderror"
                            >
                                <option value="">Pilih Produk</option>
                                @foreach($products as $product)
                                    <option 
                                        value="{{ $product->id }}" 
                                        data-price="{{ $product->price }}"
                                        data-stock="{{ $product->stock }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}
                                    >
                                        {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="mb-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">
                                Jumlah <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                name="quantity" 
                                id="quantity" 
                                min="1"
                                value="{{ old('quantity', 1) }}"
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('quantity') border-red-500 @enderror"
                            >
                            @error('quantity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Transaction Date -->
                        <div class="mb-4">
                            <label for="transaction_date" class="block text-sm font-medium text-gray-700 mb-1">
                                Tanggal Transaksi <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                name="transaction_date" 
                                id="transaction_date" 
                                value="{{ old('transaction_date', date('Y-m-d')) }}"
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('transaction_date') border-red-500 @enderror"
                            >
                            @error('transaction_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Calculation Summary -->
                        <div class="mb-4 p-4 bg-gray-50 rounded-md">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Ringkasan Perhitungan</h3>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span>Total Harga:</span>
                                    <span id="totalPrice" class="font-semibold">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Down Payment -->
                        <div class="mb-4">
                            <label for="down_payment" class="block text-sm font-medium text-gray-700 mb-1">
                                Uang Muka <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                name="down_payment" 
                                id="down_payment" 
                                min="0"
                                step="0.01"
                                value="{{ old('down_payment', 0) }}"
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('down_payment') border-red-500 @enderror"
                            >
                            @error('down_payment')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Installment Period -->
                        <div class="mb-4">
                            <label for="installment_period" class="block text-sm font-medium text-gray-700 mb-1">
                                Tenor Cicilan (Bulan) <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="installment_period" 
                                id="installment_period" 
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('installment_period') border-red-500 @enderror"
                            >
                                <option value="">Pilih Tenor</option>
                                @for($i = 1; $i <= 36; $i++)
                                    <option value="{{ $i }}" {{ old('installment_period') == $i ? 'selected' : '' }}>
                                        {{ $i }} Bulan
                                    </option>
                                @endfor
                            </select>
                            @error('installment_period')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Installment Summary -->
                        <div class="mb-6 p-4 bg-blue-50 rounded-md">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Rincian Cicilan</h3>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span>Sisa yang Harus Dibayar:</span>
                                    <span id="remainingAmount" class="font-semibold">Rp 0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Cicilan per Bulan:</span>
                                    <span id="installmentAmount" class="font-semibold text-blue-600">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

    <script>
        // Calculate transaction amounts dynamically
        function calculateAmounts() {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const downPaymentInput = document.getElementById('down_payment');
            const installmentPeriodSelect = document.getElementById('installment_period');

            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = parseFloat(selectedOption.dataset.price || 0);
            const quantity = parseInt(quantityInput.value || 0);
            const downPayment = parseFloat(downPaymentInput.value || 0);
            const installmentPeriod = parseInt(installmentPeriodSelect.value || 1);

            const totalPrice = price * quantity;
            const remainingAmount = totalPrice - downPayment;
            const installmentAmount = remainingAmount / installmentPeriod;

            document.getElementById('totalPrice').textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
            document.getElementById('remainingAmount').textContent = 'Rp ' + remainingAmount.toLocaleString('id-ID');
            document.getElementById('installmentAmount').textContent = 'Rp ' + installmentAmount.toLocaleString('id-ID');
        }

        // Add event listeners
        document.getElementById('product_id').addEventListener('change', calculateAmounts);
        document.getElementById('quantity').addEventListener('input', calculateAmounts);
        document.getElementById('down_payment').addEventListener('input', calculateAmounts);
        document.getElementById('installment_period').addEventListener('change', calculateAmounts);

        // Calculate on page load
        calculateAmounts();
    </script>
</x-app-layout>
