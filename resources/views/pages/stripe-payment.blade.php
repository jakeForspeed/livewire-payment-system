<?php

use Livewire\Component;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Livewire\Attributes\Layout;

new #[Layout('layouts.public')] class extends Component
{
    public $paymentSuccess = false;
    public $errorMessage = null;

    protected $listeners = ['processPayment' => 'handlePayment'];

    public function render()
    {
        return view('pages.stripe-payment');
    }

    public function handlePayment($paymentMethodId)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => 5000, // $50.00 in cents
                'currency' => 'usd',
                'payment_method' => $paymentMethodId,
                'confirmation_method' => 'manual',
                'confirm' => true,
            ]);

            if ($paymentIntent->status === 'succeeded') {
                $this->paymentSuccess = true;
                $this->errorMessage = null;
            } else {
                $this->paymentSuccess = false;
                $this->errorMessage = 'Payment failed with status: ' . $paymentIntent->status;
            }
        } catch (\Exception $e) {
            $this->paymentSuccess = false;
            $this->errorMessage = $e->getMessage();
        }
    }
};
?>

<div>
    @if ($paymentSuccess)
        <div style="color: green; font-weight: bold;">Payment successful! Thank you.</div>
    @else
        <form id="payment-form" wire:ignore>
            <div id="card-element" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;"></div>
            <div id="card-errors" role="alert" style="color: red; margin-top: 10px;"></div>
            <button type="submit" style="margin-top: 15px;">Pay $50.00</button>
        </form>

        @if ($errorMessage)
            <div style="color: red; margin-top: 10px;">{{ $errorMessage }}</div>
        @endif
    @endif
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    document.addEventListener('livewire:load', function () {
        const stripe = Stripe('{{ env('STRIPE_KEY') }}');
        const elements = stripe.elements();
        const card = elements.create('card');
        card.mount('#card-element');

        card.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            displayError.textContent = event.error ? event.error.message : '';
        });

        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            const {paymentMethod, error} = await stripe.createPaymentMethod({
                type: 'card',
                card: card,
            });

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
                return;
            }

            @this.call('processPayment', paymentMethod.id);
        });
    });
</script>
