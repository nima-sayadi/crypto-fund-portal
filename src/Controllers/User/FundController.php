<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Services\FundService;

final class FundController extends Controller
{
    public function index(): void
    {
        $this->page('user/funds/index', 'صندوق های سرمایه گذاری', ['funds' => (new FundService())->all()]);
    }

    public function show(int $fundId): void
    {
        $funds = new FundService();
        $fund = $funds->findOrFail($fundId);

        $this->page('user/funds/show', $fund['name'], [
            'fund'    => $fund,
            'returns' => $funds->returns($fund),
            'history' => $funds->navHistory($fundId),
        ]);
    }
}
