<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Italian B.M.T.™',
                'category' => 'Sandwich',
                'description' => 'Kombinasi klasik daging salami, pepperoni, dan ham daging sapi pilihan khas Subway.',
                'price' => 57000,
                'calories' => 410,
                'image' => 'images/menu/menu1.jpg'
            ],
            [
                'name' => 'Roast Beef',
                'category' => 'Sandwich',
                'description' => 'Irisan daging sapi panggang empuk disajikan dengan sayuran segar pilihan.',
                'price' => 62000,
                'calories' => 320,
                'image' => 'images/menu/menu2.jpg'
            ],
            [
                'name' => 'Steak & Cheese',
                'category' => 'Sandwich',
                'description' => 'Potongan steak daging sapi lembut yang melimpah dipadu dengan lelehan keju gurih.',
                'price' => 65000,
                'calories' => 380,
                'image' => 'images/menu/menu3.jpg'
            ],
            [
                'name' => 'Chicken Teriyaki',
                'category' => 'Sandwich',
                'description' => 'Daging ayam empuk yang dibalut saus Teriyaki khas dengan sensasi manis gurih.',
                'price' => 52000,
                'calories' => 370,
                'image' => 'images/menu/menu4.jpg'
            ],
            [
                'name' => 'BBQ Chicken',
                'category' => 'Sandwich',
                'description' => 'Daging ayam panggang lembut berpadu sempurna dengan saus Barbeque yang kaya rasa.',
                'price' => 52000,
                'calories' => 350,
                'image' => 'images/menu/menu5.jpg'
            ],
            [
                'name' => 'Tuna Melt',
                'category' => 'Sandwich',
                'description' => 'Olahan tuna segar lezat yang dipadu dengan mayonnaise lembut dan keju lumer.',
                'price' => 49000,
                'calories' => 450,
                'image' => 'images/menu/menu6.jpg'
            ],
            [
                'name' => 'Egg Mayo',
                'category' => 'Sandwich',
                'description' => 'Cincangan telur rebus segar berpadu dengan kelembutan mayonnaise khas Subway.',
                'price' => 38000,
                'calories' => 400,
                'image' => 'images/menu/menu7.jpg'
            ],
            [
                'name' => 'Veggie Delite',
                'category' => 'Sandwich',
                'description' => 'Pilihan sehat dengan paduan selada renyah, tomat, timun, paprika, dan zaitun segar.',
                'price' => 37000,
                'calories' => 200,
                'image' => 'images/menu/menu8.jpg'
            ],
            [
                'name' => 'Spicy Italian Wrap',
                'category' => 'Wrap',
                'description' => 'Pepperoni dan salami dibalut kulit tortilla lembut dengan cita rasa pedas mantap.',
                'price' => 59000,
                'calories' => 480,
                'image' => 'images/menu/menu9.jpg'
            ],
            [
                'name' => 'Chicken Slice Wrap',
                'category' => 'Wrap',
                'description' => 'Daging ayam slice gurih yang dibungkus tortilla lembut dengan sayuran segar.',
                'price' => 51000,
                'calories' => 330,
                'image' => 'images/menu/menu10.jpg'
            ]
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}