<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Apparel', 'slug' => 'apparel', 'description' => 'Custom clothing and wearables.'],
            ['name' => 'Drinkware', 'slug' => 'drinkware', 'description' => 'Mugs, bottles, and tumblers.'],
            ['name' => 'Signage', 'slug' => 'signage', 'description' => 'Banners, signs, and large format prints.'],
            ['name' => 'Packaging', 'slug' => 'packaging', 'description' => 'Custom boxes and packaging materials.'],
        ];

        $defaultVariants = [
            [
                'color_name' => 'White',
                'hex' => '#ffffff',
                'front_image' => 'https://placehold.co/600x800/ffffff/dddddd?text=White+T-Shirt+Front',
                'back_image' => 'https://placehold.co/600x800/ffffff/dddddd?text=White+T-Shirt+Back',
                'left_image' => null,
                'right_image' => null,
            ],
            [
                'color_name' => 'Black',
                'hex' => '#222222',
                'front_image' => 'https://placehold.co/600x800/222222/555555?text=Black+T-Shirt+Front',
                'back_image' => 'https://placehold.co/600x800/222222/555555?text=Black+T-Shirt+Back',
                'left_image' => null,
                'right_image' => null,
            ],
            [
                'color_name' => 'Red',
                'hex' => '#dc2626',
                'front_image' => 'https://placehold.co/600x800/dc2626/ffffff?text=Red+T-Shirt+Front',
                'back_image' => 'https://placehold.co/600x800/dc2626/ffffff?text=Red+T-Shirt+Back',
                'left_image' => null,
                'right_image' => null,
            ]
        ];

        foreach ($categories as $index => $catData) {
            $category = ProductCategory::firstOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description'],
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );

            if ($catData['slug'] === 'apparel') {
                Product::updateOrCreate(
                    ['slug' => 'classic-t-shirt'],
                    [
                        'product_category_id' => $category->id,
                        'name' => 'Classic T-Shirt',
                        'description' => 'A comfortable, classic fit t-shirt perfect for everyday wear.',
                        'base_price' => 15.99,
                        'image_path' => 'https://placehold.co/600x800/eeeeee/999999?text=T-Shirt',
                        'print_options' => [
                            'variants' => $defaultVariants,
                            'sizes' => ['S', 'M', 'L', 'XL', '2XL']
                        ],
                        'supports_online_design' => true,
                        'is_active' => true,
                    ]
                );
            } elseif ($catData['slug'] === 'drinkware') {
                Product::updateOrCreate(
                    ['slug' => 'ceramic-mug'],
                    [
                        'product_category_id' => $category->id,
                        'name' => 'Ceramic Mug',
                        'description' => '11oz classic white ceramic mug.',
                        'base_price' => 9.99,
                        'image_path' => 'https://placehold.co/600x600/eeeeee/999999?text=Mug',
                        'print_options' => [
                            'variants' => [
                                [
                                    'color_name' => 'White',
                                    'hex' => '#ffffff',
                                    'front_image' => 'https://placehold.co/600x600/ffffff/dddddd?text=White+Mug',
                                ]
                            ],
                            'sizes' => ['One Size']
                        ],
                        'supports_online_design' => true,
                        'is_active' => true,
                    ]
                );
            } elseif ($catData['slug'] === 'signage') {
                Product::updateOrCreate(
                    ['slug' => 'vinyl-banner'],
                    [
                        'product_category_id' => $category->id,
                        'name' => 'Vinyl Banner',
                        'description' => 'Durable indoor/outdoor vinyl banner.',
                        'base_price' => 35.00,
                        'image_path' => 'https://placehold.co/800x400/eeeeee/999999?text=Banner',
                        'print_options' => [
                            'variants' => [
                                [
                                    'color_name' => 'White',
                                    'hex' => '#ffffff',
                                    'front_image' => 'https://placehold.co/800x400/ffffff/dddddd?text=White+Banner',
                                ]
                            ],
                            'sizes' => ['One Size']
                        ],
                        'supports_online_design' => true,
                        'is_active' => true,
                    ]
                );
            } elseif ($catData['slug'] === 'packaging') {
                Product::updateOrCreate(
                    ['slug' => 'cardboard-box'],
                    [
                        'product_category_id' => $category->id,
                        'name' => 'Cardboard Box',
                        'description' => 'Custom printed corrugated shipping box.',
                        'base_price' => 5.50,
                        'image_path' => 'https://placehold.co/600x600/eeeeee/999999?text=Box',
                        'print_options' => [
                            'variants' => [
                                [
                                    'color_name' => 'Kraft Brown',
                                    'hex' => '#c19a6b',
                                    'front_image' => 'https://placehold.co/600x600/c19a6b/ffffff?text=Kraft+Box',
                                ]
                            ],
                            'sizes' => ['One Size']
                        ],
                        'supports_online_design' => true,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
