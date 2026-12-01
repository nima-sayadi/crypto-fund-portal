<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Http\ValidationException;
use App\Services\FundService;
use App\Support\Money;

/** Fund names, descriptions, redemption fees and deposit wallets. */
final class FundSettingsController extends Controller
{
    public function edit(): void
    {
        $this->page('admin/fund-settings', 'تنظیمات صندوق ها', [
            'funds'    => (new FundService())->all(),
            'networks' => config('networks'),
        ]);
    }

    public function update(): void
    {
        $this->handleForm(function (): void {
            $service = new FundService();
            $input = is_array($_POST['funds'] ?? null) ? $_POST['funds'] : [];

            $validated = [];
            foreach ($service->all() as $fund) {
                $validated[$fund['id']] = $this->validate($fund, is_array($input[$fund['id']] ?? null) ? $input[$fund['id']] : []);
            }
            foreach ($validated as $fundId => $settings) {
                $service->updateSettings((int) $fundId, $settings);
            }
        }, '/admin/funds', '/admin/funds', 'تنظیمات صندوق ها ذخیره شد.');
    }

    private function validate(array $fund, array $input): array
    {
        $text = static fn (string $key): string => trim(is_string($input[$key] ?? null) ? $input[$key] : '');

        $name = $text('name');
        if ($name === '' || mb_strlen($name) > 100) {
            throw new ValidationException("نام صندوق «{$fund['name']}» را وارد کنید (حداکثر ۱۰۰ کاراکتر).");
        }

        $fee = Money::parse($text('redemption_fee'));
        if ($fee === null) {
            throw new ValidationException("هزینه ابطال «{$name}» باید یک عدد معتبر باشد.");
        }

        $address = $text('deposit_address');
        $network = $text('deposit_network');
        if ($address !== '' && !preg_match('/^[A-Za-z0-9:_-]{20,128}$/', $address)) {
            throw new ValidationException("آدرس کیف پول «{$name}» معتبر نیست.");
        }
        if ($network !== '' && !in_array($network, config('networks'), true)) {
            throw new ValidationException("شبکه کیف پول «{$name}» معتبر نیست.");
        }

        return [
            'name'            => $name,
            'description'     => $text('description') === '' ? null : mb_substr($text('description'), 0, 5000),
            'redemption_fee'  => $fee,
            'deposit_address' => $address === '' ? null : $address,
            'deposit_network' => $network === '' ? null : $network,
        ];
    }
}
