<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => '电子产品',
                'slug' => 'electronics',
                'description' => '各种电子设备和数码产品',
                'is_active' => true,
            ],
            [
                'name' => '服装鞋帽',
                'slug' => 'clothing',
                'description' => '时尚服装、鞋子和配饰',
                'is_active' => true,
            ],
            [
                'name' => '家居用品',
                'slug' => 'home',
                'description' => '家具、装饰品和生活用品',
                'is_active' => true,
            ],
            [
                'name' => '图书音像',
                'slug' => 'books',
                'description' => '书籍、音乐和影视产品',
                'is_active' => true,
            ],
            [
                'name' => '运动户外',
                'slug' => 'sports',
                'description' => '体育用品和户外装备',
                'is_active' => true,
            ],
            [
                'name' => '美妆护肤',
                'slug' => 'beauty',
                'description' => '化妆品和护肤产品',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        echo "分类数据创建完成 - " . count($categories) . " 个分类\n";
    }
}
