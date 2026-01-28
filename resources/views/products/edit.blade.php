<x-app-layout>
    <x-slot name="title">Edit Produk - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Edit Produk') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('products.show', $product) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Nama Produk')" />
                            <span class="text-red-500">*</span>
                            <x-text-input 
                                id="name" 
                                class="block mt-1 w-full" 
                                type="text" 
                                name="name" 
                                :value="old('name', $product->name)" 
                                required 
                                autofocus 
                                placeholder="Masukkan nama produk"
                            />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Deskripsi')" />
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="3"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Masukkan deskripsi produk (opsional)"
                            >{{ old('description', $product->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <x-input-label for="price" :value="__('Harga')" />
                            <span class="text-red-500">*</span>
                            <div class="flex items-center mt-1">
                                <span class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-r-0 border-gray-300 rounded-l-md">
                                    Rp
                                </span>
                                <x-text-input 
                                    id="price" 
                                    class="rounded-l-none flex-1" 
                                    type="number" 
                                    name="price" 
                                    :value="old('price', $product->price)" 
                                    required 
                                    min="0"
                                    step="0.01"
                                    placeholder="0"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <!-- Stock -->
                        <div class="mb-6">
                            <x-input-label for="stock" :value="__('Stok')" />
                            <span class="text-red-500">*</span>
                            <x-text-input 
                                id="stock" 
                                class="block mt-1 w-full" 
                                type="number" 
                                name="stock" 
                                :value="old('stock', $product->stock)" 
                                required 
                                min="0"
                                placeholder="0"
                            />
                            <p class="mt-1 text-sm text-gray-500">Jumlah unit produk yang tersedia</p>
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('products.show', $product) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Perbarui') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
</x-app-layout>
