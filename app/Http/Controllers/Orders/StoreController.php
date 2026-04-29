<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Mail\OrderStored;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class StoreController extends Controller
{
    public Collection $products;

    public array $items;

    /**
     * Handle the incoming request.
     */
    public function __invoke(OrderRequest $request)
    {
        $this->products = $this->getProducts($request);
        $this->items = $this->getFormatedItems($request);
        $total = $this->getTotal();

        $order = new Order([
            'customer_id' => Auth::user()?->id,
            'email' => Auth::check() ? null : $request->email,
            'original_price' => $total,
            'total' => $total,
        ]);

        $order->applyDiscounts()->save();

        $this->sendMail($order);

        return redirect()->route('order.success', ['order' => $order]);
    }

    protected function getProducts(OrderRequest $request): Collection
    {
        return Product::whereIn('id', array_column($request->items, 'product_id'))->get();
    }

    protected function getFormatedItems(OrderRequest $request): array
    {
        return array_map(function (array $item) {
            $item['product'] = $this->products->find($item['product_id']);

            return $item;
        }, $request->items);
    }

    protected function getTotal(): float
    {
        return array_reduce(
            $this->items,
            function (float $total, array $item) {
                $total += $item['product']->price * $item['qty'];

                return $total;
            }, 0);
    }

    protected function sendMail(Order $order): void
    {
        $contact = new OrderStored($order);
        Mail::to($order->email)->queue($contact);
    }
}
