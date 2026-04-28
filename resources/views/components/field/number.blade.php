@aware(['id' => Str::uuid(), 'value' => null])

<p class="field field--number">
    <input
        class="field__input"
        type="number"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $value }}"
        {{ is_null($max) ? '' : "max=$max" }}
        {{ is_null($min) ? '' : "min=$min" }} 
    />
    <label class="field__label" for="{{ $id }}" class="field__label">{{ $slot }}</label>

    @error($errorKey)
        <small class="field__error">{{ $message }}</small>
    @enderror
</p>
