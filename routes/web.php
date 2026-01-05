<?php

use Illuminate\Support\Facades\Route;

// subscribe route
Route::post('/subscribe', 'App\\Http\\Controllers\\Main\\SubscriberController@store')->name('subscribe');

// main routes
Route::name('main.')
    ->namespace('App\\Http\\Controllers\\Main')
    ->middleware('user')
    ->group(function () {
        Route::get('/', 'HomeController@index')->name('home.index');
        Route::get('/about-us', 'AboutController@index')->name('about.index');
        Route::get('/contact-us', 'ContactController@index')->name('contact.index');

        Route::get('/product', 'ProductController@index')->name('product.index');
        Route::get('/product/{id}', 'ProductController@detail')->name('product.detail');

        Route::get('/category', 'CategoryController@index')->name('category.index');
        Route::get('/category/{id}', 'CategoryController@detail')->name('category.detail');
    });


// legal routes
Route::prefix('legal')
    ->name('legal.')
    ->namespace('App\\Http\\Controllers\\Legal')
    ->middleware('user')
    ->group(function () {
        Route::get('/faq', 'FaqController@index')->name('faq.index');
        Route::get('/terms', 'TermsController@index')->name('terms.index');
        Route::get('/privacy', 'PolicyController@index')->name('privacy.index');
    });



// item routes
Route::prefix('item')
    ->name('item.')
    ->namespace('App\\Http\\Controllers\\Item')
    ->middleware('auth')
    ->group(function () {

        Route::post('/cart', 'CartController@add')->name('cart.add');
        Route::get('/cart', 'CartController@index')->name('cart.index');
        Route::post('/cart/clear', 'CartController@clear')->name('cart.clear');
        Route::put('/cart/{cartItem}', 'CartController@update')->name('cart.update');
        Route::delete('/cart/{cartItem}', 'CartController@remove')->name('cart.remove');

        Route::get('/order', 'OrderController@index')->name('order.index');
        Route::get('/order/{order}', 'OrderController@detail')->name('order.detail');

        Route::post('/favorite', 'FavoriteController@add')->name('favorite.add');
        Route::get('/favorite', 'FavoriteController@index')->name('favorite.index');
        Route::post('/favorite/clear', 'FavoriteController@clear')->name('favorite.clear');
        Route::delete('/favorite/{favorite}', 'FavoriteController@remove')->name('favorite.remove');

        Route::get('/checkout', 'CheckoutController@index')->name('checkout.index');
        Route::post('/checkout', 'CheckoutController@store')->name('checkout.store');
    });

// review routes
Route::prefix('review')
    ->name('review.')
    ->namespace('App\\Http\\Controllers')
    ->middleware('auth')
    ->group(function () {
        Route::get('/my-reviews', 'ReviewController@index')->name('my-reviews.index');
        Route::get('/my-reviews/{review}', 'ReviewController@show')->name('my-reviews.show');

        Route::get('/order/{order}/item/{orderItem}/create', 'ReviewController@create')->name('create');
        Route::post('/order/{order}/item/{orderItem}', 'ReviewController@store')->name('store');

        Route::get('/order/{order}/item/{orderItem}/edit/{review}', 'ReviewController@edit')->name('edit');
        Route::put('/order/{order}/item/{orderItem}/edit/{review}', 'ReviewController@update')->name('update');
    });


// auth routes
Route::prefix('auth')
    ->name('auth.')
    ->namespace('App\\Http\\Controllers\\Auth')
    ->group(function () {
        Route::middleware('auth')->group(function () {
            Route::post('/signout', 'SignOutController@post')->name('signout');
        });

        Route::middleware('guest')->group(function () {
            Route::post('/signin', 'SignInController@post');
            Route::get('/signin', 'SignInController@get')->name('signin');

            Route::post('/signup', 'SignUpController@post');
            Route::get('/signup', 'SignUpController@get')->name('signup');
        });
    });

// admin routes
Route::prefix('admin')
    ->name('admin.')
    ->namespace('App\\Http\\Controllers\\Dash')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::redirect('/', '/admin/overview');

        Route::resource('/order', 'OrderController');
        Route::post('/order/{order}/initiate-pickup', 'OrderController@initiatePickup')->name('order.initiate-pickup');
        Route::get('/order/{order}/tracking-info', 'OrderController@getTrackingInfo')->name('order.tracking-info');
        Route::resource('/overview', 'HomeController');

        Route::resource('/category', 'CategoryController');
        Route::resource('/product', 'ProductController');
        Route::resource('/users', 'UsersController');
        Route::resource('/settings', 'SettingController');
        Route::resource('/legal', 'LegalController');

        // Custom route for admin users detail
        Route::get('/users/detail', 'UsersController@detail')->name('users.detail');
    });

// user profile routes
Route::prefix('profile')
    ->name('profile.')
    ->namespace('App\\Http\\Controllers\\User')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', 'ProfileController@overview')->name('overview');
        Route::get('/edit', 'ProfileController@editProfile')->name('edit');
        Route::put('/update', 'ProfileController@updateProfile')->name('update');

        Route::get('/change-password', 'PasswordController@index')->name('password.index');
        Route::put('/change-password', 'PasswordController@update')->name('password.update');

        Route::get('/addresses', 'AddressController@index')->name('addresses.index');
        Route::get('/addresses/create', 'AddressController@create')->name('addresses.create');
        Route::post('/addresses', 'AddressController@store')->name('addresses.store');
        Route::get('/addresses/{address}/edit', 'AddressController@edit')->name('addresses.edit');
        Route::put('/addresses/{address}', 'AddressController@update')->name('addresses.update');
        Route::delete('/addresses/{address}', 'AddressController@destroy')->name('addresses.destroy');
    });
