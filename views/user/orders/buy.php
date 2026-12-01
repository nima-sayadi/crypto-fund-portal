<?php
/** Buy order form. Expects $funds. */

use App\Services\FundService;
use App\View;

View::push('scripts', 'js/order-form.js');
$selected = (int) old('fund_id', (string) ($_GET['fund'] ?? $funds[0]['id'] ?? 0));
$maxKb = (int) config('uploads.max_kb');
?>
<div class="col-lg-8 col-md-12 col-sm-12 mx-auto">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            <div class="portlet-title">
                <h1 class="title text-center font-weight-bold">فرم درخواست خرید (صدور)</h1>
            </div>
        </div>
        <div class="portlet-body">
            <form action="/dashboard/orders/buy" method="post" enctype="multipart/form-data" class="js-order-form" data-type="buy">
                <?= csrf_field() ?>
                <?= View::partial('fund-picker', [
                    'funds'    => $funds,
                    'selected' => $selected,
                    'extra'    => static fn (array $f): array => [
                        'address'   => (string) $f['deposit_address'],
                        'network'   => (string) $f['deposit_network'],
                        'available' => FundService::acceptsOrders($f) ? '1' : '0',
                    ],
                ]) ?>
                <hr>
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <label class="font-weight-bold" for="units">* تعداد واحد جهت خرید :</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-12">
                        <input type="text" name="units" id="units" class="form-control text-center js-units" inputmode="numeric"
                               placeholder="تعداد" value="<?= e(old('units')) ?>" required>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12 text-center">
                        <label class="font-weight-bold">قیمت آخر هر واحد : <span class="text-success"><span class="js-nav">-</span> تتر</span></label>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12 text-center">
                        <a class="btn btn-round btn-warning btn-sm js-report-link" href="#">مشاهده گزارشات صندوق</a>
                    </div>
                </div>
                <hr>
                <div class="input-group justify-content-evenly">
                    <label class="font-weight-bold cursor-pointer">
                        <input type="radio" name="price_preference" value="limit" <?= old('price_preference') === 'limit' ? 'checked' : '' ?>>
                        خرید فقط در این قیمت یا پایین تر از آن
                    </label>
                    <label class="font-weight-bold cursor-pointer">
                        <input type="radio" name="price_preference" value="market" <?= old('price_preference', 'market') === 'market' ? 'checked' : '' ?>>
                        خرید در هر قیمتی
                    </label>
                </div>
                <hr>

                <div class="alert alert-warning text-center d-none js-unavailable">
                    در حال حاضر امکان خرید از این صندوق وجود ندارد (قیمت یا کیف پول صندوق هنوز ثبت نشده است).
                </div>

                <div class="js-payment">
                    <h2 class="text-center mb-2"><strong>آدرس کیف پول صندوق</strong></h2>
                    <div class="alert alert-success fill text-center">
                        <strong class="ltr break-all js-address"></strong><br>
                        <strong>شبکه : <span class="js-network"></span></strong>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 mx-auto">
                        <div class="alert alert-success text-center">
                            دقیقا مبلغ <strong class="text-danger"><span class="js-total">-</span> تتر</strong> را به آدرس بالا ارسال کنید.
                        </div>
                    </div>
                    <hr>
                    <div class="form-group text-center">
                        <label for="proof_url" class="font-weight-bold">لینک تراکنش</label>
                        <input type="url" id="proof_url" name="proof_url" class="form-control text-center ltr" maxlength="500"
                               placeholder="https://tronscan.org/#/transaction/..." value="<?= e(old('proof_url')) ?>">
                    </div>
                    <div class="form-group text-center">
                        <label for="proof_file" class="font-weight-bold">یا تصویر رسید پرداخت (JPG، PNG، WEBP یا PDF، حداکثر <?= $maxKb ?> کیلوبایت)</label>
                        <input type="file" id="proof_file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-lg btn-success btn-round"><i class="icon-check"></i> ثبت درخواست</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
