@aware(['id' => Str::uuid(), 'checked' => false])

<p class="field field--number">
    <input class="field__input" type="number" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}" />
    <label for="{{ $id }}" class="field__label">{{ $slot }}</label>
</p>
