<form action="{{ route('order.store') }}" method="POST" class="order-form">
    <h2 class="order-form__title">Order your products here</h2> 
    
    @guest
        <x-field.input type="email" name="email" value="{{ old('email') }}">Email</x-field.input>
    @endguest
    
    <fieldset class="order-form__fieldset">
        <legend class="order-form__subtitle">Product list</legend>
        
        @error('items')
            <small class="field__error">{{ $message }}</small>
        @enderror

        @foreach ($products as $product)
            <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}" />
            <x-field.number
                min="0"
                error-key="items.{{ $product->id }}.qty"
                value="{{ old('items.' . $product->id . '.qty') }}"
                name="items[{{ $product->id }}][qty]"
            >
                {{ $product->name }} {{ $product->price }}€
            </x-field.number>
        @endforeach
    </fieldset>

    @csrf

    <button class="button" type="submit">Order!</button>
</form>
