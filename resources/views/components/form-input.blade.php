@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false, 'disabled' => false])

<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    <x-input-label :for="$name" :value="$label" />
    @if($required)
        <span class="text-red-500 ml-1">*</span>
    @endif
    
    @if($type === 'textarea')
        <textarea 
            id="{{ $name }}" 
            name="{{ $name }}" 
            rows="4"
            @disabled($disabled)
            class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
        >{{ old($name, $value) }}</textarea>
    @else
        <input 
            type="{{ $type }}" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            value="{{ old($name, $value) }}"
            @disabled($disabled)
            class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
        />
    @endif
    
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
