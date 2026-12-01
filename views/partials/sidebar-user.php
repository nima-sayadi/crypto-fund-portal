<?php
/** Investor navigation. */

$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$active = static fn (string $prefix, bool $exact = false): string =>
    ($exact ? $path === $prefix : str_starts_with($path, $prefix)) ? 'current' : '';

$items = [
    ['/dashboard', 'icon-home', 'پیشخوان', true],
    ['/dashboard/funds', 'icon-layers', 'صندوق های سرمایه گذاری', false],
    ['/dashboard/statements', 'icon-chart', 'کاردکس (صندوق های من)', false],
    ['/dashboard/orders', 'fa fa-list-alt', 'درخواست های خرید / فروش', false],
    ['/dashboard/wallets', 'icon-wallet', 'کیف پول ها (Wallet)', false],
    ['/dashboard/profile', 'icon-user', 'پروفایل کاربری', false],
    ['/dashboard/notifications', 'icon-bell', 'اعلانات', false],
    ['/dashboard/support', 'icon-support', 'پشتیبانی', false],
];
?>
<ul class="metismenu" id="side-menu">
    <?php foreach ($items as [$href, $icon, $label, $exact]): ?>
        <li>
            <a href="<?= e($href) ?>" class="<?= $active($href, $exact) ?>">
                <i class="<?= e($icon) ?>"></i>
                <span><?= e($label) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
    <li>
        <form action="/logout" method="post" class="logout-form">
            <?= csrf_field() ?>
            <button type="submit"><i class="icon-power"></i> <span>خروج</span></button>
        </form>
    </li>
</ul>
