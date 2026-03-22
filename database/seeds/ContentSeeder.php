<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


//TRUNCATE 'categories' php My Admin (sql)
//php artisan make:seeder CategoriesTableSeeder
// php artisan db:seed
// php artisan db:seed --class=ContentSeeder

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $properties = [
            [
                'name' => 'Довжина',
                'name_en' => 'Length',
                'options' => [
                    [
                        'name' => '50 см',
                        'name_en' => '50 cm',
                        // 'property_id' => 1,
                    ],
                    [
                        'name' => '55 см',
                        'name_en' => '55 cm',
                        // 'property_id' => 1,
                    ],
                    [
                        'name' => '60 см',
                        'name_en' => '60 cm',
                        // 'property_id' => 1,
                    ],
                    [
                        'name' => '18 см',
                        'name_en' => '18 cm',
                        // 'property_id' => 1,
                    ],
                    [
                        'name' => '20 см',
                        'name_en' => '20 cm',
                        // 'property_id' => 1,
                    ],
                    [
                        'name' => '22 см',
                        'name_en' => '22 cm',
                        // 'property_id' => 1,
                    ],
                ],

            ],

            [
                'name' => 'Вага',
                'name_en' => 'Weight',
                'options' => [
                    [
                        'name' => '10 гр',
                        'name_en' => '10 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '11 гр',
                        'name_en' => '11 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '12 гр',
                        'name_en' => '12 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '20 гр',
                        'name_en' => '20 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '22 гр',
                        'name_en' => '22 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '24 гр',
                        'name_en' => '24 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '30 гр',
                        'name_en' => '30 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '33 гр',
                        'name_en' => '33 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '36 гр',
                        'name_en' => '36 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '4.5 гр',
                        'name_en' => '4.5 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '5 гр',
                        'name_en' => '5 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '5.5 гр',
                        'name_en' => '5.5 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '9 гр',
                        'name_en' => '9 g',
                        // 'property_id' => 2,
                    ],
                    [
                        'name' => '18 гр',
                        'name_en' => '18 g',
                        // 'property_id' => 2,
                    ],
                ],
            ],
        ];

        foreach ($properties as $property) {
            $property['created_at'] = Carbon::now();
            $property['updated_at'] = Carbon::now();
            $options = $property['options'];
            unset($property['options']);

            $propertyId = DB::table('properties')->insertGetId($property);

            foreach ($options as $option) {
                $option['created_at'] = Carbon::now();
                $option['updated_at'] = Carbon::now();
                $option['property_id'] = $propertyId;
                DB::table('property_options')->insert($option);
            }
        }

        $categories = [
            [
                'name' => 'Плетіння "Якip"',
                'name_en' => 'Anchor Link Design',
                'code' => 'anchor',
                'description' => '',
                'description_en' => '',
                'image' => '',
                'products' => [
                    [
                        'name' => 'Легкий срiбний ланцюг в плетінні "Якір"',
                        'name_en' => 'Light Silver Chain "Anchor"',
                        'code' => 'anchor_chain_light',
                        'description' => 'Елегантний легкий ланцюжок зi cрiбла в якірному плетiннi. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver chain in anchor link design.    Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/anchor_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 7],
                            [2, 8],
                            [3, 9],
                        ],
                        // 'category_id' => 1,
                    ],
                    [
                        'name' => 'Срібний ланцюг середнього розміру в плетінні "Якір"',
                        'name_en' => 'Medium Silver Chain "Anchor"',
                        'code' => 'anchor_chain_medium',
                        'description' => 'Стильний ланцюг середньої товщини зi cрiбла якірного плетiння. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description' => 'Stylish medium silver chain in anchor link design. Silver chain finish: oxidized, rhodium plating, no coating.   Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/anchor_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 10],
                            [2, 11],
                            [3, 12],
                        ],
                        // 'category_id' => 1,
                    ],
                    [
                        'name' => 'Срібний ланцюг великого розміру в плетінні "Якір"',
                        'name_en' => 'Large Silver Chain "Anchor"',
                        'code' => 'anchor_chain_large',
                        'description' => 'Стильний ланцюг великого розміру зi cрiбла якірного плетіння. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver chain in anchor link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/anchor_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 13],
                            [2, 14],
                            [3, 15],
                        ],
                        // 'category_id' => 1,
                    ],
                    [
                        'name' => 'Легкий срiбний браслет в плетінні "Якір"',
                        'name_en' => 'Light Silver Bracelet "Anchor"',
                        'code' => 'anchor_bracelet_light',
                        'description' => 'Елегантний легкий браслет зi cрiбла в якірному плетiннi .Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925.Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver bracelet in anchor link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/anchor_bracelet_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 16],
                            [5, 17],
                            [6, 18],
                        ],
                        // 'category_id' => 1,
                    ],
                    [
                        'name' => 'Срібний браслет середнього розміру в плетінні "Якір"',
                        'name_en' => 'Medium Silver Bracelet "Anchor"',
                        'code' => 'anchor_bracelet_medium',
                        'description' => 'Стильний браслет середньої товщини зi cрiбла якірного плетiння. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver bracelet in anchor link design.  Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/anchor_bracelet_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 19],
                            [5, 7],
                            [6, 8],
                        ],
                        // 'category_id' => 1,
                    ],
                    [
                        'name' => 'Срібний браслет великого розміру в плетінні "Якір"',
                        'name_en' => 'Large Silver Bracelet "Anchor"',
                        'code' => 'anchor_bracelet_large',
                        'description' => 'Стильний браслет великого розміру зi cрiбла якірного плетіння. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver bracelet in anchor link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/anchor_bracelet_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 20],
                            [5, 10],
                            [6, 11],
                        ],
                        // 'category_id' => 1,
                    ],
                ],
            ],

            [
                'name' => 'Плетіння "Бісмарк"',
                'name_en' => 'Bismark Link Design',
                'code' => 'bismark',
                'description' => '',
                'description_en' => '',
                'image' => '',
                'products' => [
                    [
                        'name' => 'Легкий срiбний ланцюг в плетінні "Бісмарк"',
                        'name_en' => 'Light Silver Chain "Bismark"',
                        'code' => 'bismark_chain_light',
                        'description' => 'Елегантний легкий ланцюжок зi cрiбла в плетiннi "Бісмарк". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver chain in bismark link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/bismark_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 7],
                            [2, 8],
                            [3, 9],
                        ],
                        // 'category_id' => 2,
                    ],
                    [
                        'name' => 'Срібний ланцюг середнього розміру в плетінні "Бісмарк"',
                        'name_en' => 'Medium Silver Chain "Bismark"',
                        'code' => 'bismark_chain_medium',
                        'description' => 'Стильний ланцюг середньої товщини зi cрiбла плетiння "Бісмарк". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver chain in anchor link design. Silver chain finish: oxidized, rhodium plating, no coating.  Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/bismark_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 10],
                            [2, 11],
                            [3, 12],
                        ],
                        // 'category_id' => 2,
                    ],
                    [
                        'name' => 'Срібний ланцюг великого розміру в плетінні "Бісмарк"',
                        'name_en' => 'Large Silver Chain "Bismark"',
                        'code' => 'bismark_chain_large',
                        'description' => 'Стильний ланцюг великого розміру зi cрiбла плетіння "Бісмарк". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver chain in bismark link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark.If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/bismark_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 13],
                            [2, 14],
                            [3, 15],
                        ],
                        // 'category_id' => 2,
                    ],
                    [
                        'name' => 'Легкий срiбний браслет в плетінні "Бісмарк"',
                        'name_en' => 'Light Silver Bracelet "Bismark"',
                        'code' => 'bismark_bracelet_light',
                        'description' => 'Елегантний легкий браслет зi cрiбла в плетiннi "Бісмарк" .Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925.Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver bracelet in bismark link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/bismark_bracelet_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 16],
                            [5, 17],
                            [6, 18],
                        ],
                        // 'category_id' => 2,
                    ],
                    [
                        'name' => 'Срібний браслет середнього розміру в плетінні "Бісмарк"',
                        'name_en' => 'Medium Silver Bracelet "Bismark"',
                        'code' => 'bismark_bracelet_medium',
                        'description' => 'Стильний браслет середньої товщини зi cрiбла плетiння "Бісмарк". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver bracelet in bismark link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/bismark_bracelet_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 19],
                            [5, 7],
                            [6, 8],
                        ],
                        // 'category_id' => 2,
                    ],
                    [
                        'name' => 'Срібний браслет великого розміру в плетінні "Бісмарк"',
                        'name_en' => 'Large Silver Bracelet "Bismark"',
                        'code' => 'bismark_bracelet_large',
                        'description' => 'Стильний браслет великого розміру зi cрiбла плетіння "Бісмарк". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver bracelet in bismark link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/bismark_bracelet_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 20],
                            [5, 10],
                            [6, 11],
                        ],
                        // 'category_id' => 2,
                    ],
                ],
            ],
            [
                'name' => 'Плетіння "Венеція"',
                'name_en' => 'Venetian Link Design',
                'code' => 'venetian',
                'description' => '',
                'description_en' => '',
                'products' => [
                    [
                        'name' => 'Легкий срiбний ланцюг в плетінні "Венеція"',
                        'name_en' => 'Light Silver Chain "Venetian"',
                        'code' => 'venetian_chain_light',
                        'description' => 'Елегантний легкий ланцюжок зi cрiбла в венеціанському плетiннi. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver chain in venetian link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/venetian_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 7],
                            [2, 8],
                            [3, 9],
                        ],
                        // 'category_id' => 3,
                    ],
                    [
                        'name' => 'Срібний ланцюг середнього розміру в плетінні "Венеція"',
                        'name_en' => 'Medium Silver Chain "Venetian"',
                        'code' => 'venetian_chain_medium',
                        'description' => 'Стильний ланцюг середньої товщини зi cрiбла венеціанського плетiння. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver chain in venetian link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/venetian_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 10],
                            [2, 11],
                            [3, 12],
                        ],
                        // 'category_id' => 3,
                    ],
                    [
                        'name' => 'Срібний ланцюг великого розміру в плетінні "Венеція"',
                        'name_en' => 'Large Silver Chain "Venetian"',
                        'code' => 'venetian_chain_large',
                        'description' => 'Стильний ланцюг великого розміру зi cрiбла венеціанського плетіння. Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver chain in venetian link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/venetian_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 13],
                            [2, 14],
                            [3, 15],
                        ],
                        // 'category_id' => 3,
                    ],
                    [
                        'name' => 'Легкий срiбний браслет в плетінні "Венеція"',
                        'name_en' => 'Light Silver Bracelet "Venetian"',
                        'code' => 'venetian_bracelet_light',
                        'description' => 'Елегантний легкий браслет зi cрiбла в плетiннi "Венеція" .Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925.Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver bracelet in venetian link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/venetian_bracelet_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 16],
                            [5, 17],
                            [6, 18],
                        ],
                        // 'category_id' => 3,
                    ],
                    [
                        'name' => 'Срібний браслет середнього розміру в плетінні "Венеція"',
                        'name_en' => 'Medium Silver Bracelet "Venetian"',
                        'code' => 'venetian_bracelet_medium',
                        'description' => 'Стильний браслет середньої товщини зi cрiбла плетiння "Венеція". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver bracelet in venetian link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/venetian_bracelet_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 19],
                            [5, 7],
                            [6, 8],
                        ],
                        // 'category_id' => 3,
                    ],
                    [
                        'name' => 'Срібний браслет великого розміру в плетінні "Венеція"',
                        'name_en' => 'Large Silver Bracelet "Venetian"',
                        'code' => 'venetian_bracelet_large',
                        'description' => 'Стильний браслет великого розміру зi cрiбла плетіння "Венеція". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver bracelet in venetian link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/venetian_bracelet_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 20],
                            [5, 10],
                            [6, 11],
                        ],
                        // 'category_id' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Плетіння "Струмок"',
                'name_en' => 'Stream Link Design',
                'code' => 'stream',
                'description' => '',
                'description_en' => '',
                'image' => '',
                'products' => [
                    [
                        'name' => 'Легкий срiбний ланцюг в плетінні "Струмок"',
                        'name_en' => 'Light Silver Chain "Stream"',
                        'code' => 'stream_chain_light',
                        'description' => 'Елегантний легкий ланцюжок зi cрiбла в  плетiннi "Струмок". Покриття: чернене, родіювання, без.Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver chain in stream link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 7],
                            [2, 8],
                            [3, 9],
                        ],
                        // 'category_id' => 4,
                    ],
                    [
                        'name' => 'Срібний ланцюг середнього розміру в плетінні "Струмок"',
                        'name_en' => 'Medium Silver Chain "Stream"',
                        'code' => 'stream_chain_medium',
                        'description' => 'Стильний ланцюг середньої товщини зi cрiбла плетiння "Струмок". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver chain in stream link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 10],
                            [2, 11],
                            [3, 12],
                        ],
                        // 'category_id' => 4,
                    ],
                    [
                        'name' => 'Срібний ланцюг великого розміру в плетінні "Струмок"',
                        'name_en' => 'Large Silver Chain "Stream"',
                        'code' => 'stream_chain_large',
                        'description' => 'Стильний ланцюг великого розміру зi cрiбла плетіння "Струмок". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver chain in  stream link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 13],
                            [2, 14],
                            [3, 15],
                        ],
                        // 'category_id' => 4,
                    ],
                    [
                        'name' => 'Легкий срiбний браслет в плетінні "Струмок"',
                        'name_en' => 'Light Silver Bracelet "Stream"',
                        'code' => 'bismark_bracelet_light',
                        'description' => 'Елегантний легкий браслет зi cрiбла в плетiннi "Струмок" .Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925.Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver bracelet in stream link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_bracelet_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 16],
                            [5, 17],
                            [6, 18],
                        ],
                        // 'category_id' => 4,
                    ],
                    [
                        'name' => 'Срібний браслет середнього розміру в плетінні "Струмок"',
                        'name_en' => 'Medium Silver Bracelet "Stream"',
                        'code' => 'stream_bracelet_medium',
                        'description' => 'Стильний браслет середньої товщини зi cрiбла плетiння "Струмок". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver bracelet in stream link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_bracelet_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 19],
                            [5, 7],
                            [6, 8],
                        ],
                        // 'category_id' => 4,
                    ],
                    [
                        'name' => 'Срібний браслет великого розміру в плетінні "Струмок"',
                        'name_en' => 'Large Silver Bracelet "Stream"',
                        'code' => 'stream_bracelet_large',
                        'description' => 'Стильний браслет великого розміру зi cрiбла плетіння "Струмок". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver bracelet in stream link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_bracelet_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 20],
                            [5, 10],
                            [6, 11],
                        ],
                        // 'category_id' => 4,
                    ],
                ],
            ],
            [
                'name' => 'Плетіння "Рамзес"',
                'name_en' => 'Ramzes Link Design',
                'code' => 'ramzes',
                'description' => '',
                'description_en' => '',
                'image' => '',
                'products' => [
                    [
                        'name' => 'Легкий срiбний ланцюг в плетінні "Рамзес"',
                        'name_en' => 'Light Silver Chain "Ramzes"',
                        'code' => 'ramzes_chain_light',
                        'description' => 'Елегантний легкий ланцюжок зi cрiбла в плетiннi "Рамзес".Покриття: чернене, родіювання, без.Ручна робота. Висока якість. Проба: 925.Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver chain in ramzes link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/ramzes_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 7],
                            [2, 8],
                            [3, 9],
                        ],
                        // 'category_id' => 5,
                    ],
                    [
                        'name' => 'Срібний ланцюг середнього розміру в плетінні "Рамзес"',
                        'name_en' => 'Medium Silver Chain "Ramzes"',
                        'code' => 'ramzes_chain_medium',
                        'description' => 'Стильний ланцюг середньої товщини зi cрiбла плетiння "Рамзес". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver chain in ramzes link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/stream_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 10],
                            [2, 11],
                            [3, 12],
                        ],
                        // 'category_id' => 5,
                    ],
                    [
                        'name' => 'Срібний ланцюг великого розміру в плетінні "Рамзес"',
                        'name_en' => 'Large Silver Chain "Ramzes"',
                        'code' => 'ramzes_chain_large',
                        'description' => 'Стильний ланцюг великого розміру зi cрiбла плетіння "Рамзес". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver chain in ramzes link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/ramzes_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 13],
                            [2, 14],
                            [3, 15],
                        ],
                        // 'category_id' => 5,
                    ],
                    [
                        'name' => 'Легкий срiбний браслет в плетінні "Рамзес"',
                        'name_en' => 'Light Silver Bracelet "Ramzes"',
                        'code' => 'ramzes_bracelet_light',
                        'description' => 'Елегантний легкий браслет зi cрiбла в плетiннi "Рамзес" .Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925.Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver bracelet in ramzes link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/ramzes_bracelet_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 16],
                            [5, 17],
                            [6, 18],
                        ],
                        // 'category_id' => 5,
                    ],
                    [
                        'name' => 'Срібний браслет середнього розміру в плетінні "Рамзес"',
                        'name_en' => 'Medium Silver Bracelet "Ramzes"',
                        'code' => 'ramzes_bracelet_medium',
                        'description' => 'Стильний браслет середньої товщини зi cрiбла плетiння "Рамзес". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver bracelet in ramzes link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/ramzes_bracelet_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 19],
                            [5, 7],
                            [6, 8],
                        ],
                        // 'category_id' => 5,
                    ],
                    [
                        'name' => 'Срібний браслет великого розміру в плетінні "Рамзес"',
                        'name_en' => 'Large Silver Bracelet "Ramzes"',
                        'code' => 'ramzes_bracelet_large',
                        'description' => 'Стильний браслет великого розміру зi cрiбла плетіння "Рамзес". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver bracelet in ramzes link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/ramzes_bracelet_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 20],
                            [5, 10],
                            [6, 11],
                        ],
                        // 'category_id' => 5,
                    ],
                ],
            ],
            [
                'name' => 'Плетіння "Лисячий хвіст"',
                'name_en' => 'Fox Tail Link Design',
                'code' => 'foxtail',
                'description' => '',
                'description_en' => '',
                'image' => '',
                'products' => [
                    [
                        'name' => 'Легкий срiбний ланцюг в плетінні "Лисячий хвіст"',
                        'name_en' => 'Light Silver Chain "Fox Tail"',
                        'code' => 'foxtail_chain_light',
                        'description' => 'Елегантний легкий ланцюжок зi cрiбла в плетiннi "Лисячий хвіст". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver chain in foxtail  link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/foxtail_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 7],
                            [2, 8],
                            [3, 9],
                        ],
                        // 'category_id' => 6,
                    ],
                    [
                        'name' => 'Срібний ланцюг середнього розміру в плетінні "Лисячий хвіст"',
                        'name_en' => 'Medium Silver Chain "Fox Tail"',
                        'code' => 'foxtail_chain_medium',
                        'description' => 'Стильний ланцюг середньої товщини зi cрiбла плетiння "Лисячий хвіст". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver chain in foxtail link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/foxtail_medium.jpg',
                              'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 10],
                            [2, 11],
                            [3, 12],
                        ],
                        // 'category_id' => 6,
                    ],
                    [
                        'name' => 'Срібний ланцюг великого розміру в плетінні "Лисячий хвіст"',
                        'name_en' => 'Large Silver Chain "Fox Tail"',
                        'code' => 'foxtail_chain_large',
                        'description' => 'Стильний ланцюг великого розміру зi cрiбла плетіння "Лисячий хвіст". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver chain in foxtail link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/foxtail_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [1, 13],
                            [2, 14],
                            [3, 15],
                        ],
                        // 'category_id' => 6,
                    ],
                    [
                        'name' => 'Легкий срiбний браслет в плетінні "Лисячий хвіст"',
                        'name_en' => 'Light Silver Bracelet "Fox Tail"',
                        'code' => 'foxtail_bracelet_light',
                        'description' => 'Елегантний легкий браслет зi cрiбла в плетiннi "Лисячий хвіст" . Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Luxurious light silver bracelet in foxtail link design. Silver chain finish: oxidized, rhodium plating, no coating.Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/foxtail_bracelet_light.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 16],
                            [5, 17],
                            [6, 18],
                        ],
                        // 'category_id' => 6,
                    ],
                                        [
                        'name' => 'Срібний браслет середнього розміру в плетінні "Лисячий хвіст"',
                        'name_en' => 'Medium Silver Bracelet "Fox Tail"',
                        'code' => 'foxtail_bracelet_medium',
                        'description' => 'Стильний браслет середньої товщини зi cрiбла плетiння "Лисячий хвіст". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish medium silver bracelet in foxtail link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/foxtail_bracelet_medium.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 19],
                            [5, 7],
                            [6, 8],
                        ],
                        // 'category_id' => 6,
                    ],
                    [
                        'name' => 'Срібний браслет великого розміру в плетінні "Лисячий хвіст"',
                        'name_en' => 'Large Silver Bracelet "Fox Tail"',
                        'code' => 'foxtail_bracelet_large',
                        'description' => 'Стильний браслет великого розміру зi cрiбла плетіння "Лисячий хвіст". Покриття: чернене, родіювання, без. Ручна робота. Висока якість. Проба: 925. Якщо є побажання щодо покриття, довжини та ваги виробу, наш менеджер  iз задоволенням надасть Вам консультацію.',
                        'description_en' => 'Stylish chunky silver bracelet in foxtail link design. Silver chain finish: oxidized, rhodium plating, no coating. Artisan-made. Superior quality. 925 silver hallmark. If you have any specific requests about the coating, length, or weight of the item, our manager will gladly provide assistance.',
                        'image' => 'products/foxtail_bracelet_large.jpg',
                        'properties' => [
                            1,
                            2
                        ],
                        'options' => [
                            [4, 20],
                            [5, 10],
                            [6, 11],
                        ],
                        // 'category_id' => 6,
                    ],
                ],
            ],
        ];

        foreach ($categories as $category) {
            $category['created_at'] = Carbon::now();
            $category['updated_at'] = Carbon::now();
            $products = $category['products'];
            unset($category['products']);

            $categoryId = DB::table('categories')->insertGetId($category);

            foreach ($products as $product) {
                $product['created_at'] = Carbon::now();
                $product['updated_at'] = Carbon::now();
                $product['hit'] = rand(0, 1);
                $product['new'] = rand(0, 1);
                $product['recommend'] = rand(0, 1);
                $product['category_id'] = $categoryId;

                if (isset($product['properties'])) {
                    $properties = $product['properties'];
                    unset($product['properties']);
                    $skusOptions = $product['options'];
                    unset($product['options']);
                }

                $productId = DB::table('products')->insertGetId($product);


                if (isset($properties)) {
                    foreach ($properties as $propertyId) {
                        DB::table('property_product')->insert([
                            'product_id' => $productId,
                            'property_id' => $propertyId,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);
                    }


                    foreach ($skusOptions as $skuOptions) {
                        $skuId = DB::table('skus')->insertGetId([
                            'product_id' => $productId,
                            'count' => rand(1, 100),
                            'price' => rand(675, 5400),
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);
                        foreach ($skuOptions as $skuOption) {
                            $skuData['sku_id'] = $skuId;
                            $skuData['property_option_id'] = $skuOption;
                            $skuData['created_at'] = Carbon::now();
                            $skuData['updated_at'] = Carbon::now();

                            DB::table('sku_property_option')->insert($skuData);
                        }
                    }

                    unset($properties);
                } else {
                    DB::table('skus')->insert([
                        'product_id' => $productId,
                        'count' => rand(1, 100),
                        'price' => rand(675, 5400),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }
        }
    }
}
