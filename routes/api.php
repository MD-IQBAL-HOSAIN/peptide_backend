<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CmsControllerApi;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\FcmTokenController;
use App\Http\Controllers\API\ProductsController;
use App\Http\Controllers\API\AddToCartController;
use App\Http\Controllers\API\ContactUsController;
use App\Http\Controllers\API\AboutUsControllerAPI;
use App\Http\Controllers\API\DeviceInfoController;
use App\Http\Controllers\API\NewsletterController;
use App\Http\Controllers\API\DynamicPageController;
use App\Http\Controllers\API\SocialLoginController;
use App\Http\Controllers\API\ShippingInfoController;

/*
|--------------------------------------------------------------------------
| without jwt api middleware
|--------------------------------------------------------------------------
|
*/

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/password/forgot', 'forgotPassword');
    Route::post('/password/reset', 'resetPassword');
    Route::post('/password/resend-otp', 'resendOtp');
    Route::post('/password/verify-otp', 'verifyOtp');
});

//Continue with google and facebook login
Route::controller(SocialLoginController::class)->group(function () {
    Route::post('/social/login', 'socialLogin');
    Route::post('/guest/login', 'guestLogin');
});

// Routes for Dynamic Page
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('dynamic-page', 'index');
    Route::get('faq-list', 'faq');
});

// Routes for ALL CMS API
Route::controller(CmsControllerApi::class)->group(function () {
    Route::get('precition-peptide', 'index');
    Route::get('prime_pep_synth', 'primePepSynth');
    Route::get('scientific-reference', 'scientificReference');
    Route::get('trusted-researcher', 'trustedResearcher');
    Route::get('browse-product', 'browseProduct');
    Route::get('scientific-citation', 'scientificCitation');
    Route::get('scientific-insights', 'scientificInsights');
    Route::get('get-in-touch', 'getInTouch');
    Route::get('contact/us', 'contactUs');
    Route::get('research/product', 'researchProduct');
    Route::get('latest/product', 'latestProduct');
});

// Routes for products
Route::controller(ProductsController::class)->group(function () {
    Route::get('products', 'index');
    Route::get('product/{id}', 'show');
    Route::get('category/list', 'categoryList');
    //without category, image and other datas
    Route::get('products/lists', 'productLists');
    Route::get('products/search', 'searchProducts');

    //top header search box API
    Route::get('products/top/search', 'topSearchProducts');
});

// Routes for COntact us form
Route::controller(ContactUsController::class)->group(function () {
    Route::post('contact-us/form', 'store');
});

// Routes for logo, header and footer information
Route::controller(DeviceInfoController::class)->group(function () {
    Route::get('app-info', 'appInfo');
});

// Routes for Newsletter us form
Route::controller(NewsletterController::class)->group(function () {
    Route::post('subscribe', 'store');
});

// Routes for About us form
Route::controller(AboutUsControllerAPI::class)->group(function () {
    Route::get('about/us/cms', 'index');
});

//Route for Product cart
/* Route::controller(AddToCartController::class)->group(function () {
    Route::post('cart/qty/plus', 'qtyPlus');
    Route::post('cart/qty/minus', 'qtyMinus');
}); */

/*
|--------------------------------------------------------------------------
| with jwt middlware api
|--------------------------------------------------------------------------
|
*/
// Throttle: max 60 requests per minute
Route::middleware('auth:api', 'throttle:60,1')->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
        Route::post('/profile', 'profile');
        Route::delete('/delete-account', 'deleteAccount');
        Route::post('/profile/update/user', 'ProfileUpdate');
        Route::post('/password/update/user', 'ChangePassword');
        Route::get('/user/profile/get', 'profileRetrieval');
    });

    //Route for Fcm token store
    Route::controller(FcmTokenController::class)->group(function () {
        Route::post('/fcm/token/store', 'store');
        Route::delete('/fcm/token/delete/{id}', 'destroy');
    });

    //Route for Product cart
    Route::controller(AddToCartController::class)->group(function () {
        Route::post('add/to/cart', 'addToCart');
        Route::post('cart/qty/plus', 'qtyPlus');
        Route::post('cart/qty/minus', 'qtyMinus');
        Route::delete('remove/cart/item', 'removeFromCart');
        Route::get('cart/list', 'getCart');
    });

    // Routes for shipping info
    Route::controller(ShippingInfoController::class)->group(function () {
        Route::post('shipping-info', 'store');
    });

    //Route for Checkout
    Route::controller(CheckoutController::class)->group(function () {
        Route::post('/checkout', 'checkout');
    });
});

//no need now. when frontend needed then we will implement it
require_once __DIR__ . '/frontend/dashboard.php';
require_once __DIR__ . '/frontend/payments.php';
