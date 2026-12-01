<?php
/**
 * Full details of an order (used in modals and on the admin review page).
 * Expects $order; $order['user_name'] / ['user_email'] are shown when present.
 */

use App\Support\Labels;

$rows = [];
if (isset($order['user_name'])) {
    $rows['کاربر'] = e($order['user_name']) . ' <span class="ltr">(' . e($order['user_email']) . ')</span>';
}
$rows['صندوق'] = e($order['fund_name']);
$rows['نوع درخواست'] = Labels::badge(Labels::ORDER_TYPE, $order['type']);
$rows['تعداد واحد'] = number_format((int) $order['units']);
$rows['NAV در زمان درخواست'] = e(money($order['nav_at_request'])) . ' تتر';
$rows['ترجیح قیمت'] = e(Labels::preference($order['type'], $order['price_preference']));

if ($order['type'] === 'buy') {
    $rows['هزینه ابطال هر واحد'] = e(money($order['redemption_fee_per_unit'])) . ' تتر';
    $rows['کیف پول صندوق (مقصد پرداخت)'] = '<span class="ltr break-all">' . e($order['deposit_address']) . '</span> (' . e($order['deposit_network']) . ')';
    $proofTitle = 'رسید پرداخت کاربر';
} else {
    $rows['کیف پول کاربر (مقصد پرداخت)'] = '<span class="ltr break-all">' . e($order['payout_address']) . '</span> (' . e($order['payout_network']) . ')';
    $proofTitle = 'رسید پرداخت به کاربر';
}

if ($order['status'] === 'approved') {
    $rows['مبلغ کل'] = e(money($order['total_amount'], 2)) . ' تتر';
    if ($order['type'] === 'sell') {
        $rows['هزینه ابطال'] = e(money($order['fee_amount'], 2)) . ' تتر';
        $rows['مبلغ پرداختی به کاربر'] = e(money($order['payout_amount'], 2)) . ' تتر';
    }
}
$rows['تاریخ درخواست'] = e(jdate($order['created_at'], true));
$rows['تاریخ بررسی'] = e(jdate($order['decided_at'], true));
$rows['وضعیت'] = Labels::badge(Labels::STATUS, $order['status']);
?>
<dl class="order-details">
    <?php foreach ($rows as $label => $html): ?>
        <dt><?= e($label) ?></dt>
        <dd><?= $html ?></dd>
    <?php endforeach; ?>

    <?php if ($order['proof_url'] !== null || $order['proof_file'] !== null): ?>
        <dt><?= e($proofTitle) ?></dt>
        <dd>
            <?php if ($order['proof_url'] !== null): ?>
                <a href="<?= e($order['proof_url']) ?>" target="_blank" rel="noopener noreferrer" class="ltr break-all"><?= e($order['proof_url']) ?></a>
            <?php endif; ?>
            <?php if ($order['proof_file'] !== null): ?>
                <a href="/files/receipts/<?= e($order['proof_file']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-info btn-round m-t-10">مشاهده فایل رسید</a>
            <?php endif; ?>
        </dd>
    <?php endif; ?>
</dl>
