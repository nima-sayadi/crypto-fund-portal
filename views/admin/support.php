<?php /** Support conversations. Expects $conversations. */ ?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="icon-support"></i> لیست تیکت ها</h1></div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th class="text-center">آخرین پیام</th>
                    <th class="text-center">نام کاربر</th>
                    <th class="text-center">ایمیل کاربر</th>
                    <th class="text-center">وضعیت</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($conversations as $conversation): ?>
                    <tr>
                        <td class="text-center"><?= e(jdate($conversation['last_message_at'], true)) ?></td>
                        <td class="text-center"><?= e($conversation['user_name']) ?></td>
                        <td class="text-center ltr"><?= e($conversation['user_email']) ?></td>
                        <td class="text-center">
                            <?= (int) $conversation['unread'] > 0
                                ? '<span class="label label-danger">' . (int) $conversation['unread'] . ' پیام خوانده نشده</span>'
                                : '<span class="label label-success">خوانده شده</span>' ?>
                        </td>
                        <td class="text-center">
                            <a href="/admin/support/<?= (int) $conversation['user_id'] ?>" class="btn btn-md btn-warning btn-round">مشاهده</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
