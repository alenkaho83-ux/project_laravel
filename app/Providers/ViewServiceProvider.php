<?php
namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\CurrencyConversion;
// php artisan make:provider ViewServiceProvider
//регистрируем в config/app.php
class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
       View::composer(['layouts.master','categories'], 'App\ViewComposers\CategoriesComposer');
       View::composer(['layouts.master','auth.coupons.form'], 'App\ViewComposers\CurrenciesComposer');
       View::composer(['layouts.master'], 'App\ViewComposers\BestProductsComposer');

       View::composer('*', function($view){
        $currencySymbol=CurrencyConversion::getCurrencySymbol();
        $view->with('currencySymbol', $currencySymbol);
       });
    
    
    }
}
