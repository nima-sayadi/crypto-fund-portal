<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Services\WalletService;

final class WalletController extends Controller
{
    public function index(): void
    {
        $this->page('admin/wallets', 'کیف پول ها', ['wallets' => (new WalletService())->all()]);
    }

    public function approve(int $id): void
    {
        (new WalletService())->setStatus($id, 'approved');
        redirect_with('/admin/wallets', 'success', 'کیف پول تایید شد.');
    }

    public function reject(int $id): void
    {
        (new WalletService())->setStatus($id, 'rejected');
        redirect_with('/admin/wallets', 'success', 'کیف پول رد شد.');
    }
}
