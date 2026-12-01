<?php /** Add a payout wallet. Expects $networks. */ ?>
<div class="col-lg-8 col-md-12 col-sm-12 mx-auto">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            <div class="portlet-title"><h1 class="title"><i class="icon-wallet"></i> افزودن کیف پول جدید</h1></div>
        </div>
        <div class="portlet-body">
            <form action="/dashboard/wallets" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="address" class="font-weight-bold">* آدرس کیف پول</label>
                    <input type="text" id="address" name="address" class="form-control text-center ltr" maxlength="128"
                           value="<?= e(old('address')) ?>" required>
                </div>
                <div class="form-group">
                    <label for="network" class="font-weight-bold">* شبکه</label>
                    <select id="network" name="network" class="form-control" required>
                        <?php foreach ($networks as $network): ?>
                            <option value="<?= e($network) ?>" <?= old('network') === $network ? 'selected' : '' ?>><?= e($network) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-lg btn-success btn-round"><i class="icon-check"></i> ثبت و ارسال اطلاعات</button>
                    <a href="/dashboard/wallets" class="btn btn-lg btn-warning btn-round">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>
