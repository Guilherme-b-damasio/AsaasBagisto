<?php

use Illuminate\Support\Facades\Route;
use Webkul\Asaas\Http\Controllers\CheckoutController;
use Webkul\Asaas\Http\Controllers\WebhookController;

Route::post('/asaas/webhook', [WebhookController::class, 'handle'])->name('asaas.webhook');

Route::prefix('asaas')->group(function () {
    Route::get('redirect', [CheckoutController::class, 'redirect'])->name('asaas.checkout.redirect');
    Route::get('smart-button', [CheckoutController::class, 'smartButton'])->name('asaas.checkout.smart-button');
    Route::get('cancel', [CheckoutController::class, 'cancel'])->name('asaas.checkout.cancel');
    Route::get('success', [CheckoutController::class, 'success'])->name('asaas.checkout.success');
    Route::post('ipn', [CheckoutController::class, 'ipn'])->name('asaas.checkout.ipn');
});
