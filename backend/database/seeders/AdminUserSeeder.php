<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 创建管理员用户
        User::create([
            'name' => '系统管理员',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // 创建测试客户
        User::create([
            'name' => '测试用户',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_active' => true,
            'email_verified_at' => now(),
            'phone' => '13800138000',
            'addresses' => [
                [
                    'name' => '张三',
                    'phone' => '13800138000',
                    'address' => '北京市朝阳区某某街道123号',
                    'city' => '北京',
                    'postal_code' => '100000',
                    'is_default' => true
                ]
            ]
        ]);

        echo "管理员用户创建完成 - admin@example.com / password\n";
        echo "测试用户创建完成 - user@example.com / password\n";
    }
}
