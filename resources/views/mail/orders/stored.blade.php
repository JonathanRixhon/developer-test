<x-mail::message>
# Order stored

## Your Order has been made
A mail will be sent to {{ $order->email }}
 
- Before discount: {{ $order->original_price }}€
- Total Price: {{ $order->total }}€
</x-mail::message>
