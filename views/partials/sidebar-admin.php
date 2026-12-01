<?php
/** Admin navigation. Expects $user. */

$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$active = static fn (string $prefix, bool $exact = false): string =>
    ($exact ? $path === $prefix : str_starts_with($path, $prefix)) ? 'current' : '';

$items = [
    ['/admin', 'icon-home', 'پیشخوان', true],
    ['/admin/orders', 'fa fa-list-alt', 'درخواست های خرید / فروش', false],
    ['/admin/wallets', 'icon-wallet', 'کیف پول ها', false],
    ['/admin/users', 'icon-user', 'کاربران', false],
    ['/admin/support', 'icon-support', 'تیکت ها', false],
    ['/admin/nav', 'icon-chart', 'ثبت قیمت (NAV)', false],
    ['/admin/funds', 'icon-wrench', 'تنظیمات صندوق ها', false],
    ['/admin/notifications', 'icon-bell', 'اعلانات', false],
];
if ($user['role'] === 'super_admin') {
    array_splice($items, 4, 0, [['/admin/team', 'fa fa-black-tie', 'مدیران', false]]);
}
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
