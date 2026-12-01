<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Services\FundService;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->page('user/dashboard', 'پیشخوان', [
            'funds'             => (new FundService())->all(),
            'profileCompletion' => (int) $this->user()['profile_completion'],
        ]);
    }
}
