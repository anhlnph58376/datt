<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MessageController extends Controller
{
    public function index()
    {
        $conversations = [
            [
                'id' => 1,
                'user' => ['name' => 'Arben Gashi', 'avatar' => null, 'status' => 'online'],
                'last_message' => 'Xin chào, khi nào Jordan 1 Lost & Found được nhập lại?',
                'time' => '2 phút trước',
                'unread' => 2,
                'priority' => true,
                'order_id' => 'ORD-10234',
                'messages' => [
                    ['id' => 1, 'sender' => 'user', 'text' => 'Xin chào!', 'time' => '10:00'],
                    ['id' => 2, 'sender' => 'user', 'text' => 'Xin chào, khi nào Jordan 1 Lost & Found được nhập lại?', 'time' => '10:01'],
                    ['id' => 3, 'sender' => 'admin', 'text' => 'Chào Arben! Dự kiến tuần sau sẽ có hàng. Chúng tôi có thể thông báo cho bạn nếu bạn muốn.', 'time' => '10:05'],
                ]
            ],
            [
                'id' => 2,
                'user' => ['name' => 'Besnik Hoxha', 'avatar' => null, 'status' => 'offline'],
                'last_message' => 'Tôi nhận sai kích cỡ cho đơn hàng #1245.',
                'time' => '1 giờ trước',
                'unread' => 0,
                'priority' => false,
                'order_id' => 'ORD-1245',
                'messages' => [
                    ['id' => 1, 'sender' => 'user', 'text' => 'Tôi nhận sai kích cỡ cho đơn hàng #1245.', 'time' => '09:15'],
                    ['id' => 2, 'sender' => 'admin', 'text' => 'Xin chào Besnik, rất tiếc về điều này. Bạn có thể gửi ảnh nhãn không?', 'time' => '09:20'],
                    ['id' => 3, 'sender' => 'user', 'text' => 'Đây ạ. Nhãn ghi US 9 nhưng tôi đặt US 10.', 'time' => '09:25'],
                ]
            ],
            [
                'id' => 3,
                'user' => ['name' => 'Edona Berisha', 'avatar' => null, 'status' => 'online'],
                'last_message' => 'Cảm ơn vì giao hàng nhanh!',
                'time' => '3 giờ trước',
                'unread' => 0,
                'priority' => false,
                'order_id' => 'ORD-15678',
                'messages' => [
                    ['id' => 1, 'sender' => 'user', 'text' => 'Cảm ơn vì giao hàng nhanh!', 'time' => 'Hôm qua'],
                ]
            ],
            [
                'id' => 4,
                'user' => ['name' => 'Dardan Krasniqi', 'avatar' => null, 'status' => 'away'],
                'last_message' => 'Nike Air Max 90 có size 43 không?',
                'time' => 'Hôm qua',
                'unread' => 1,
                'priority' => false,
                'order_id' => 'ORD-18901',
                'messages' => [
                    ['id' => 1, 'sender' => 'user', 'text' => 'Nike Air Max 90 có size 43 không?', 'time' => 'Hôm qua'],
                ]
            ]
        ];

        $stats = [
            'open_tickets' => 12,
            'closed_tickets' => 450,
            'avg_response' => '14 phút',
            'active_chats' => 5
        ];

        return Inertia::render('Admin/Messages/Index', [
            'conversations' => $conversations,
            'stats' => $stats
        ]);
    }
}
