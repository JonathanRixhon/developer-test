<form action="{{ route('order') }}" method="POST" class="order-form">
    <h2 class="order-form__title">Order your products here</h2>

    @guest
        <x-field.input type="text" name="email" value="{{ old('email') }}">Email</x-field.input>
    @endguest

    <x-field.number name="items[product-name]" value="product" checked="true">Product</x-number>

        @csrf

        <button type="submit">Order!</button>
</form>
