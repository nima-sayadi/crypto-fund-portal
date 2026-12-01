<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Http\ValidationException;
use App\Services\FundService;
use App\Services\OrderService;
use App\Services\WalletService;

final class OrderController extends Controller
{
    public function index(): void
    {
        $this->page('user/orders/index', 'درخواست های خرید / فروش', [
            'orders' => (new OrderService())->forUser((int) $this->user()['id']),
        ]);
    }

    public function buyForm(): void
    {
        $this->page('user/orders/buy', 'درخواست خرید', ['funds' => (new FundService())->all()]);
    }

    public function buy(): void
    {
        $this->handleForm(function (): void {
            $fund = $this->selectedFund();
            (new OrderService())->placeBuy($this->user(), $fund, $_POST);
        }, '/dashboard/orders/buy', '/dashboard/orders', 'درخواست خرید شما ثبت شد و پس از بررسی تایید می شود.');
    }

    public function sellForm(): void
    {
        $user = $this->user();
        $orders = new OrderService();
        $funds = (new FundService())->all();

        $available = [];
        foreach ($funds as $fund) {
            $available[$fund['id']] = $orders->availableUnits((int) $user['id'], (int) $fund['id']);
        }

        $this->page('user/orders/sell', 'درخواست فروش', [
            'funds'     => $funds,
            'available' => $available,
            'wallets'   => (new WalletService())->forUser((int) $user['id'], 'approved'),
        ]);
    }

    public function sell(): void
    {
        $this->handleForm(function (): void {
            $fund = $this->selectedFund();
            (new OrderService())->placeSell($this->user(), $fund, $_POST);
        }, '/dashboard/orders/sell', '/dashboard/orders', 'درخواست فروش شما ثبت شد و پس از بررسی تایید می شود.');
    }

    private function selectedFund(): array
    {
        $fund = (new FundService())->find((int) ($_POST['fund_id'] ?? 0));

        return $fund ?? throw new ValidationException('لطفا یک صندوق را انتخاب کنید.');
    }
}
