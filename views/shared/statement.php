<?php
/**
 * Per-fund statement ("cardex"). Expects $fund, $summary, $orders and, on the
 * admin side, $investor.
 */

use App\Support\Labels;
?>
<div class="portlet box border text-center shadow m-b-20 mx-auto col-lg-6 col-md-6">
    <h2>نام صندوق : <span class="font-weight-bold"><?= e($fund['name']) ?></span></h2>
    <?php if (isset($investor)): ?>
        <p class="m-0">کاربر: <a href="/admin/users/<?= (int) $investor['id'] ?>"><?= e($investor['name']) ?></a> (<?= e($investor['email']) ?>)</p>
    <?php endif; ?>
</div>

<div class="row justify-content-evenly">
    <div class="portlet box border text-center shadow m-b-20 col-lg-3 col-md-3">
        <h2>مانده واحد ها : <span class="font-weight-bold"><?= number_format($summary['held_units']) ?> واحد</span></h2>
    </div>
    <div class="portlet box border text-center shadow m-b-20 col-lg-3 col-md-3">
        <h2>جمع مبلغ خرید : <span class="font-weight-bold"><?= e(money($summary['total_bought'], 2)) ?> تتر</span></h2>
    </div>
    <div class="portlet box border text-center shadow m-b-20 col-lg-3 col-md-3">
        <h2>جمع مبلغ دریافتی از فروش : <span class="font-weight-bold"><?= e(money($summary['total_sold'], 2)) ?> تتر</span></h2>
        <small>هزینه ابطال پرداخت شده: <?= e(money($summary['total_fees'], 2)) ?> تتر</small>
    </div>
</div>

<div class="portlet box border shadow">
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">نوع درخواست</th>
                    <th class="text-center">تعداد واحد</th>
                    <th class="text-center">NAV زمان درخواست</th>
                    <th class="text-center">مبلغ کل (تتر)</th>
                    <th class="text-center">هزینه ابطال (تتر)</th>
                    <th class="text-center">مبلغ پرداختی به کاربر (تتر)</th>
                    <th class="text-center">مانده واحد ها</th>
                    <th class="text-center">تاریخ درخواست</th>
                    <th class="text-center">تاریخ بررسی</th>
                    <th class="text-center">وضعیت</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="text-center"><?= (int) $order['id'] ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::ORDER_TYPE, $order['type']) ?></td>
                        <td class="text-center"><?= number_format((int) $order['units']) ?></td>
                        <td class="text-center"><?= e(money($order['nav_at_request'])) ?></td>
                        <td class="text-center"><?= e(money($order['total_amount'], 2)) ?></td>
                        <td class="text-center">
                            <?= $order['type'] === 'buy'
                                ? e(money($order['redemption_fee_per_unit'])) . ' <small>برای هر واحد</small>'
                                : e(money($order['fee_amount'], 2)) ?>
                        </td>
                        <td class="text-center"><?= e(money($order['payout_amount'], 2)) ?></td>
                        <td class="text-center"><?= $order['remaining_units'] === null ? '-' : number_format((int) $order['remaining_units']) ?></td>
                        <td class="text-center"><?= e(jdate($order['created_at'])) ?></td>
                        <td class="text-center"><?= e(jdate($order['decided_at'])) ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::STATUS, $order['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
