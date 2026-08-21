<?php

namespace Database\Seeders;

class SampleCatalog
{
    public static function sections(): array
    {
        return [
            [
                'name' => ['en' => 'Groceries', 'ar' => 'البقالة'],
                'description' => [
                    'en' => 'Everyday food, pantry staples, and fresh produce.',
                    'ar' => 'الأطعمة اليومية والمواد الأساسية والمنتجات الطازجة.',
                ],
            ],
            [
                'name' => ['en' => 'Bakeries', 'ar' => 'المخابز'],
                'description' => [
                    'en' => 'Freshly baked bread, pastries, and desserts.',
                    'ar' => 'الخبز الطازج والمعجنات والحلويات.',
                ],
            ],
            [
                'name' => ['en' => 'Restaurants', 'ar' => 'المطاعم'],
                'description' => [
                    'en' => 'Prepared meals and food from local kitchens.',
                    'ar' => 'الوجبات الجاهزة والأطعمة من المطابخ المحلية.',
                ],
            ],
            [
                'name' => ['en' => 'Electronics', 'ar' => 'الإلكترونيات'],
                'description' => [
                    'en' => 'Devices and accessories for work and everyday life.',
                    'ar' => 'الأجهزة والملحقات للعمل والحياة اليومية.',
                ],
            ],
            [
                'name' => ['en' => 'Fashion', 'ar' => 'الأزياء'],
                'description' => [
                    'en' => 'Clothing and accessories for different styles.',
                    'ar' => 'الملابس والإكسسوارات لمختلف الأذواق.',
                ],
            ],
            [
                'name' => ['en' => 'Home & Kitchen', 'ar' => 'المنزل والمطبخ'],
                'description' => [
                    'en' => 'Useful furniture, kitchenware, and home essentials.',
                    'ar' => 'الأثاث وأدوات المطبخ والاحتياجات المنزلية.',
                ],
            ],
            [
                'name' => ['en' => 'Beauty & Care', 'ar' => 'الجمال والعناية'],
                'description' => [
                    'en' => 'Personal care, skincare, and beauty products.',
                    'ar' => 'منتجات العناية الشخصية والبشرة والجمال.',
                ],
            ],
            [
                'name' => ['en' => 'Books & Stationery', 'ar' => 'الكتب والقرطاسية'],
                'description' => [
                    'en' => 'Books, notebooks, and supplies for learning and work.',
                    'ar' => 'الكتب والدفاتر ومستلزمات الدراسة والعمل.',
                ],
            ],
            [
                'name' => ['en' => 'Toys', 'ar' => 'ألعاب الأطفال'],
                'description' => [
                    'en' => 'Toys and games for children of different ages.',
                    'ar' => 'الألعاب المناسبة للأطفال بمختلف أعمارهم.',
                ],
            ],
            [
                'name' => ['en' => 'Sports & Outdoors', 'ar' => 'الرياضة والأنشطة الخارجية'],
                'description' => [
                    'en' => 'Equipment and accessories for sports and outdoor activities.',
                    'ar' => 'معدات وإكسسوارات الرياضة والأنشطة الخارجية.',
                ],
            ],
        ];
    }

    public static function stores(): array
    {
        return [
            ['section' => 'Groceries', 'name' => ['en' => 'Al Sham Market', 'ar' => 'سوق الشام']],
            ['section' => 'Groceries', 'name' => ['en' => 'Fresh Basket', 'ar' => 'السلة الطازجة']],
            ['section' => 'Groceries', 'name' => ['en' => 'Daily Needs', 'ar' => 'احتياجات يومية']],
            ['section' => 'Bakeries', 'name' => ['en' => 'Golden Crust Bakery', 'ar' => 'مخبز القشرة الذهبية']],
            ['section' => 'Bakeries', 'name' => ['en' => 'Morning Loaf', 'ar' => 'رغيف الصباح']],
            ['section' => 'Bakeries', 'name' => ['en' => 'Oven & Grain', 'ar' => 'الفرن والحبوب']],
            ['section' => 'Restaurants', 'name' => ['en' => 'Levant Kitchen', 'ar' => 'مطبخ بلاد الشام']],
            ['section' => 'Restaurants', 'name' => ['en' => 'Family Table', 'ar' => 'مائدة العائلة']],
            ['section' => 'Restaurants', 'name' => ['en' => 'City Bites', 'ar' => 'لقيمات المدينة']],
            ['section' => 'Electronics', 'name' => ['en' => 'Smart Choice Electronics', 'ar' => 'الإلكترونيات الذكية']],
            ['section' => 'Electronics', 'name' => ['en' => 'Digital Corner', 'ar' => 'الركن الرقمي']],
            ['section' => 'Electronics', 'name' => ['en' => 'Tech House', 'ar' => 'بيت التقنية']],
            ['section' => 'Fashion', 'name' => ['en' => 'Thread & Needle', 'ar' => 'خيط وإبرة']],
            ['section' => 'Fashion', 'name' => ['en' => 'Urban Wardrobe', 'ar' => 'خزانة المدينة']],
            ['section' => 'Fashion', 'name' => ['en' => 'Modest Style', 'ar' => 'أناقة محتشمة']],
            ['section' => 'Home & Kitchen', 'name' => ['en' => 'Home Essentials', 'ar' => 'أساسيات المنزل']],
            ['section' => 'Home & Kitchen', 'name' => ['en' => 'Cozy Corner', 'ar' => 'الركن الدافئ']],
            ['section' => 'Home & Kitchen', 'name' => ['en' => 'Kitchen & Living', 'ar' => 'المطبخ والمعيشة']],
            ['section' => 'Beauty & Care', 'name' => ['en' => 'Pure Care', 'ar' => 'عناية نقية']],
            ['section' => 'Beauty & Care', 'name' => ['en' => 'Blossom Beauty', 'ar' => 'جمال الزهور']],
            ['section' => 'Beauty & Care', 'name' => ['en' => 'Everyday Glow', 'ar' => 'إشراقة يومية']],
            ['section' => 'Books & Stationery', 'name' => ['en' => 'Readers Corner', 'ar' => 'ركن القراء']],
            ['section' => 'Books & Stationery', 'name' => ['en' => 'Knowledge House', 'ar' => 'دار المعرفة']],
            ['section' => 'Books & Stationery', 'name' => ['en' => 'Paper & Pen', 'ar' => 'ورقة وقلم']],
            ['section' => 'Toys', 'name' => ['en' => 'Little Explorers', 'ar' => 'المستكشفون الصغار']],
            ['section' => 'Toys', 'name' => ['en' => 'Playtime Store', 'ar' => 'متجر وقت اللعب']],
            ['section' => 'Toys', 'name' => ['en' => 'Happy Kids', 'ar' => 'أطفال سعداء']],
            ['section' => 'Sports & Outdoors', 'name' => ['en' => 'Active Life', 'ar' => 'حياة نشيطة']],
            ['section' => 'Sports & Outdoors', 'name' => ['en' => 'Peak Sports', 'ar' => 'رياضة القمة']],
            ['section' => 'Sports & Outdoors', 'name' => ['en' => 'Outdoor Gear', 'ar' => 'معدات الهواء الطلق']],
        ];
    }

    public static function products(): array
    {
        return [
            ['store' => 'Al Sham Market', 'name' => ['en' => 'Organic Apples', 'ar' => 'تفاح عضوي'], 'price' => 2.50, 'quantity' => 80],
            ['store' => 'Al Sham Market', 'name' => ['en' => 'Basmati Rice', 'ar' => 'أرز بسمتي'], 'price' => 4.25, 'quantity' => 60],
            ['store' => 'Fresh Basket', 'name' => ['en' => 'Fresh Tomatoes', 'ar' => 'طماطم طازجة'], 'price' => 1.80, 'quantity' => 75],
            ['store' => 'Fresh Basket', 'name' => ['en' => 'Whole Milk', 'ar' => 'حليب كامل الدسم'], 'price' => 1.60, 'quantity' => 50],

            ['store' => 'Golden Crust Bakery', 'name' => ['en' => 'Sourdough Bread', 'ar' => 'خبز العجين المخمر'], 'price' => 3.00, 'quantity' => 30],
            ['store' => 'Golden Crust Bakery', 'name' => ['en' => 'Butter Croissant', 'ar' => 'كرواسون بالزبدة'], 'price' => 1.25, 'quantity' => 40],
            ['store' => 'Morning Loaf', 'name' => ['en' => 'Sesame Flatbread', 'ar' => 'خبز مسطح بالسمسم'], 'price' => 1.00, 'quantity' => 45],
            ['store' => 'Morning Loaf', 'name' => ['en' => 'Date Maamoul', 'ar' => 'معمول بالتمر'], 'price' => 2.75, 'quantity' => 35],

            ['store' => 'Levant Kitchen', 'name' => ['en' => 'Chicken Shawarma Meal', 'ar' => 'وجبة شاورما الدجاج'], 'price' => 8.50, 'quantity' => 25],
            ['store' => 'Levant Kitchen', 'name' => ['en' => 'Hummus Plate', 'ar' => 'طبق حمص'], 'price' => 4.00, 'quantity' => 20],
            ['store' => 'Family Table', 'name' => ['en' => 'Grilled Kofta Plate', 'ar' => 'طبق كفتة مشوية'], 'price' => 9.00, 'quantity' => 18],
            ['store' => 'Family Table', 'name' => ['en' => 'Lentil Soup', 'ar' => 'شوربة العدس'], 'price' => 3.50, 'quantity' => 22],

            ['store' => 'Smart Choice Electronics', 'name' => ['en' => 'Wireless Headphones', 'ar' => 'سماعات لاسلكية'], 'price' => 35.00, 'quantity' => 20],
            ['store' => 'Smart Choice Electronics', 'name' => ['en' => 'USB-C Charger', 'ar' => 'شاحن يو إس بي سي'], 'price' => 18.00, 'quantity' => 30],
            ['store' => 'Digital Corner', 'name' => ['en' => 'Bluetooth Speaker', 'ar' => 'مكبر صوت بلوتوث'], 'price' => 42.00, 'quantity' => 15],
            ['store' => 'Digital Corner', 'name' => ['en' => 'Wireless Mouse', 'ar' => 'فأرة لاسلكية'], 'price' => 16.50, 'quantity' => 24],

            ['store' => 'Thread & Needle', 'name' => ['en' => 'Cotton T-Shirt', 'ar' => 'قميص قطني'], 'price' => 12.00, 'quantity' => 40],
            ['store' => 'Thread & Needle', 'name' => ['en' => 'Denim Jeans', 'ar' => 'بنطال جينز'], 'price' => 28.00, 'quantity' => 25],
            ['store' => 'Urban Wardrobe', 'name' => ['en' => 'Linen Scarf', 'ar' => 'وشاح كتان'], 'price' => 14.00, 'quantity' => 32],
            ['store' => 'Urban Wardrobe', 'name' => ['en' => 'Leather Belt', 'ar' => 'حزام جلدي'], 'price' => 19.00, 'quantity' => 18],

            ['store' => 'Home Essentials', 'name' => ['en' => 'Ceramic Dinner Set', 'ar' => 'طقم عشاء سيراميك'], 'price' => 45.00, 'quantity' => 12],
            ['store' => 'Home Essentials', 'name' => ['en' => 'Cotton Bed Sheets', 'ar' => 'ملاءات سرير قطنية'], 'price' => 32.00, 'quantity' => 16],
            ['store' => 'Cozy Corner', 'name' => ['en' => 'Table Lamp', 'ar' => 'مصباح طاولة'], 'price' => 24.00, 'quantity' => 14],
            ['store' => 'Cozy Corner', 'name' => ['en' => 'Woven Storage Basket', 'ar' => 'سلة تخزين منسوجة'], 'price' => 11.50, 'quantity' => 20],

            ['store' => 'Pure Care', 'name' => ['en' => 'Moisturizing Face Cream', 'ar' => 'كريم مرطب للوجه'], 'price' => 17.00, 'quantity' => 22],
            ['store' => 'Pure Care', 'name' => ['en' => 'Aloe Vera Shampoo', 'ar' => 'شامبو الألوفيرا'], 'price' => 9.50, 'quantity' => 28],
            ['store' => 'Blossom Beauty', 'name' => ['en' => 'Rose Water Toner', 'ar' => 'تونر ماء الورد'], 'price' => 13.00, 'quantity' => 18],
            ['store' => 'Blossom Beauty', 'name' => ['en' => 'Shea Butter Hand Cream', 'ar' => 'كريم يدين بزبدة الشيا'], 'price' => 8.00, 'quantity' => 26],

            ['store' => 'Readers Corner', 'name' => ['en' => 'Arabic-English Dictionary', 'ar' => 'قاموس عربي إنجليزي'], 'price' => 15.00, 'quantity' => 20],
            ['store' => 'Readers Corner', 'name' => ['en' => 'Storybook Collection', 'ar' => 'مجموعة قصصية'], 'price' => 22.00, 'quantity' => 12],
            ['store' => 'Knowledge House', 'name' => ['en' => 'A5 Notebook', 'ar' => 'دفتر مقاس إيه 5'], 'price' => 3.25, 'quantity' => 50],
            ['store' => 'Knowledge House', 'name' => ['en' => 'Colored Pencil Set', 'ar' => 'طقم أقلام تلوين'], 'price' => 6.50, 'quantity' => 35],

            ['store' => 'Little Explorers', 'name' => ['en' => 'Wooden Building Blocks', 'ar' => 'مكعبات بناء خشبية'], 'price' => 18.00, 'quantity' => 16],
            ['store' => 'Little Explorers', 'name' => ['en' => 'Children’s Puzzle', 'ar' => 'أحجية للأطفال'], 'price' => 9.00, 'quantity' => 24],
            ['store' => 'Playtime Store', 'name' => ['en' => 'Doll House', 'ar' => 'بيت الدمى'], 'price' => 38.00, 'quantity' => 8],
            ['store' => 'Playtime Store', 'name' => ['en' => 'Toy Train Set', 'ar' => 'مجموعة قطار ألعاب'], 'price' => 27.00, 'quantity' => 10],

            ['store' => 'Active Life', 'name' => ['en' => 'Yoga Mat', 'ar' => 'بساط يوغا'], 'price' => 21.00, 'quantity' => 18],
            ['store' => 'Active Life', 'name' => ['en' => 'Adjustable Dumbbells', 'ar' => 'أثقال يدوية قابلة للتعديل'], 'price' => 55.00, 'quantity' => 9],
            ['store' => 'Peak Sports', 'name' => ['en' => 'Football', 'ar' => 'كرة قدم'], 'price' => 19.00, 'quantity' => 20],
            ['store' => 'Peak Sports', 'name' => ['en' => 'Hiking Backpack', 'ar' => 'حقيبة ظهر للتنزه'], 'price' => 48.00, 'quantity' => 11],
        ];
    }
}
