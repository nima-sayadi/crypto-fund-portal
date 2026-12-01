<?php
/** Admin accounts (super admin only). Expects $admins, $user. */

use App\Support\Labels;
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="fa fa-black-tie"></i> لیست مدیران</h1></div>
        <hr>
        <div class="mb-3"><a href="/admin/team/new" class="btn btn-lg btn-round btn-primary">افزودن مدیر</a></div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">نام</th>
                    <th class="text-center">ایمیل</th>
                    <th class="text-center">نقش</th>
                    <th class="text-center">تاریخ افزودن</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td class="text-center"><?= (int) $admin['id'] ?></td>
                        <td class="text-center"><?= e($admin['name']) ?></td>
                        <td class="text-center ltr"><?= e($admin['email']) ?></td>
                        <td class="text-center"><?= e(Labels::ROLE[$admin['role']]) ?></td>
                        <td class="text-center"><?= e(jdate($admin['created_at'])) ?></td>
                        <td class="text-center">
                            <?php if ($admin['role'] === 'admin'): ?>
                                <form action="/admin/team/<?= (int) $admin['id'] ?>/delete" method="post">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-md btn-round btn-danger js-confirm" type="submit" data-confirm="این مدیر حذف شود؟">حذف</button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
