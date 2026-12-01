<?php
/** Investor home. Expects $user, $funds, $profileCompletion. */

use App\Support\Labels;
?>
<div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
    <h1 class="font-weight-bold"><?= e($user['name']) ?> عزیز، به سامانه صندوق سرمایه گذاری خوش آمدید.</h1>
</div>

<div class="row">
    <div class="col-md-6 col-sm-12">
        <div class="pricing-table">
            <div class="pricing-table-header"><span class="heading"><h1>لیست صندوق های ما</h1></span></div>
            <div class="pricing-content">
                <ul>
                    <?php foreach ($funds as $fund): ?>
                        <li>
                            <h2><b><?= e($fund['name']) ?></b></h2>
                            <small class="<?= e(Labels::RISK_LEVEL[$fund['risk_level']][1]) ?>"><?= e(Labels::RISK_LEVEL[$fund['risk_level']][0]) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="pricing-table-actions">
                <a href="/dashboard/funds" class="btn btn-block pricing-btn">مشاهده جزئیات کامل صندوق ها</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 text-center">
        <div class="profile-ring m-auto" style="--percent: <?= (int) $profileCompletion ?>;">
            <div class="profile-ring-inner">
                <div class="profile-percent"><?= (int) $profileCompletion ?>%</div>
                <span class="profile-percent-label">پروفایل شما تکمیل شده است</span>
            </div>
        </div>
        <?php if ($profileCompletion < 100): ?>
            <a href="/dashboard/profile" class="btn btn-block pricing-btn m-t-20">برای تکمیل پروفایل خود کلیک کنید</a>
        <?php endif; ?>
    </div>
</div>
