<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('slug', 'electronics')->first();
        $fashion = Category::where('slug', 'fashion')->first();
        $home = Category::where('slug', 'home-garden')->first();
        $books = Category::where('slug', 'books')->first();
        $sports = Category::where('slug', 'sports')->first();

        if (!$electronics || !$fashion || !$home || !$books || !$sports) {
            throw new \Exception('يجب إنشاء الفئات أولاً!');
        }

        $products = [
            // الإلكترونيات
            [
                'name' => 'هاتف ذكي Samsung Galaxy S24',
                'slug' => 'samsung-galaxy-s24',
                'description' => 'هاتف ذكي متطور بأحدث التقنيات، شاشة 6.2 بوصة، كاميرا 50 ميجابكسل، ذاكرة 256 جيجا',
                'price' => 2999.00,
                'quantity' => 25,
                'category_id' => $electronics->id,
                'is_active' => true,
            ],
            [
                'name' => 'لابتوب Dell XPS 13',
                'slug' => 'dell-xps-13',
                'description' => 'لابتوب محمول عالي الأداء، معالج Intel Core i7، ذاكرة عشوائية 16 جيجا، قرص صلب SSD 512 جيجا',
                'price' => 4599.00,
                'quantity' => 15,
                'category_id' => $electronics->id,
                'is_active' => true,
            ],
            [
                'name' => 'سماعات Apple AirPods Pro',
                'slug' => 'apple-airpods-pro',
                'description' => 'سماعات لاسلكية بتقنية إلغاء الضوضاء، صوت عالي الجودة، مقاومة للماء',
                'price' => 899.00,
                'quantity' => 50,
                'category_id' => $electronics->id,
                'is_active' => true,
            ],

            // الأزياء
            [
                'name' => 'قميص قطني رجالي',
                'slug' => 'mens-cotton-shirt',
                'description' => 'قميص رجالي أنيق من القطن الخالص، متوفر بألوان متعددة، مناسب للعمل والمناسبات',
                'price' => 149.00,
                'quantity' => 100,
                'category_id' => $fashion->id,
                'is_active' => true,
            ],
            [
                'name' => 'فستان نسائي كاجوال',
                'slug' => 'womens-casual-dress',
                'description' => 'فستان نسائي عملي وأنيق، مناسب للارتداء اليومي، متوفر بمقاسات مختلفة',
                'price' => 199.00,
                'quantity' => 75,
                'category_id' => $fashion->id,
                'is_active' => true,
            ],

            // المنزل والحديقة
            [
                'name' => 'طقم أواني طبخ استانلس ستيل',
                'slug' => 'stainless-steel-cookware-set',
                'description' => 'طقم أواني طبخ عالي الجودة من الاستانلس ستيل، 12 قطعة، مناسب لجميع أنواع الطبخ',
                'price' => 599.00,
                'quantity' => 30,
                'category_id' => $home->id,
                'is_active' => true,
            ],
            [
                'name' => 'كرسي مكتب مريح',
                'slug' => 'ergonomic-office-chair',
                'description' => 'كرسي مكتب مريح للظهر، قابل للتعديل، مناسب للعمل لفترات طويلة',
                'price' => 799.00,
                'quantity' => 20,
                'category_id' => $home->id,
                'is_active' => true,
            ],

            // الكتب
            [
                'name' => 'كتاب تعلم البرمجة بـ Python',
                'slug' => 'python-programming-book',
                'description' => 'كتاب شامل لتعلم لغة البرمجة Python من الصفر حتى الاحتراف، مع أمثلة تطبيقية',
                'price' => 89.00,
                'quantity' => 200,
                'category_id' => $books->id,
                'is_active' => true,
            ],
            [
                'name' => 'رواية مئة عام من العزلة',
                'slug' => 'one-hundred-years-solitude',
                'description' => 'رواية كلاسيكية للكاتب غابرييل غارسيا ماركيز، ترجمة عربية',
                'price' => 59.00,
                'quantity' => 150,
                'category_id' => $books->id,
                'is_active' => true,
            ],

            // الرياضة
            [
                'name' => 'حذاء رياضي Nike Air Max',
                'slug' => 'nike-air-max-sneakers',
                'description' => 'حذاء رياضي مريح للجري والتمارين، تقنية Air Max للامتصاص، متوفر بمقاسات مختلفة',
                'price' => 449.00,
                'quantity' => 60,
                'category_id' => $sports->id,
                'is_active' => true,
            ],
            [
                'name' => 'دراجة هوائية جبلية',
                'slug' => 'mountain-bike',
                'description' => 'دراجة هوائية جبلية عالية الجودة، 21 سرعة، إطارات متينة، مناسبة للطرق الوعرة',
                'price' => 1299.00,
                'quantity' => 10,
                'category_id' => $sports->id,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}