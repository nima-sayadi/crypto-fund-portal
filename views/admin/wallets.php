<?php
/** All investor wallets. Expects $wallets. */

use App\Support\Labels;
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="icon-wallet"></i> لیست کیف پول ها</h1></div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">کاربر</th>
                    <th class="text-center">آدرس کیف پول</th>
                    <th class="text-center">شبکه</th>
                    <th class="text-center">تاریخ ثبت</th>
                    <th class="text-center">وضعیت</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($wallets as $wallet): ?>
                    <tr>
                        <td class="text-center"><?= (int) $wallet['id'] ?></td>
                        <td class="text-center">
                            <a href="/admin/users/<?= (int) $wallet['user_id'] ?>"><?= e($wallet['user_name']) ?></a><br>
                            <small class="ltr"><?= e($wallet['user_email']) ?></small>
                        </td>
                        <td class="text-center ltr break-all"><?= e($wallet['address']) ?></td>
                        <td class="text-center"><?= e($wallet['network']) ?></td>
                        <td class="text-center"><?= e(jdate($wallet['created_at'])) ?></td>
                        <td class="text-center"><?= Labels::badge(Labels::STATUS, $wallet['status']) ?></td>
                        <td class="text-center text-nowrap">
                            <?php if ($wallet['status'] !== 'approved'): ?>
                                <form action="/admin/wallets/<?= (int) $wallet['id'] ?>/approve" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-md btn-success btn-round" type="submit">تایید</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($wallet['status'] !== 'rejected'): ?>
                                <form action="/admin/wallets/<?= (int) $wallet['id'] ?>/reject" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-md btn-danger btn-round js-confirm" type="submit" data-confirm="این کیف پول رد شود؟">رد</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
