<form action="{{ route('home') }}" class="order-form">
    <h2 class="order-form__title">Order your products here</h2>
    
    <x-number name="items[product-name]" value="product" checked="true">Product</x-number>

    @csrf
    
    <button type="submit">Order!</button>
</form>
