<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Checkout\Session as StripeSession;

new #[Layout('layouts.public')] class extends Component
{
    public $cart;

    protected $listeners = ['cartUpdated' => '$refresh'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $sessionId = session('cart_session_id');

        if (!$sessionId) {
            $this->cart = null;
            return;
        }

        $this->cart = Cart::with('items.product')
            ->where('session_id', $sessionId)
            ->first();
    }

    public function removeItem($itemId)
    {
        CartItem::find($itemId)?->delete();

        $this->dispatch('cartUpdated'); // update header
        $this->loadCart(); // refresh page data
    }

    public function increaseQty($itemId)
    {
        $item = CartItem::find($itemId);
        $item?->increment('quantity');

        $this->dispatch('cartUpdated');
        $this->loadCart();
    }

    public function decreaseQty($itemId)
    {
        $item = CartItem::find($itemId);

        if ($item && $item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $item?->delete();
        }

        $this->dispatch('cartUpdated');
        $this->loadCart();
    }

    public function checkout()
    {
        // 1️⃣ Get the current cart using session
        $sessionId = session('cart_session_id');

        $cart = \App\Models\Cart::with('items.product')
            ->where('session_id', $sessionId)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        // 2️⃣ Create an Order in your DB (status pending)
        $order = Order::create([
            'user_id' => auth()->id(), // nullable if guest checkout
            'total_amount' => $cart->items->sum(fn($i) => $i->product->price * $i->quantity),
            'status' => 'pending',
        ]);

        // 3️⃣ Save each cart item as order item
        foreach ($cart->items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ]);
        }

        // 4️⃣ Configure Stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $lineItems = [];

        foreach ($cart->items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'php',
                    'product_data' => [
                        'name' => $item->product->name,
                    ],
                    'unit_amount' => $item->product->price, // price in centavos
                ],
                'quantity' => $item->quantity,
            ];
        }

        // 5️⃣ Create Stripe Checkout Session
        $checkoutSession = StripeSession::create([
            'payment_method_types' => ['card'], // you can add more later
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('carts.index'),
        ]);

        // 6️⃣ Save the Stripe session ID in order
        $order->update([
            'stripe_session_id' => $checkoutSession->id,
        ]);

        // 7️⃣ Redirect user to Stripe checkout page
        return redirect($checkoutSession->url);
    }
};
?>

<div>
    <h1 class="text-2xl font-bold mb-4">Your Cart</h1>

    @if(!$cart || $cart->items->isEmpty())
        <p class="text-gray-600">Your cart is empty.</p>
    @else
        <div class="space-y-4">
            @foreach($cart->items as $item)
                <div class="flex justify-between items-center border p-4 rounded">

                    <div>
                        <h2 class="font-bold">{{ $item->product->name }}</h2>
                        <p class="text-gray-600">
                            ₱{{ number_format($item->product->price / 100, 2) }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button wire:click="decreaseQty({{ $item->id }})"
                                class="px-2 bg-gray-300 rounded">-</button>

                        <span>{{ $item->quantity }}</span>

                        <button wire:click="increaseQty({{ $item->id }})"
                                class="px-2 bg-gray-300 rounded">+</button>
                    </div>

                    <div class="text-right">
                        <p class="font-semibold">
                            ₱{{ number_format(($item->product->price * $item->quantity) / 100, 2) }}
                        </p>

                        <button wire:click="removeItem({{ $item->id }})"
                                class="text-red-500 text-sm">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Total -->
        <div class="mt-6 text-right">
            <h2 class="text-xl font-bold">
                Total:
                ₱{{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity) / 100, 2) }}
            </h2>

            <button wire:click="checkout"
                class="mt-4 px-6 py-2 bg-green-500 text-white rounded">
                Checkout
            </button>
        </div>
    @endif
</div>
