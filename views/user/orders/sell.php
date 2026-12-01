<?php
/** Sell order form. Expects $funds, $available (fund id => sellable units), $wallets (approved). */

use App\View;

View::push('scripts', 'js/order-form.js');
$selected = (int) old('fund_id', (string) ($_GET['fund'] ?? $funds[0]['id'] ?? 0));
?>
<div class="col-lg-8 col-md-12 col-sm-12 mx-auto">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            <div class="portlet-title">
                <h1 class="title text-center font-weight-bold">فرم درخواست فروش (ابطال)</h1>
            </div>
        </div>
        <div class="portlet-body">
            <form action="/dashboard/orders/sell" method="post" class="js-order-form" data-type="sell">
                <?= csrf_field() ?>
                <?= View::partial('fund-picker', [
                    'funds'    => $funds,
                    'selected' => $selected,
                    'extra'    => static fn (array $f): array => ['holding' => (string) ($available[$f['id']] ?? 0)],
                ]) ?>
                <hr>
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <label class="font-weight-bold" for="units">* تعداد واحد جهت فروش :</label>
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
                <div class="row mt-2">
                    <div class="col-lg-4 col-md-4 col-sm-7 font-weight-bold">موجودی قابل فروش شما در این صندوق :</div>
                    <div class="col-lg-3 col-md-3 col-sm-5">
                        <span class="label label-secondary"><strong class="js-holding">0</strong> واحد</span>
                    </div>
                </div>
                <p class="text-muted m-t-10">
                    ارزش تقریبی: <span class="js-total">-</span> تتر. هزینه ابطال هنگام تایید از این مبلغ کسر می شود.
                </p>
                <hr>
                <div class="input-group justify-content-evenly">
                    <label class="font-weight-bold cursor-pointer">
                        <input type="radio" name="price_preference" value="limit" <?= old('price_preference') === 'limit' ? 'checked' : '' ?>>
                        فروش فقط در این قیمت یا بالاتر از آن
                    </label>
                    <label class="font-weight-bold cursor-pointer">
                        <input type="radio" name="price_preference" value="market" <?= old('price_preference', 'market') === 'market' ? 'checked' : '' ?>>
                        فروش در هر قیمتی
                    </label>
                </div>
                <hr>

                <?php if ($wallets === []): ?>
                    <div class="alert alert-warning text-center">
                        برای فروش، ابتدا باید یک کیف پول ثبت کنید و منتظر تایید آن بمانید.
                        <a href="/dashboard/wallets/new" class="btn btn-sm btn-primary btn-round">افزودن کیف پول</a>
                    </div>
                <?php else: ?>
                    <h3 class="mb-3 text-center">کیف پول دریافت وجه را انتخاب کنید. برای افزودن کیف پول جدید به بخش «کیف پول ها» بروید.</h3>
                    <div class="form-group text-center mb-4">
                        <select class="form-control select2" name="wallet_id" required>
                            <option value="">* انتخاب کنید</option>
                            <?php foreach ($wallets as $wallet): ?>
                                <option value="<?= (int) $wallet['id'] ?>" <?= old('wallet_id') === (string) $wallet['id'] ? 'selected' : '' ?>>
                                    <?= e($wallet['address']) ?> (<?= e($wallet['network']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-lg btn-success btn-round"><i class="icon-check"></i> ثبت درخواست</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
