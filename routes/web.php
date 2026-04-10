<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripeWebhookController;

Route::livewire('/', 'pages::welcome')->name('home');
Route::livewire('/carts', 'pages::carts.index')->name('carts.index');

Route::get('/checkout/success', function () {
    return view('checkout-success');
})->name('checkout.success');

Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

});

require __DIR__.'/settings.php';
