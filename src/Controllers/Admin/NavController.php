<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Http\ValidationException;
use App\Services\FundService;
use App\Support\Money;

/** Daily NAV entry: pick a date, enter (or correct) each fund's NAV for it. */
final class NavController extends Controller
{
    public function edit(): void
    {
        $date = $this->validDate($_GET['date'] ?? null) ?? today_local();
        $funds = new FundService();

        $previous = [];
        foreach ($funds->all() as $fund) {
            $previous[$fund['id']] = $funds->previousNav((int) $fund['id'], $date);
        }

        $this->page('admin/nav', 'تنظیمات NAV', [
            'date'     => $date,
            'today'    => today_local(),
            'funds'    => $funds->all(),
            'navs'     => $funds->navsOn($date),
            'previous' => $previous,
        ]);
    }

    public function update(): void
    {
        $date = $this->validDate($_POST['date'] ?? null);
        $back = '/admin/nav' . ($date ? "?date=$date" : '');

        $this->handleForm(function () use ($date): void {
            if ($date === null) {
                throw new ValidationException('تاریخ انتخاب شده معتبر نیست.');
            }

            $service = new FundService();
            $entered = is_array($_POST['nav'] ?? null) ? $_POST['nav'] : [];
            $saved = 0;
            foreach ($service->all() as $fund) {
                $raw = trim((string) ($entered[$fund['id']] ?? ''));
                if ($raw === '') {
                    continue;
                }
                $nav = Money::parse($raw) ?? throw new ValidationException("قیمت وارد شده برای «{$fund['name']}» معتبر نیست.");
                $service->saveNav((int) $fund['id'], $date, $nav);
                $saved++;
            }

            if ($saved === 0) {
                throw new ValidationException('حداقل قیمت یک صندوق را وارد کنید.');
            }
        }, $back, $back, 'قیمت ها با موفقیت ثبت شد.');
    }

    private function validDate(mixed $value): ?string
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }
        [$y, $m, $d] = array_map('intval', explode('-', $value));

        return checkdate($m, $d, $y) ? $value : null;
    }
}
