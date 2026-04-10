<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;


new #[Layout('layouts.public')] class extends Component
{
    public $products = [];

    public function mount()
    {
        $this->products = Product::all(); // load all products
    }

    public function addToCart($productId)
    {
        // Get or create session ID
        $sessionId = session()->get('cart_session_id');

        if (!$sessionId) {
            $sessionId = Str::uuid();
            session()->put('cart_session_id', $sessionId);
        }

        // Find or create cart
        $cart = Cart::firstOrCreate([
            'session_id' => $sessionId,
        ]);

        // Check if product already in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            // Increase quantity
            $cartItem->increment('quantity');
        } else {
            // Add new item
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }

        // ✅ ADD IT HERE (after cart is updated)
        $this->dispatch('cartUpdated');

        // Optional: flash message
        session()->flash('success', 'Product added to cart!');
    }
};
?>

<div class="grid grid-cols-2 gap-4">

    @foreach($products as $product)
        <div class="border p-4 rounded">
            <h2 class="font-bold text-lg">{{ $product->name }}</h2>
            <p class="text-gray-600">{{ $product->description }}</p>
            <p class="font-semibold mt-2">
                ₱{{ number_format($product->price / 100, 2) }}
            </p>

            <button wire:click="addToCart({{ $product->id }})"
                    class="px-4 py-2 bg-blue-500 text-white rounded">
                Add to Cart
            </button>
        </div>
    @endforeach

    @if (session()->has('success'))
        <div class="mb-4 p-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

</div>
