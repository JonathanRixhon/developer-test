@aware([
    'value' => null,
    'id' => Str::uuid()
])

<p class="field field--{{ $type }}">
    <input class="field__input" type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}" />
    <label for="{{ $id }}" class="field__label">{{ $slot }}</label>
    
    @error($name)
        <small class="field__error">{{ $message }}</small>
    @enderror
</p>
