<?php
//php artisan make:observer ProductObserver --model=Models\Product
//регистрируем в AppServiceProvider(Sku::observe(ProductObserver::class))
namespace App\Observers;

use App\Models\Product;
use App\Models\Sku;
use App\Models\Subscription;

class ProductObserver
{
    public function updating(Sku $sku){

     $oldCount = $sku->getOriginal('count');


     if($oldCount == 0 && $sku->count > 0){
    
        Subscription::sendEmailsBySubscription($sku);
     }
    
    }
}
