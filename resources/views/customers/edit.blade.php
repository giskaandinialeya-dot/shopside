<x-app-layout>
    <x-slot name="title">Edit Pelanggan - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Edit Pelanggan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('customers.show', $customer) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('customers.update', $customer) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Nama')" />
                            <span class="text-red-500">*</span>
                            <x-text-input 
                                id="name" 
                                class="block mt-1 w-full" 
                                type="text" 
                                name="name" 
                                :value="old('name', $customer->name)" 
                                required 
                                autofocus 
                                placeholder="Masukkan nama pelanggan"
                            />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <x-input-label for="address" :value="__('Alamat')" />
                            <span class="text-red-500">*</span>
                            <textarea 
                                id="address" 
                                name="address" 
                                rows="3"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                                placeholder="Masukkan alamat lengkap pelanggan"
                            >{{ old('address', $customer->address) }}</textarea>
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <x-input-label for="phone" :value="__('Nomor Telepon')" />
                            <span class="text-red-500">*</span>
                            <x-text-input 
                                id="phone" 
                                class="block mt-1 w-full" 
                                type="text" 
                                name="phone" 
                                :value="old('phone', $customer->phone)" 
                                required 
                                placeholder="Contoh: 081234567890"
                            />
                            <p class="mt-1 text-sm text-gray-500">Format: 10-15 digit angka</p>
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <!-- ID Card Number -->
                        <div class="mb-4">
                            <x-input-label for="id_card_number" :value="__('Nomor KTP')" />
                            <x-text-input 
                                id="id_card_number" 
                                class="block mt-1 w-full" 
                                type="text" 
                                name="id_card_number" 
                                :value="old('id_card_number', $customer->id_card_number)" 
                                placeholder="Masukkan nomor KTP (opsional)"
                            />
                            <x-input-error :messages="$errors->get('id_card_number')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <x-input-label for="notes" :value="__('Catatan')" />
                            <textarea 
                                id="notes" 
                                name="notes" 
                                rows="3"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Catatan tambahan (opsional)"
                            >{{ old('notes', $customer->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('customers.show', $customer) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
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
