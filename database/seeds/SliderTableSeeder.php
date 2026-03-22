<?php
// php artisan make:seeder SliderTableSeeder
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SliderTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sliders')->insert([
        [ 
          'name' =>'Широкий асортимент',
          'name_en' =>'Wide Assortment',
          'image' =>'sliders/wide_assortment.jpg',
        ],
        [
          'name' =>'Мужність',
          'name_en' =>'Manliness',
          'image' =>'sliders/manliness.jpg',
        ],
        [
          'name' =>'Стиль',
          'name_en' =>'Style',
          'image' =>'sliders/style.jpg',
        ],
        [ 
          'name' =>'Елегантність',
          'name_en' =>'Elegance',
          'image' =>'sliders/elegance.jpg',
        ],
        [ 
          'name' =>'Вишуканість',
          'name_en' =>'Sophistication',
          'image' =>'sliders/sophistication.jpg',
        ],
        [ 
          'name' =>'Ніжність',
          'name_en' =>'Tenderness',
          'image' =>'sliders/tenderness.jpg',
        ],
      
       
        ]);
    }
}
