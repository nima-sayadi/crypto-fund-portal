<?php
/** Review an order. Expects $order, $suggestedTotal, $heldUnits. */

use App\Support\Labels;
use App\View;

$isSell = $order['type'] === 'sell';
$maxKb = (int) config('uploads.max_kb');
?>
<div class="col-lg-8 col-md-12 col-sm-12 mx-auto">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            <div class="portlet-title">
                <h1 class="title text-center font-weight-bold">
                    درخواست شماره <?= (int) $order['id'] ?>:
                    <?= e(Labels::ORDER_TYPE[$order['type']][0]) ?> - <?= e($order['user_name']) ?>
                </h1>
            </div>
        </div>
        <div class="portlet-body">
            <?= View::partial('order-details', ['order' => $order]) ?>

            <?php if ($order['status'] === 'pending'): ?>
                <hr>
                <?php if ($isSell): ?>
                    <p class="text-center">
                        واحد های در اختیار کاربر در این صندوق: <strong><?= number_format($heldUnits) ?></strong>.
                        هزینه ابطال هر واحد (بر اساس قدیمی ترین خرید ها - FIFO) هنگام تایید به صورت خودکار از مبلغ کل کسر می شود.
                    </p>
                <?php endif; ?>

                <form action="/admin/orders/<?= (int) $order['id'] ?>/approve" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="form-group text-center">
                        <label class="font-weight-bold" for="total_amount">
                            * مبلغ کل <?= $isSell ? 'فروش' : 'خرید' ?> به تتر (پیش فرض: تعداد × NAV روز درخواست)
                        </label>
                        <p class="text-muted">این مقدار را تنها در صورت نیاز تغییر دهید.</p>
                        <input type="text" id="total_amount" name="total_amount" class="form-control text-center ltr" inputmode="decimal"
                               value="<?= e(old('total_amount', \App\Support\Money::format($suggestedTotal))) ?>" required>
                    </div>
                    <?php if ($isSell): ?>
                        <div class="form-group text-center">
                            <label for="proof_url" class="font-weight-bold">لینک تراکنش پرداخت به کاربر</label>
                            <input type="url" id="proof_url" name="proof_url" class="form-control text-center ltr" maxlength="500"
                                   value="<?= e(old('proof_url')) ?>" placeholder="https://tronscan.org/#/transaction/...">
                        </div>
                        <div class="form-group text-center">
                            <label for="proof_file" class="font-weight-bold">یا تصویر رسید (JPG، PNG، WEBP یا PDF، حداکثر <?= $maxKb ?> کیلوبایت)</label>
                            <input type="file" id="proof_file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        </div>
                    <?php endif; ?>
                    <div class="text-center">
                        <button type="submit" class="btn btn-lg btn-success btn-round js-confirm" data-confirm="این درخواست تایید شود؟">
                            <i class="icon-check"></i> تایید درخواست
                        </button>
                    </div>
                </form>

                <form action="/admin/orders/<?= (int) $order['id'] ?>/reject" method="post" class="text-center m-t-10">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-lg btn-danger btn-round js-confirm" data-confirm="این درخواست رد شود؟">
                        <i class="icon-close"></i> رد درخواست
                    </button>
                </form>
            <?php endif; ?>

            <div class="text-center m-t-20">
                <a href="/admin/orders" class="btn btn-default btn-round">بازگشت به لیست</a>
            </div>
        </div>
    </div>
</div>
