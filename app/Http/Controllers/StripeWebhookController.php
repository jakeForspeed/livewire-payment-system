<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $event = json_decode($payload);

        // ✅ Handle successful payment
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            $order = Order::where('stripe_session_id', $session->id)->first();

            if ($order) {
                $order->update([
                    'status' => 'paid',
                ]);
            }
        }

        return response()->json(['status' => 'success']);
    }
}
