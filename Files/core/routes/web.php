<?php

use Illuminate\Support\Facades\Route;

Route::get('/clear', function () {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
});


Route::get('cron', 'CronController@cron')->name('cron');

// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->name('ticket.')->group(function () {
    Route::get('/', 'supportTicket')->name('index');
    Route::get('new', 'openSupportTicket')->name('open');
    Route::post('create', 'storeSupportTicket')->name('store');
    Route::get('view/{ticket}', 'viewTicket')->name('view');
    Route::post('reply/{id}', 'replyTicket')->name('reply');
    Route::post('close/{id}', 'closeTicket')->name('close');
    Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
});

Route::controller('SiteController')->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    // Separate Ecommerce Marketplace Routes
    Route::prefix('marketplace')->name('marketplace.')->group(function () {
        Route::get('/', 'marketplace')->name('home');
        Route::get('/shop/{catId?}', 'marketplaceShop')->name('shop');
        Route::get('/about', 'marketplaceAbout')->name('about');
        Route::get('/blog', 'marketplaceBlog')->name('blog');
        Route::get('/blog/{slug}', 'marketplaceBlogDetails')->name('blog.details');
        Route::get('/faq', 'marketplaceFaq')->name('faq');
        Route::get('/contact', 'marketplaceContact')->name('contact');
        Route::get('/quick-view/{id}', 'quickView')->name('quick.view');
        Route::get('/checkout', 'checkout')->name('checkout');
        Route::post('/checkout/apply-coupon', 'applyCoupon')->name('coupon.apply');
        Route::post('/checkout/place-order', 'placeOrder')->name('order.place');
        Route::get('/order-success/{trx}', 'orderSuccess')->name('order.success');
    });

    Route::get('/products/{catId?}', 'marketplaceShop')->name('products');
    Route::get('/product/{id}/{slug}', 'productDetails')->name('product.details');

    Route::get('/blog', 'blog')->name('blog');
    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');
    Route::get('faq', 'faq')->name('faq');

    Route::post('/check/referral', 'checkUsername')->name('check.referral');
    Route::post('/get/user/position', 'userPosition')->name('get.user.position');

    Route::get('policy/{slug}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->withoutMiddleware('maintenance')->name('placeholder.image');
    Route::get('maintenance-mode', 'maintenance')->withoutMiddleware('maintenance')->name('maintenance');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});
