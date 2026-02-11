<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ShopifyWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('shopify')->group(function () {
    Route::post('/webhooks/{topic}/{action}', [ShopifyWebhookController::class, 'handle'])
        ->name('shopify.webhooks');
});
