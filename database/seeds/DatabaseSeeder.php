<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    // php artisan db:seed
    //php artisan db:seed --class=CategoriesTableSeeder
    //php artisan migrate:fresh --seed
    public function run()
    {
        $this->call(UsersTableSeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(ContentSeeder::class);
        $this->call(SliderTableSeeder::class);
    }
}   
