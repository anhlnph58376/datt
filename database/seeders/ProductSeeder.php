<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menCategory = Category::firstOrCreate(['name' => 'Nam'], ['image' => '/assets/images/categories/men.png']);
        $womenCategory = Category::firstOrCreate(['name' => 'Nữ'], ['image' => '/assets/images/categories/women.png']);

        $nike = Brand::firstOrCreate(['name' => 'Nike'], ['logo' => '/assets/images/brands/Nike.png']);
        $jordan = Brand::firstOrCreate(['name' => 'Jordan'], ['logo' => '/assets/images/brands/Jordan.png']);
        $adidas = Brand::firstOrCreate(['name' => 'Adidas'], ['logo' => '/assets/images/brands/Adidas.png']);

        $products = [
            [
                'name' => 'Nike Air Force 1 Low',
                'description' => 'Phiên bản cổ điển với đệm êm ái, thiết kế tối giản và chất liệu bền bỉ.',
                'price' => 2890000,
                'sale_price' => 2490000,
                'image' => '/assets/images/promo/new-releases.jpg',
                'stock' => 45,
                'category_id' => $menCategory->id,
                'brand_id' => $nike->id,
                'images' => [
                    '/assets/images/promo/new-releases.jpg',
                    '/assets/images/promo/explore-shop.jpg'
                ],
                'colors' => ['Trắng', 'Đen'],
                'sizes' => ['39', '40', '41', '42', '43'],
                'clicks' => 0,
            ],
            [
                'name' => 'Jordan Air Retro',
                'description' => 'Giày high-top cá tính, phù hợp phong cách streetwear và bộ sưu tập giới hạn.',
                'price' => 3990000,
                'sale_price' => 3490000,
                'image' => '/assets/images/promo/explore-shop.jpg',
                'stock' => 30,
                'category_id' => $menCategory->id,
                'brand_id' => $jordan->id,
                'images' => [
                    '/assets/images/promo/explore-shop.jpg',
                    '/assets/images/promo/new-releases.jpg'
                ],
                'colors' => ['Đen', 'Xanh'],
                'sizes' => ['40', '41', '42', '43', '44'],
                'clicks' => 0,
            ],
            [
                'name' => 'Adidas Runner X',
                'description' => 'Giày chạy bộ thời trang với kết cấu lưới thoáng khí và đế cao su mềm mại.',
                'price' => 2390000,
                'sale_price' => 2190000,
                'image' => '/assets/images/promo/new-releases.jpg',
                'stock' => 52,
                'category_id' => $womenCategory->id,
                'brand_id' => $adidas->id,
                'images' => [
                    '/assets/images/promo/new-releases.jpg',
                    '/assets/images/promo/explore-shop.jpg'
                ],
                'colors' => ['Hồng', 'Trắng'],
                'sizes' => ['36', '37', '38', '39', '40'],
                'clicks' => 0,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate([
                'name' => $product['name'],
            ], $product);
        }
    }
}
