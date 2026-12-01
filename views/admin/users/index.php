<?php /** Investors. Expects $users. */ ?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="icon-user"></i> لیست کاربران</h1></div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th class="text-center">شماره</th>
                    <th class="text-center">نام</th>
                    <th class="text-center">ایمیل</th>
                    <th class="text-center">شماره تماس</th>
                    <th class="text-center">درصد تکمیل پروفایل</th>
                    <th class="text-center">تاریخ عضویت</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $investor): ?>
                    <tr>
                        <td class="text-center"><?= (int) $investor['id'] ?></td>
                        <td class="text-center"><?= e($investor['name']) ?></td>
                        <td class="text-center ltr"><?= e($investor['email']) ?></td>
                        <td class="text-center ltr"><?= e($investor['phone'] ?? '-') ?></td>
                        <td class="text-center"><?= (int) $investor['profile_completion'] ?>%</td>
                        <td class="text-center"><?= e(jdate($investor['created_at'])) ?></td>
                        <td class="text-center">
                            <a href="/admin/users/<?= (int) $investor['id'] ?>" class="btn btn-md btn-warning btn-round">مشاهده جزئیات</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
