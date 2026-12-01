<?php
/** Fund list. Expects $funds. */

use App\Services\FundService;
use App\Support\Labels;
?>
<div class="container">
    <div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
        <h1>صندوق های سرمایه گذاری</h1>
    </div>

    <div class="row user-select-none justify-content-center">
        <?php foreach ($funds as $fund): ?>
            <div class="col-md-10 col-sm-12 mb-3">
                <div class="pricing-table">
                    <div class="pricing-table-header">
                        <span class="heading"><h3><?= e($fund['name']) ?></h3></span>
                    </div>
                    <div class="pricing-content">
                        <ul>
                            <li>
                                <p class="fund-meta">
                                    <span class="<?= e(Labels::RISK_LEVEL[$fund['risk_level']][1]) ?>"><?= e(Labels::RISK_LEVEL[$fund['risk_level']][0]) ?></span>
                                    &nbsp;|&nbsp; قیمت هر واحد:
                                    <strong><?= $fund['current_nav'] === null ? 'ثبت نشده' : e(money($fund['current_nav'])) . ' تتر' ?></strong>
                                </p>
                                <?php if (!empty($fund['description'])): ?>
                                    <p class="fund-description"><?= nl2br(e($fund['description'])) ?></p>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                    <div class="row justify-content-between">
                        <div class="pricing-table-actions col-md-6 col-sm-12">
                            <?php if (FundService::acceptsOrders($fund)): ?>
                                <a href="/dashboard/orders/buy?fund=<?= (int) $fund['id'] ?>" class="btn btn-block pricing-btn pricing-btn-buy">درخواست خرید</a>
                            <?php else: ?>
                                <span class="btn btn-block pricing-btn disabled">خرید فعلا ممکن نیست</span>
                            <?php endif; ?>
                        </div>
                        <div class="pricing-table-actions col-md-6 col-sm-12">
                            <a href="/dashboard/funds/<?= (int) $fund['id'] ?>" class="btn btn-block pricing-btn pricing-btn-secondary">جزئیات / نمودار</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
