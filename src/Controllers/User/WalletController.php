<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Services\WalletService;

final class WalletController extends Controller
{
    public function index(): void
    {
        $this->page('user/wallets/index', 'کیف پول ها', [
            'wallets' => (new WalletService())->forUser((int) $this->user()['id']),
        ]);
    }

    public function create(): void
    {
        $this->page('user/wallets/create', 'افزودن کیف پول', ['networks' => config('networks')]);
    }

    public function store(): void
    {
        $this->handleForm(
            fn () => (new WalletService())->add($this->user(), $_POST),
            '/dashboard/wallets/new',
            '/dashboard/wallets',
            'کیف پول ثبت شد و پس از تایید مدیریت قابل استفاده خواهد بود.'
        );
    }
}
