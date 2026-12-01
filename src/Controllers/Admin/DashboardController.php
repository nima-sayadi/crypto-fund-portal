<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Services\FundService;
use App\Services\OrderService;
use App\Services\SupportService;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->page('admin/dashboard', 'پیشخوان', [
            'pendingOrders'       => (new OrderService())->pendingCount(),
            'unreadConversations' => (new SupportService())->unreadConversationCount(),
            'funds'               => (new FundService())->all(),
        ]);
    }
}
