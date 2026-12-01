<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Services\OrderService;
use App\Support\Money;

final class OrderController extends Controller
{
    public function index(): void
    {
        $this->page('admin/orders/index', 'درخواست ها', ['orders' => (new OrderService())->all()]);
    }

    public function show(int $id): void
    {
        $orders = new OrderService();
        $order = $orders->findWithDetails($id);

        $this->page('admin/orders/show', 'رسیدگی به درخواست', [
            'order'          => $order,
            'suggestedTotal' => Money::mul($order['nav_at_request'], (int) $order['units']),
            'heldUnits'      => $orders->heldUnits((int) $order['user_id'], (int) $order['fund_id']),
        ]);
    }

    public function approve(int $id): void
    {
        $this->handleForm(
            fn () => (new OrderService())->approve($id, $this->user(), $_POST),
            "/admin/orders/$id",
            '/admin/orders',
            "درخواست شماره $id تایید شد."
        );
    }

    public function reject(int $id): void
    {
        $this->handleForm(
            fn () => (new OrderService())->reject($id, $this->user()),
            "/admin/orders/$id",
            '/admin/orders',
            "درخواست شماره $id رد شد."
        );
    }
}
