<?php /** Funds the investor has orders in. Expects $funds. */ ?>
<div class="container">
    <div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
        <h1>صندوق های من</h1>
    </div>

    <?php if ($funds === []): ?>
        <div class="portlet box border text-center shadow m-auto col-md-6">
            <p class="p-20">شما هنوز در هیچ صندوقی درخواست خرید ثبت نکرده اید.</p>
            <a href="/dashboard/orders/buy" class="btn btn-success btn-round">ثبت درخواست خرید</a>
        </div>
    <?php endif; ?>

    <div class="row user-select-none justify-content-center">
        <?php foreach ($funds as $fund): ?>
            <div class="col-md-3 col-sm-6">
                <div class="pricing-table">
                    <div class="pricing-table-header"><span class="heading"><h3><?= e($fund['name']) ?></h3></span></div>
                    <div class="pricing-table-actions">
                        <a href="/dashboard/statements/<?= (int) $fund['id'] ?>" class="btn btn-block pricing-btn pricing-btn-buy">مشاهده کاردکس</a>
                    </div>
                    <div class="pricing-table-actions p-t-0">
                        <a href="/dashboard/funds/<?= (int) $fund['id'] ?>" class="btn btn-block pricing-btn pricing-btn-secondary">جزئیات / نمودار</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
