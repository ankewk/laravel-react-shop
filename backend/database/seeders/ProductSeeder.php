<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 获取所有分类
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            echo "请先运行 CategorySeeder\n";
            return;
        }

        $products = [
            // 电子产品
            [
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'description' => 'Apple最新旗舰智能手机，配备A17 Pro芯片，钛金属材质，专业级摄像头系统。',
                'short_description' => 'Apple最新旗舰智能手机',
                'price' => 8999.00,
                'sale_price' => 8499.00,
                'sku' => 'IPHONE15PRO-256GB-BLUE',
                'stock_quantity' => 50,
                'category_id' => $categories->where('slug', 'electronics')->first()->id,
                'images' => [
                    'https://example.com/images/iphone15pro-1.jpg',
                    'https://example.com/images/iphone15pro-2.jpg'
                ],
                'weight' => 187.0,
                'dimensions' => '146.6 x 70.6 x 8.25 mm',
                'is_active' => true,
            ],
            [
                'name' => 'MacBook Air M3',
                'slug' => 'macbook-air-m3',
                'description' => '配备M3芯片的超轻薄笔记本电脑，续航长达18小时，13.6英寸液体视网膜显示屏。',
                'short_description' => '配备M3芯片的超轻薄笔记本',
                'price' => 9499.00,
                'sku' => 'MACBOOK-AIR-M3-256GB',
                'stock_quantity' => 30,
                'category_id' => $categories->where('slug', 'electronics')->first()->id,
                'weight' => 1240.0,
                'dimensions' => '304.1 x 215.0 x 11.3 mm',
                'is_active' => true,
            ],
            
            // 服装鞋帽
            [
                'name' => '纯棉休闲T恤',
                'slug' => 'cotton-casual-tshirt',
                'description' => '100%纯棉面料，舒适透气，经典圆领设计，多色可选，适合日常休闲穿着。',
                'short_description' => '100%纯棉休闲T恤',
                'price' => 89.00,
                'sale_price' => 69.00,
                'sku' => 'TSHIRT-COTTON-WHITE-L',
                'stock_quantity' => 100,
                'category_id' => $categories->where('slug', 'clothing')->first()->id,
                'weight' => 200.0,
                'is_active' => true,
            ],
            [
                'name' => '运动休闲鞋',
                'slug' => 'sports-casual-shoes',
                'description' => '轻便透气的运动休闲鞋，适合跑步和日常穿着，防滑耐磨鞋底。',
                'short_description' => '轻便透气运动鞋',
                'price' => 299.00,
                'sku' => 'SHOES-SPORTS-BLACK-42',
                'stock_quantity' => 75,
                'category_id' => $categories->where('slug', 'clothing')->first()->id,
                'weight' => 800.0,
                'is_active' => true,
            ],

            // 家居用品
            [
                'name' => '北欧风格台灯',
                'slug' => 'nordic-style-lamp',
                'description' => '简约北欧设计风格台灯，原木底座配白色灯罩，护眼LED光源，适合卧室书房。',
                'short_description' => '简约北欧风格护眼台灯',
                'price' => 199.00,
                'sku' => 'LAMP-NORDIC-WHITE',
                'stock_quantity' => 60,
                'category_id' => $categories->where('slug', 'home')->first()->id,
                'weight' => 1200.0,
                'dimensions' => '25 x 25 x 45 cm',
                'is_active' => true,
            ],
            [
                'name' => '智能扫地机器人',
                'slug' => 'smart-robot-vacuum',
                'description' => '全自动智能扫地机器人，支持APP控制，自动回充，LDS激光导航，适合各种地面。',
                'short_description' => '智能扫地机器人',
                'price' => 1299.00,
                'sale_price' => 999.00,
                'sku' => 'ROBOT-VACUUM-BLACK',
                'stock_quantity' => 25,
                'category_id' => $categories->where('slug', 'home')->first()->id,
                'weight' => 3500.0,
                'dimensions' => '35 x 35 x 9.6 cm',
                'is_active' => true,
            ],

            // 图书音像
            [
                'name' => '《深入理解计算机系统》',
                'slug' => 'computer-systems-book',
                'description' => '计算机科学经典教材，深入讲解计算机系统的工作原理，程序员必读书籍。',
                'short_description' => '计算机科学经典教材',
                'price' => 139.00,
                'sku' => 'BOOK-CSAPP-CN',
                'stock_quantity' => 200,
                'category_id' => $categories->where('slug', 'books')->first()->id,
                'weight' => 1100.0,
                'is_active' => true,
            ],

            // 运动户外
            [
                'name' => '专业瑜伽垫',
                'slug' => 'professional-yoga-mat',
                'description' => 'TPE环保材质瑜伽垫，防滑耐用，6mm厚度提供舒适支撑，适合各种瑜伽练习。',
                'short_description' => 'TPE环保瑜伽垫',
                'price' => 128.00,
                'sku' => 'YOGA-MAT-PURPLE-6MM',
                'stock_quantity' => 80,
                'category_id' => $categories->where('slug', 'sports')->first()->id,
                'weight' => 1000.0,
                'dimensions' => '183 x 61 x 0.6 cm',
                'is_active' => true,
            ],

            // 美妆护肤
            [
                'name' => '保湿面霜',
                'slug' => 'moisturizing-face-cream',
                'description' => '深层保湿面霜，富含透明质酸和维生素E，适合各种肌肤类型，提供24小时保湿。',
                'short_description' => '深层保湿面霜',
                'price' => 258.00,
                'sale_price' => 199.00,
                'sku' => 'CREAM-MOIST-50ML',
                'stock_quantity' => 120,
                'category_id' => $categories->where('slug', 'beauty')->first()->id,
                'weight' => 80.0,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        echo "产品数据创建完成 - " . count($products) . " 个产品\n";
    }
}
