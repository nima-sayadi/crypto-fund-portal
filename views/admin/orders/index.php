<?php
/** All orders. Expects $orders. */

use App\Support\Labels;
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="fa fa-list-alt"></i> لیست درخواست های خرید / فروش</h1></div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">نوع درخواست</th>
                    <th class="text-center">کاربر</th>
                    <th class="text-center">صندوق</th>
                    <th class="text-center">تعداد واحد</th>
                    <th class="text-center">تاریخ درخواست</th>
                    <th class="text-center">تاریخ بررسی</th>
                    <th class="text-center">وضعیت</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="text-center"><?= (int) $order['id'] ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::ORDER_TYPE, $order['type']) ?></td>
                        <td class="text-center">
                            <a class="font-weight-bold" href="/admin/users/<?= (int) $order['user_id'] ?>"><?= e($order['user_name']) ?></a><br>
                            <small class="ltr"><?= e($order['user_email']) ?></small>
                        </td>
                        <td class="text-center"><?= e($order['fund_name']) ?></td>
                        <td class="text-center"><?= number_format((int) $order['units']) ?></td>
                        <td class="text-center"><?= e(jdate($order['created_at'])) ?></td>
                        <td class="text-center"><?= e(jdate($order['decided_at'])) ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::STATUS, $order['status']) ?></td>
                        <td class="text-center">
                            <a href="/admin/orders/<?= (int) $order['id'] ?>" class="btn btn-md btn-round <?= $order['status'] === 'pending' ? 'btn-warning' : 'btn-secondary' ?>">
                                <?= $order['status'] === 'pending' ? 'رسیدگی' : 'جزئیات' ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
