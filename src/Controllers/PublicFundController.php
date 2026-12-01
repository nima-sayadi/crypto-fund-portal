<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\FundService;
use App\View;

/** Public (no login) fund performance report, e.g. /funds/1. */
final class PublicFundController
{
    public function show(int $fundId): void
    {
        $funds = new FundService();
        $fund = $funds->findOrFail($fundId);

        View::render('funds/report', [
            'title'   => 'گزارشات ' . $fund['name'],
            'fund'    => $fund,
            'returns' => $funds->returns($fund),
            'history' => $funds->navHistory($fundId),
        ], 'public');
    }

    /** Old URLs (/fund1, /fund2, /fund3) redirect permanently to the new ones. */
    public function legacy(int $number): void
    {
        redirect("/funds/$number", 301);
    }
}
