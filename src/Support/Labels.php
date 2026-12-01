<?php

declare(strict_types=1);

namespace App\Support;

/** Persian display labels and badge classes for stored enum values. */
final class Labels
{
    public const STATUS = [
        'pending'  => ['درانتظار', 'label-warning'],
        'approved' => ['تایید شده', 'label-success'],
        'rejected' => ['تایید نشده', 'label-danger'],
    ];

    public const ORDER_TYPE = [
        'buy'  => ['خرید (صدور)', 'label-success'],
        'sell' => ['فروش (ابطال)', 'label-danger'],
    ];

    public const PRICE_PREFERENCE = [
        'buy'  => ['market' => 'خرید در هر قیمتی', 'limit' => 'خرید فقط در این قیمت یا پایین تر از آن'],
        'sell' => ['market' => 'فروش در هر قیمتی', 'limit' => 'فروش فقط در این قیمت یا بالاتر از آن'],
    ];

    public const RISK_LEVEL = [
        'low'    => ['کم ریسک', 'text-success'],
        'medium' => ['ریسک متوسط', 'text-warning'],
        'high'   => ['پر ریسک', 'text-danger'],
    ];

    public const ROLE = [
        'user'        => 'سرمایه گذار',
        'admin'       => 'مدیر',
        'super_admin' => 'مدیر ارشد',
    ];

    /** A coloured badge for a status/type value. */
    public static function badge(array $map, string $value): string
    {
        [$text, $class] = $map[$value] ?? [$value, 'label-default'];

        return '<span class="label ' . e($class) . '">' . e($text) . '</span>';
    }

    public static function preference(string $orderType, string $preference): string
    {
        return self::PRICE_PREFERENCE[$orderType][$preference] ?? $preference;
    }
}
