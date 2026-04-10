<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Str;

new class extends Component
{
    protected $listeners = ['cartUpdated' => '$refresh'];

    public function getCountProperty()
    {
        $sessionId = session('cart_session_id');

        if (!$sessionId) return 0;

        $cart = Cart::where('session_id', $sessionId)->first();

        if (!$cart) return 0;

        return $cart->items()->sum('quantity');
    }

    public function render()
    {
        return view('components.cart-count');
    }
};
?>

<span class="ml-2 px-2 py-1 border border-gray-300 rounded-lg">
    Cart({{ $this->count }})
</span>
