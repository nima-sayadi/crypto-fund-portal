<?php
/**
 * Radio buttons to pick a fund in the buy/sell forms. Each radio carries the
 * fund's data for public/assets/js/order-form.js.
 * Expects $funds, $selected (fund id), $extra (callable(array $fund): array of data-* values).
 */

use App\Support\Labels;
?>
<div class="row my-3">
    <div class="col-lg-3 col-md-3 col-sm-12">
        <label class="font-weight-bold">* انتخاب صندوق سرمایه گذاری :</label>
    </div>
    <div class="col-lg-9 col-md-9 col-sm-12">
        <div class="input-group text-center justify-content-around fund-picker">
            <?php foreach ($funds as $fund): ?>
                <label class="cursor-pointer <?= e(Labels::RISK_LEVEL[$fund['risk_level']][1]) ?>">
                    <input type="radio" name="fund_id" value="<?= (int) $fund['id'] ?>" class="js-fund-option"
                           data-nav="<?= e($fund['current_nav'] ?? '') ?>"
                           data-report="/dashboard/funds/<?= (int) $fund['id'] ?>"
                        <?php foreach ($extra($fund) as $key => $value): ?>
                            data-<?= e($key) ?>="<?= e($value) ?>"
                        <?php endforeach; ?>
                        <?= (int) $fund['id'] === (int) $selected ? 'checked' : '' ?>>
                    <?= e($fund['name']) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
</div>
