<?php
/** Investor's orders. Expects $orders. */

use App\Support\Labels;
use App\View;
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title">
            <h1 class="title"><i class="fa fa-list-alt"></i> لیست درخواست های خرید / فروش</h1>
        </div>
        <hr>
        <div class="mb-3 d-flex gap-2">
            <a href="/dashboard/orders/buy" class="btn btn-lg btn-round btn-success">ثبت درخواست خرید</a>
            <a href="/dashboard/orders/sell" class="btn btn-lg btn-round btn-danger">ثبت درخواست فروش</a>
        </div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">صندوق</th>
                    <th class="text-center">نوع درخواست</th>
                    <th class="text-center">تعداد واحد</th>
                    <th class="text-center">تاریخ درخواست</th>
                    <th class="text-center">تاریخ بررسی</th>
                    <th class="text-center">جزئیات</th>
                    <th class="text-center">وضعیت</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="text-center"><?= (int) $order['id'] ?></td>
                        <td class="text-center"><?= e($order['fund_name']) ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::ORDER_TYPE, $order['type']) ?></td>
                        <td class="text-center"><?= number_format((int) $order['units']) ?></td>
                        <td class="text-center"><?= e(jdate($order['created_at'])) ?></td>
                        <td class="text-center"><?= e(jdate($order['decided_at'])) ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-md btn-secondary btn-round" data-bs-toggle="modal" data-bs-target="#order-<?= (int) $order['id'] ?>">مشاهده</button>
                        </td>
                        <td class="text-center"><?= Labels::badge(Labels::STATUS, $order['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($orders as $order): ?>
    <div id="order-<?= (int) $order['id'] ?>" class="modal fade text-right" role="dialog" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title">جزئیات درخواست شماره <?= (int) $order['id'] ?></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                </div>
                <div class="modal-body"><?= View::partial('order-details', ['order' => $order]) ?></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-round" data-bs-dismiss="modal">بستن</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
