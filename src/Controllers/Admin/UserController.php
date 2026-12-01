<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Database;
use App\Http\HttpException;
use App\Services\FundService;
use App\Services\OrderService;
use App\Services\ProfileService;
use App\Services\WalletService;

/** Investor accounts. */
final class UserController extends Controller
{
    public function index(): void
    {
        $this->page('admin/users/index', 'کاربران', [
            'users' => Database::connection()->all("SELECT * FROM users WHERE role = 'user' ORDER BY id DESC"),
        ]);
    }

    public function show(int $id): void
    {
        $investor = $this->findInvestor($id);
        $fundIds = (new OrderService())->fundIdsWithOrders($id);

        $this->page('admin/users/show', 'جزئیات کاربر', [
            'investor'  => $investor,
            'questions' => ProfileService::QUESTIONS,
            'answers'   => ProfileService::answers($investor),
            'funds'     => (new FundService())->all(),
            'fundIds'   => $fundIds,
            'wallets'   => (new WalletService())->forUser($id, 'approved'),
        ]);
    }

    public function statement(int $id, int $fundId): void
    {
        $investor = $this->findInvestor($id);
        $fund = (new FundService())->findOrFail($fundId);
        $orders = new OrderService();

        $this->page('shared/statement', 'کاردکس کاربر', [
            'fund'     => $fund,
            'investor' => $investor,
            'summary'  => $orders->statementSummary($id, $fundId),
            'orders'   => $orders->forUser($id, $fundId),
        ]);
    }

    private function findInvestor(int $id): array
    {
        return Database::connection()->first("SELECT * FROM users WHERE id = ? AND role = 'user'", [$id])
            ?? throw new HttpException(404);
    }
}
