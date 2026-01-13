<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CheckoutController;

Route::get('/{page?}', function ($page = null) {
    return redirect()->route('backend.dashboard.index');
})->where('page', 'home|index');


//Route for Checkout
Route::controller(CheckoutController::class)->group(function () {
    Route::get('/order/success', 'success')->name('order.success');
    Route::get('/order/cancel', 'cancel')->name('order.cancel');
});


require_once __DIR__ .'/auth.php';


