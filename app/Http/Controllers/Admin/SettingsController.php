<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'store' => [
                'name' => 'Cửa hàng của tôi',          // Tên cửa hàng mặc định
                'logo' => '/assets/images/logo.png',
                'currency' => 'VND',                   // Đơn vị tiền tệ Việt Nam
                'timezone' => 'Asia/Ho_Chi_Minh'       // Múi giờ Việt Nam
            ],
            'appearance' => [
                'mode' => 'dark',
                'accent_color' => '#E5FF45',
                'sidebar_style' => 'glass'
            ],
            'notifications' => [
                'email_orders' => true,
                'email_stock' => true,
                'sms_orders' => false,
                'marketing' => true
            ],
            'payment' => [
                'stripe_enabled' => true,
                'paypal_enabled' => true,
                'tax_rate' => 10                      // Thuế VAT (VN thường 10%)
            ],
            'shipping' => [
                'free_threshold' => 500000,           // Miễn phí vận chuyển từ 500.000 VND
                'standard_rate' => 30000              // Phí vận chuyển tiêu chuẩn 30.000 VND
            ]
        ];

        $team = [
            ['id' => 1, 'name' => 'Admin User', 'email' => 'admin@gmail.com', 'role' => 'Quản trị viên'],
            ['id' => 2, 'name' => 'Support Team', 'email' => 'support@gmail.com', 'role' => 'Quản lý'],
        ];

        return Inertia::render('Admin/Settings/Index', [
            'settings' => $settings,
            'team' => $team
        ]);
    }

    public function update(Request $request)
    {
        // Trong ứng dụng thực tế, bạn sẽ lưu vào bảng cài đặt hoặc file .env
        // Ở đây mô phỏng thành công để hệ thống hoạt động
        return back()->with('success', 'Đã cập nhật cài đặt thành công.');
    }
}
