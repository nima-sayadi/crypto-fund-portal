<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Services\FundService;
use App\Services\OrderService;

/** Per-fund statements (formerly "cardex"): holdings and order history. */
final class StatementController extends Controller
{
    public function index(): void
    {
        $fundIds = (new OrderService())->fundIdsWithOrders((int) $this->user()['id']);
        $funds = array_filter((new FundService())->all(), static fn (array $f): bool => in_array((int) $f['id'], $fundIds, true));

        $this->page('user/statements/index', 'صندوق های من', ['funds' => $funds]);
    }

    public function show(int $fundId): void
    {
        $fund = (new FundService())->findOrFail($fundId);
        $orders = new OrderService();
        $userId = (int) $this->user()['id'];

        $this->page('shared/statement', 'کاردکس ' . $fund['name'], [
            'fund'    => $fund,
            'summary' => $orders->statementSummary($userId, $fundId),
            'orders'  => $orders->forUser($userId, $fundId),
        ]);
    }
}
