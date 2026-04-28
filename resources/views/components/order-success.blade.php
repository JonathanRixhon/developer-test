<section class="order-success">
    <h2 class="order-success__title">Your Order has been made</h2>
    <p class="order-success__info">An email will be sent to <i>{{ $order->email }}</i></p>
    <dl class="order-success__summary">
        <dt class="order-success__def-title">Before discount</dt>
        <dd class="order-success__def-data">{{ $order->original_price }}</dd>

        <dt class="order-success__def-title">Total Price</dt>
        <dd class="order-success__def-data">{{ $order->total }}</dd>
    </dl>

    <a href="{{ route('home') }}" class="button order-success__back">Back to homepage</a>
</section>
