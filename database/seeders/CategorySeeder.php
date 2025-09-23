<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'الإلكترونيات',
                'slug' => 'electronics',
                'description' => 'أحدث الأجهزة الإلكترونية والتقنية',
                'is_active' => true,
            ],
            [
                'name' => 'الأزياء',
                'slug' => 'fashion',
                'description' => 'ملابس وإكسسوارات عصرية',
                'is_active' => true,
            ],
            [
                'name' => 'المنزل والحديقة',
                'slug' => 'home-garden',
                'description' => 'كل ما يحتاجه منزلك وحديقتك',
                'is_active' => true,
            ],
            [
                'name' => 'الكتب',
                'slug' => 'books',
                'description' => 'كتب متنوعة في مختلف المجالات',
                'is_active' => true,
            ],
            [
                'name' => 'الرياضة',
                'slug' => 'sports',
                'description' => 'معدات وأدوات رياضية',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}