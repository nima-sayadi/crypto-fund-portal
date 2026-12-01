<?php
/** Investor's wallets. Expects $wallets. */

use App\Support\Labels;
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="icon-wallet"></i> لیست کیف پول ها</h1></div>
        <hr>
        <div class="mb-3">
            <a href="/dashboard/wallets/new" class="btn btn-lg btn-round btn-primary">افزودن کیف پول جدید</a>
        </div>
    </div>
    <div class="portlet-body">
        <p>کیف پول ها پس از تایید مدیریت برای دریافت وجه فروش قابل استفاده هستند.</p>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">آدرس کیف پول (Wallet Address)</th>
                    <th class="text-center">شبکه</th>
                    <th class="text-center">تاریخ ثبت</th>
                    <th class="text-center">وضعیت</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($wallets as $wallet): ?>
                    <tr>
                        <td class="text-center"><?= (int) $wallet['id'] ?></td>
                        <td class="text-center ltr break-all"><?= e($wallet['address']) ?></td>
                        <td class="text-center"><?= e($wallet['network']) ?></td>
                        <td class="text-center"><?= e(jdate($wallet['created_at'])) ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::STATUS, $wallet['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
