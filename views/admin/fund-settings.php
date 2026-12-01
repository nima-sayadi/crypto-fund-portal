<?php /** Fund settings. Expects $funds, $networks. */ ?>
<form action="/admin/funds" method="post">
    <?= csrf_field() ?>
    <div class="row justify-content-center">
        <?php foreach ($funds as $fund):
            $field = static fn (string $key): string => "funds[{$fund['id']}][$key]";
            $id = (int) $fund['id'];
            ?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="portlet box border shadow">
                    <div class="portlet-heading">
                        <div class="portlet-title"><h2 class="title font-weight-bold">صندوق شماره <?= $id ?></h2></div>
                    </div>
                    <div class="portlet-body">
                        <div class="form-group">
                            <label class="font-weight-bold" for="name-<?= $id ?>">نام صندوق *</label>
                            <input type="text" id="name-<?= $id ?>" name="<?= e($field('name')) ?>" class="form-control" maxlength="100"
                                   value="<?= e($fund['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold" for="description-<?= $id ?>">توضیحات (در لیست صندوق ها نمایش داده می شود)</label>
                            <textarea id="description-<?= $id ?>" name="<?= e($field('description')) ?>" class="form-control" rows="5" maxlength="5000"><?= e($fund['description']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold" for="fee-<?= $id ?>">هزینه ابطال هر واحد (تتر) *</label>
                            <input type="text" id="fee-<?= $id ?>" name="<?= e($field('redemption_fee')) ?>" class="form-control ltr" inputmode="decimal"
                                   value="<?= e(\App\Support\Money::format($fund['redemption_fee'])) ?>" required>
                            <small class="text-muted">برای خرید های جدید اعمال می شود؛ خرید های قبلی با هزینه زمان خرید خود ابطال می شوند.</small>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold" for="address-<?= $id ?>">آدرس کیف پول دریافت تتر</label>
                            <input type="text" id="address-<?= $id ?>" name="<?= e($field('deposit_address')) ?>" class="form-control ltr" maxlength="128"
                                   value="<?= e($fund['deposit_address']) ?>" placeholder="TRxxxxxxxxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold" for="network-<?= $id ?>">شبکه کیف پول</label>
                            <select id="network-<?= $id ?>" name="<?= e($field('deposit_network')) ?>" class="form-control">
                                <option value="">-</option>
                                <?php foreach ($networks as $network): ?>
                                    <option value="<?= e($network) ?>" <?= $fund['deposit_network'] === $network ? 'selected' : '' ?>><?= e($network) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center m-b-20">
        <button type="submit" class="btn btn-lg btn-success btn-round"><i class="icon-check"></i> ذخیره تنظیمات</button>
    </div>
</form>
