<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\VatController;
use App\Http\Controllers\Web\Backend\DoseController;
use App\Http\Controllers\Web\Backend\SiteController;
use App\Http\Controllers\Web\Backend\AboutUsController;
use App\Http\Controllers\Web\Backend\ProductController;
use App\Http\Controllers\Web\Backend\ProjectController;
use App\Http\Controllers\Web\Backend\ContactUsController;
use App\Http\Controllers\Web\Backend\OrderInfoController;
use App\Http\Controllers\Web\Backend\GetinTouchController;
use App\Http\Controllers\Web\Backend\ResearcherController;
use App\Http\Controllers\Web\Backend\SystemUserController;
use App\Http\Controllers\Web\Backend\DynamicPageController;
use App\Http\Controllers\Web\Backend\BrowseProductController;
use App\Http\Controllers\Web\Backend\PrimePepSynthController;
use App\Http\Controllers\Web\Backend\ContactMessageController;
use App\Http\Controllers\Web\Backend\ProductCategoryController;
use App\Http\Controllers\Web\Backend\PeptidesResearchController;
use App\Http\Controllers\Web\Backend\PrecisionPeptidesController;
use App\Http\Controllers\Web\Backend\ProductDescriptionController;
use App\Http\Controllers\Web\Backend\ScientificInsightsController;
use App\Http\Controllers\Web\Backend\ResearchTypeProductController;
use App\Http\Controllers\Web\Backend\ScientificReferenceController;

Route::group(['as' => 'backend.'], function () {

    require_once __DIR__ . '/queue.php';

    Route::get('/', [SiteController::class, 'index'])->name('dashboard.index');
    Route::resource('project', ProjectController::class)->except(['show']);

    //!Route for F.A.Q
    Route::controller(FaqController::class)->group(function () {
        Route::get('/faq/list', 'index')->name('faq.index');
        Route::get('/faq/create', 'create')->name('faq.create');
        Route::post('/faq/store', 'store')->name('faq.store');
        Route::get('/faq/edit/{id}', 'edit')->name('faq.edit');
        Route::put('/faq/update/{id}', 'update')->name('faq.update');
        Route::get('/faq/show/{id}', 'show')->name('faq.show');
        Route::get('/faq/status/{id}', 'status')->name('faq.status');
        Route::delete('/faq/delete/{id}', 'destroy')->name('faq.destroy');
    });

    Route::post('system-user/status/{id}', [SystemUserController::class, 'status'])
        ->name('system-user.status');

    Route::resource('system-user', SystemUserController::class)
        ->except(['show']);

    require_once __DIR__ . '/settings.php';
});

/**
 * without prefix route
 */

// Routes for Dynamic Page
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('/dynamic', 'index')->name('dynamic.index');
    Route::get('/dynamic/create', 'create')->name('dynamic.create');
    Route::post('/dynamic/store', 'store')->name('dynamic.store');
    Route::get('/dynamic/edit/{id}', 'edit')->name('dynamic.edit');
    Route::get('/dynamic/show/{id}', 'show')->name('dynamic.show');
    Route::post('/dynamic/update/{id}', 'update')->name('dynamic.update');
    Route::get('/dynamic/status/{id}', 'status')->name('dynamic.status');
    Route::delete('/dynamic/delete/{id}', 'destroy')->name('dynamic.destroy');
});

// Routes for About PrimePepSynth
Route::controller(PrimePepSynthController::class)->group(function () {
    Route::get('/prime-pep-synth/edit', 'primePepSynthEdit')->name('prime-pep-synth.edit');
    Route::post('/prime-pep-synth/update/{id}', 'primePepSynthUpdate')->name('prime-pep-synth.update');
});

// Routes for Scientific Reference
Route::controller(ScientificReferenceController::class)->group(function () {
    Route::get('/scientific', 'index')->name('scientific.index');
    Route::get('/scientific/create', 'create')->name('scientific.create');
    Route::get('/scientific/refenence/edit/{id}', 'edit')->name('scientific.refenence.edit');
    Route::post('/scientific/refenence/store', 'store')->name('scientific.store');
    Route::put('/scientific/refenence/update/{id}', 'update')->name('scientific.refenence.update');
    Route::get('/scientific/show/{id}', 'show')->name('scientific.show');
    Route::delete('/scientific/refenence/delete/{id}', 'destroy')->name('scientific.destroy');
    // Header content part
    Route::get('/scientific/edit', 'scientificEdit')->name('scientific.edit');
    Route::post('/scientific/update/{id}', 'scientificUpdate')->name('scientific.update');
});

// Routes for Precision Peptides for Advanced Research
Route::controller(PrecisionPeptidesController::class)->group(function () {
    Route::get('/precision', 'index')->name('precision.index');
    Route::get('/precision/create', 'create')->name('precision.create');
    Route::get('/precision/edit/{id}', 'edit')->name('precision.peptides.edit');
    Route::post('/precision/peptides/store', 'store')->name('precision.store');
    Route::put('/precision/update/{id}', 'update')->name('precision.peptides.update');
    Route::delete('/precision/peptides/delete/{id}', 'destroy')->name('precision.destroy');

    //Header/Side content part
    Route::get('/precision/peptides/edit', 'precisionEdit')->name('precision.edit');
    Route::post('/precision/peptides/update/{id}', 'precisionUpdate')->name('precision.update');
});

// Routes for Researcher
Route::controller(ResearcherController::class)->group(function () {
    Route::get('/researcher', 'index')->name('researcher.index');
    Route::get('/researcher/create', 'create')->name('researcher.create');
    Route::post('/researcher/store', 'store')->name('researcher.store');
    Route::get('/researcher/edit/{id}', 'edit')->name('researcher.edit');
    Route::get('/researcher/show/{id}', 'show')->name('researcher.show');
    Route::put('/researcher/update/{id}', 'update')->name('researcher.update');
    Route::get('/researcher/status/{id}', 'status')->name('researcher.status');
    Route::delete('/researcher/delete/{id}', 'destroy')->name('researcher.destroy');

    //Header content part
    Route::get('/researcher/header/edit', 'researcherEdit')->name('researcher.header.edit');
    Route::post('/researcher/header/update/{id}', 'researcherUpdate')->name('researcher.header.update');
});

// Routes for Browse Product
Route::controller(BrowseProductController::class)->group(function () {
    Route::get('/browse/product/edit', 'browseEdit')->name('browse.edit');
    Route::post('/browse/product/update/{id}', 'browseUpdate')->name('browse.update');
});

// Routes for Product Category
Route::controller(ProductCategoryController::class)->group(function () {
    Route::get('/category', 'index')->name('category.index');
    Route::get('/category/create', 'create')->name('category.create');
    Route::post('/category/store', 'store')->name('category.store');
    Route::get('/category/edit/{id}', 'edit')->name('category.edit');
    Route::put('/category/update/{id}', 'update')->name('category.update');
    Route::get('/category/status/{id}', 'status')->name('category.status');
    Route::delete('/category/delete/{id}', 'destroy')->name('category.destroy');
});

// Routes for Product
Route::controller(ProductController::class)->group(function () {
    Route::get('/product', 'index')->name('product.index');
    Route::get('/product/create', 'create')->name('product.create');
    Route::post('/product/store', 'store')->name('product.store');
    Route::get('/product/edit/{id}', 'edit')->name('product.edit');
    Route::get('/product/show/{id}', 'show')->name('product.show');
    Route::put('/product/update/{id}', 'update')->name('product.update');
    Route::get('/product/status/{id}', 'status')->name('product.status');
    Route::delete('/product/delete/{id}', 'destroy')->name('product.destroy');
});
// Routes for Product Description
Route::controller(ProductDescriptionController::class)->group(function () {
    Route::get('/description', 'index')->name('description.index');
    Route::get('/description/create', 'create')->name('description.create');
    Route::post('/description/store', 'store')->name('description.store');
    Route::get('/description/edit/{id}', 'edit')->name('description.edit');
    Route::get('/description/show/{id}', 'show')->name('description.show');
    Route::put('/description/update/{id}', 'update')->name('description.update');
    Route::get('/description/status/{id}', 'status')->name('description.status');
    Route::delete('/description/delete/{id}', 'destroy')->name('description.destroy');
});

// Routes for Dose (ml)
Route::controller(DoseController::class)->group(function () {
    Route::get('/dose', 'index')->name('dose.index');
    Route::get('/dose/create', 'create')->name('dose.create');
    Route::post('/dose/store', 'store')->name('dose.store');
    Route::get('/dose/edit/{id}', 'edit')->name('dose.edit');
    Route::get('/dose/show/{id}', 'show')->name('dose.show');
    Route::put('/dose/update/{id}', 'update')->name('dose.update');
    Route::get('/dose/status/{id}', 'status')->name('dose.status');
    Route::delete('/dose/delete/{id}', 'destroy')->name('dose.destroy');
});

// Routes for Peptides Research
Route::controller(PeptidesResearchController::class)->group(function () {
    Route::get('/peptides/research', 'index')->name('peptides.index');
    Route::get('/peptides/research/create', 'create')->name('peptides.create');
    Route::post('/peptides/research/store', 'store')->name('peptides.store');
    Route::get('/peptides/research/edit/{id}', 'edit')->name('peptides.edit');
    Route::get('/peptides/research/show/{id}', 'show')->name('peptides.show');
    Route::put('/peptides/research/update/{id}', 'update')->name('peptides.update');
    Route::get('/peptides/research/status/{id}', 'status')->name('peptides.status');
    Route::delete('/peptides/research/delete/{id}', 'destroy')->name('peptides.destroy');

    //Header content part
    Route::get('/peptides/research/header/edit', 'rpeptidesEdit')->name('peptides.header.edit');
    Route::post('/peptides/research/header/update/{id}', 'peptidesUpdate')->name('peptides.header.update');
});

// Routes for scientific Insights
Route::controller(ScientificInsightsController::class)->group(function () {
    Route::get('/insights/scientific', 'index')->name('insights.index');
    Route::get('/insights/scientific/create', 'create')->name('insights.create');
    Route::post('/insights/scientific/store', 'store')->name('insights.store');
    Route::get('/insights/scientific/edit/{id}', 'edit')->name('insights.edit');
    Route::get('/insights/scientific/show/{id}', 'show')->name('insights.show');
    Route::put('/insights/scientific/update/{id}', 'update')->name('insights.update');
    Route::get('/insights/scientific/status/{id}', 'status')->name('insights.status');
    Route::delete('/insights/scientific/delete/{id}', 'destroy')->name('insights.destroy');

    //Header content part
    Route::get('/insights/scientific/header/edit', 'insightsEdit')->name('insights.header.edit');
    Route::post('/insights/scientific/header/update/{id}', 'insightsUpdate')->name('insights.header.update');
});

// Routes for get in touch
Route::controller(GetinTouchController::class)->group(function () {
    Route::get('/get-touch/edit', 'getTouchEdit')->name('get-touch.edit');
    Route::post('/get-touch/update/{id}', 'getTouchUpdate')->name('get-touch.update');
});

// Routes for contact us page content
Route::controller(ContactUsController::class)->group(function () {
    Route::get('/contact-us', 'index')->name('contact-us.index');
    Route::get('/contact-us/create', 'create')->name('contact-us.create');
    Route::post('/contact-us/store', 'store')->name('contact-us.store');
    Route::get('/contact-us/edit/{id}', 'edit')->name('contact-us.edit');
    Route::get('/contact-us/show/{id}', 'show')->name('contact-us.show');
    Route::put('/contact-us/update/{id}', 'update')->name('contact-us.update');
    Route::get('/contact-us/status/{id}', 'status')->name('contact-us.status');
    Route::delete('/contact-us/delete/{id}', 'destroy')->name('contact-us.destroy');

    //Header content part
    Route::get('/contact-us/header/edit', 'contactUsEdit')->name('contact-us.header.edit');
    Route::post('/contact-us/header/update/{id}', 'contactUsUpdate')->name('contact-us.header.update');
});

// Route for Contact us message
Route::controller(ContactMessageController::class)->group(function () {
    Route::get('/contact-message', 'index')->name('contact-message.index');
    Route::post('/contact-message/store', 'store')->name('contact-message.store');
    Route::get('/contact-message/show/{id}', 'show')->name('contact-message.show');
    Route::delete('/contact-message/delete/{id}', 'destroy')->name('contact-message.destroy');
});

// Route for order data
Route::controller(OrderInfoController::class)->group(function () {
    Route::get('/order-info', 'index')->name('order-info.index');
    Route::get('/order-info/show/{id}', 'show')->name('order-info.show');
});

// Route for vat data
Route::controller(VatController::class)->group(function () {
    Route::get('/vat', 'index')->name('vat.index');
    Route::put('admin/vat/{id}', 'update')->name('vat.update');
});

// Route for About us
Route::controller(AboutUsController::class)->group(function () {
    Route::get('/about-us/edit', 'edit')->name('about-us.edit');
    Route::put('/about-us/update/{id}', 'update')->name('about-us.update');
});


// Routes for research type Product
Route::controller(ResearchTypeProductController::class)->group(function () {
    Route::get('/research-type', 'index')->name('research-type.index');
    Route::get('/research-type/create', 'create')->name('research-type.create');
    Route::post('/research-type/store', 'store')->name('research-type.store');
    Route::get('/research-type/edit/{id}', 'edit')->name('research-type.edit');
    Route::put('/research-type/update/{id}', 'update')->name('research-type.update');
    Route::delete('/research-type/delete/{id}', 'destroy')->name('research-type.destroy');
});


