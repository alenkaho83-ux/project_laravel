<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      //в production truncate нельзя использовать

        DB::table('currencies')->truncate();

        DB::table('currencies')->insert([
            [
              'code' => 'UAH',  
              'symbol' => '₴',  
              'is_main' => 1,  
              'rate' => 1,
            
            ],
            [
              'code' => 'USD',  
              'symbol' => '$',  
              'is_main' => 0,  
              'rate' => 0, 
           
            ],
            [
              'code' => 'EUR',  
              'symbol' => '€',  
              'is_main' => 0,  
              'rate' => 0,  
         
            ],
        ]);
    }
}
