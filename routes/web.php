<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

//php artisan route:list --path=admin/properties



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//vendor/laravel/framework/src/illuminate/Routing/Router.php

Auth::routes([
    'reset' => false,
    'confirm' => false,
    'verify' => false,
]);

Route::get('/locale/{locale}', 'MainController@changeLocale')->name('locale');
Route::get('/currency/{currencyCode}', 'MainController@changeCurrency')->name('currency');

Route::middleware(['set_locale'])->group(function () {
    Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login');
    Route::post('/login', 'Auth\LoginController@login');
    Route::get('/register', 'Auth\RegisterController@showRegistrationForm')->name('register');
    Route::post('/register', 'Auth\RegisterController@register');
    Route::get('/logout', 'Auth\LoginController@logout')->name('get-logout');
    Route::post('/logout', 'Auth\LoginController@logout')->name('logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/reset', 'ResetController@reset')->name('reset');
        Route::group([
            'prefix' => 'person',
            'namespace' => 'Person',
            'as' => 'person.',
        ], function () {
            Route::get('/orders', 'OrderController@index')->name('orders.index');
            Route::get('/orders/{order}', 'OrderController@show')->name('orders.show');
        });


        Route::group([
            'namespace' => 'Admin',
            'prefix' => 'admin',
        ], function () {

            Route::group(['middleware' => 'is_admin'], function () {
                Route::get('/orders', 'OrderController@index')->name('home');
                Route::get('/orders/{order}', 'OrderController@show')->name('orders.show');
            });

            Route::resource('categories', 'CategoryController');
            Route::resource('products', 'ProductController');
            Route::resource('products/{product}/skus', 'SkuController');
            Route::resource('properties', 'PropertyController');
            Route::resource('coupons', 'CouponController');
            Route::resource('properties/{property}/property-options', 'PropertyOptionController');
            Route::resource('merchants', 'MerchantController');
            Route::resource('sliders', 'SliderController');
            Route::get('merchants/{merchant}/update_token', 'MerchantController@updateToken')->name('merchants.update_token');
        });
    });

    Route::get('/', 'MainController@index')->name('index');
    Route::get('/categories', 'MainController@categories')->name('categories');
    Route::post('subscription/{sku}', 'MainController@subscribe')->name('subscription');
    Route::post('/question/{sku}', 'MainController@ask')->name('question');

    Route::group(['prefix' => 'basket'], function () {

        Route::post('/add/{sku}', 'BasketController@basketAdd')->name('basket-add');


        Route::group([
            'middleware' => 'basket_not_empty',
        ], function () {
            Route::get('/', 'BasketController@basket')->name('basket');
            Route::get('/place', 'BasketController@basketPlace')->name('basket-place');

            Route::post('/remove/{sku}', 'BasketController@basketRemove')->name('basket-remove');
            Route::post('/confirm', 'BasketController@basketConfirm')->name('basket-confirm');
            Route::post('/coupon', 'BasketController@setCoupon')->name('set-coupon');
        });
    });

    Route::get('/{category}', 'MainController@category')->name('category');
    Route::get('/{category}/{product}/{sku}', 'MainController@sku')->name('sku');
});
