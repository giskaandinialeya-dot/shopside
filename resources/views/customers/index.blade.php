<x-app-layout>
    <x-slot name="title">Daftar Pelanggan - {{ config('app.name') }}</x-slot>
    
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('Daftar Pelanggan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('customers.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Tambah Pelanggan
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Flash Messages -->
    @if (session('success'))
        <x-alert type="success" class="mb-4">
            {{ session('success') }}
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert type="error" class="mb-4">
            {{ session('error') }}
        </x-alert>
    @endif

    <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('customers.index') }}" class="mb-6">
                        <div class="flex flex-col sm:flex-row gap-4 sm:w-auto">
                            <div class="sm:flex-1 sm:max-w-md">
                                <input 
                                    type="text" 
                                    name="search" 
                                    value="{{ request('search') }}"
                                    placeholder="Cari berdasarkan nama atau nomor telepon..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>
                            <div class="flex gap-2">
                                <x-primary-button type="submit">
                                    Cari
                                </x-primary-button>
                                @if(request('search'))
                                    <x-secondary-button onclick="window.location='{{ route('customers.index') }}'">
                                        Reset
                                    </x-secondary-button>
                                @endif
                            </div>
                        </div>
                    </form>                    

                    <!-- Customers Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Alamat
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Telepon
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total Hutang
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($customers as $customer)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $customer->name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">
                                                {{ Str::limit($customer->address, 50) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $customer->phone }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">
                                                Rp {{ number_format($customer->total_debt, 0, ',', '.') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <x-action-dropdown>
                                                <x-action-dropdown-link :href="route('customers.show', $customer)" color="blue">
                                                    Detail
                                                </x-action-dropdown-link>
                                                <x-action-dropdown-link :href="route('customers.edit', $customer)" color="yellow">
                                                    Edit
                                                </x-action-dropdown-link>
                                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" x-data>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" @click="$dispatch('open-modal', 'confirm-delete-{{ $customer->id }}')" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                        Hapus
                                                    </button>
                                                    
                                                    <x-confirm-modal 
                                                        name="confirm-delete-{{ $customer->id }}"
                                                        title="Konfirmasi Hapus"
                                                        message="Apakah Anda yakin ingin menghapus pelanggan {{ $customer->name }}? Tindakan ini tidak dapat dibatalkan.">
                                                        <x-danger-button type="submit">
                                                            Hapus
                                                        </x-danger-button>
                                                    </x-confirm-modal>
                                                </form>
                                            </x-action-dropdown>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                            @if(request('search'))
                                                Tidak ada pelanggan yang ditemukan dengan kata kunci "{{ request('search') }}".
                                            @else
                                                Belum ada data pelanggan. <a href="{{ route('customers.create') }}" class="text-blue-600 hover:text-blue-900">Tambah pelanggan pertama</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($customers->hasPages())
                        <div class="mt-6">
                            {{ $customers->links() }}
                        </div>
                    @endif
                </div>
            </div
</x-app-layout>
