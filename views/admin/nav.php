<?php
/**
 * Daily NAV entry. Expects $date (Y-m-d), $today, $funds, $navs (fund id => nav|null),
 * $previous (fund id => [nav_date, nav]|null).
 */

use App\Support\Money;
use App\View;

View::push('styles', 'vendor/persian-datepicker/persian-datepicker.min.css');
View::push('scripts', 'vendor/persian-date/persian-date.min.js');
View::push('scripts', 'vendor/persian-datepicker/persian-datepicker.min.js');
View::push('scripts', 'js/nav-settings.js');
?>
<form action="/admin/nav" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="date" value="<?= e($date) ?>">

    <div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
        <h2>تاریخ مورد نظر را انتخاب کنید</h2>
        <div class="input-group">
            <span class="input-group-addon"><i class="icon-calendar"></i></span>
            <input type="text" class="form-control text-center font-weight-bold js-nav-date normal" readonly
                   data-date="<?= e($date) ?>" data-max-date="<?= e($today) ?>">
        </div>
        <p class="m-t-10 m-b-0">تاریخ انتخاب شده: <strong><?= e(jdate($date)) ?></strong></p>
    </div>

    <div class="row justify-content-around m-t-40">
        <?php foreach ($funds as $fund):
            $nav = $navs[$fund['id']];
            $prev = $previous[$fund['id']];
            $change = ($nav !== null && $prev !== null) ? Money::percentChange($nav, $prev['nav']) : null;
            ?>
            <div class="portlet box border text-center shadow m-b-20 col-md-3">
                <h2>قیمت NAV <?= e($fund['name']) ?></h2>
                <hr>
                <input type="text" name="nav[<?= (int) $fund['id'] ?>]" class="form-control text-center ltr" inputmode="decimal"
                       value="<?= e(old("nav[{$fund['id']}]", $nav === null ? '' : Money::format($nav))) ?>" placeholder="تتر">
                <hr>
                <?php if ($prev !== null): ?>
                    <h3>
                        قیمت قبلی (<?= e(jdate($prev['nav_date'])) ?>): <b><?= e(money($prev['nav'])) ?> تتر</b>
                        <?php if ($change !== null): ?>
                            <br>تغییر:
                            <span dir="ltr" class="font-weight-bold <?= (float) $change > 0 ? 'text-success' : ((float) $change < 0 ? 'text-danger' : '') ?>">
                                <?= (float) $change > 0 ? '+' : '' ?><?= e($change) ?>%
                            </span>
                        <?php endif; ?>
                    </h3>
                <?php else: ?>
                    <h3>قیمت قبلی ثبت نشده است.</h3>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center">
        <p>فیلد های خالی تغییری ایجاد نمی کنند. قیمت آخرین تاریخ ثبت شده، قیمت فعلی صندوق خواهد بود.</p>
        <button type="submit" class="btn btn-lg btn-success btn-round"><i class="icon-check"></i> ثبت قیمت ها</button>
    </div>
</form>
