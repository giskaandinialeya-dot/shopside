@props(['name', 'title' => 'Konfirmasi', 'message' => 'Apakah Anda yakin?', 'confirmText' => 'Ya', 'cancelText' => 'Batal'])

<x-modal :name="$name" focusable>
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">
            {{ $title }}
        </h2>

        <p class="mt-4 text-sm text-gray-600">
            {{ $message }}
        </p>

        <div class="mt-6 flex justify-end space-x-3">
            <x-secondary-button x-on:click="$dispatch('close-modal', '{{ $name }}')">
                {{ $cancelText }}
            </x-secondary-button>

            {{ $slot }}
        </div>
    </div>
</x-modal>
