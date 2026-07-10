<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use App\Models\HomeSetting;
use Illuminate\Support\Facades\Hash;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Khách hàng mẫu
        User::firstOrCreate(['email' => 'khachhang@gmail.com'], [
            'name' => 'Khách hàng mẫu',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 3. Danh mục (cố định)
        $men = Category::firstOrCreate(['name' => 'Nam'], ['image' => '/assets/images/categories/men.png']);
        $women = Category::firstOrCreate(['name' => 'Nữ'], ['image' => '/assets/images/categories/women.png']);

        // 4. Thương hiệu (cố định)
        $brands = [
            ['name' => 'Nike', 'logo' => '/assets/images/brands/Nike.png'],
            ['name' => 'Jordan', 'logo' => '/assets/images/brands/Jordan.png'],
            ['name' => 'Adidas', 'logo' => '/assets/images/brands/Adidas.png'],
            ['name' => 'Gucci', 'logo' => '/assets/images/brands/Gucci.png'],
            ['name' => 'Hermes', 'logo' => '/assets/images/brands/Hermes.png'],
            ['name' => 'Chanel', 'logo' => '/assets/images/brands/Chanel.png'],
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate(['name' => $brand['name']], ['logo' => $brand['logo']]);
        }

        // 5. Cài đặt trang chủ (cố định, placeholder tiếng Việt)
        HomeSetting::firstOrCreate(['key' => 'hero_slider'], ['value' => [
            [
                'product_id' => null,
                'title' => '*TIÊU ĐỀ SẢN PHẨM*',
                'price' => '*GIÁ*',
                'category' => '*DANH MỤC NAM/NỮ*',
                'image' => null,
                'brand_ids' => [],
                'is_active' => true,
            ]
        ]]);

        HomeSetting::firstOrCreate(['key' => 'about_us'], ['value' => [
            'title_line_1' => '*VIẾT CÂU CHUYỆN',
            'title_line_2' => 'CỦA BẠN*',
            'description' => '*HÃY VIẾT CÂU CHUYỆN THƯƠNG HIỆU CỦA BẠN, LÀ CHÍNH MÌNH*',
            'image' => null,
            'stats' => [
                ['label' => 'Năm kinh nghiệm', 'value' => '*00*'],
                ['label' => 'Khách hàng hài lòng', 'value' => '*00*'],
            ]
        ]]);
    }
}
