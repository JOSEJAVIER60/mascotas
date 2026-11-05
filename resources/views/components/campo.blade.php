@props(['name', 'label', 'type' => 'text', 'options' => null])
<div class="mb-4">
    <x-input-label :for="$name" :value="$label" />
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" class="block w-full border-gray-300 rounded-md">{{ old($name) }}</textarea>
    @elseif ($options)
        <select id="{{ $name }}" name="{{ $name }}" class="block w-full border-gray-300 rounded-md">
            @foreach ($options as $o)<option value="{{ $o }}">{{ $o }}</option>@endforeach
        </select>
    @else
        <x-text-input :id="$name" :name="$name" :type="$type" class="block w-full" :value="old($name)" />
    @endif
    <x-input-error :messages="$errors->get($name)" class="mt-1" />
</div>