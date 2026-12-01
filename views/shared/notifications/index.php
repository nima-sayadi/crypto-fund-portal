<?php /** Notification list. Expects $notifications, $area. */
$base = $area === 'admin' ? '/admin' : '/dashboard';
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title"><h1 class="title"><i class="icon-bell"></i> لیست اعلانات</h1></div>
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped js-datatable">
                <thead>
                <tr>
                    <th>شماره</th>
                    <th>فرستنده</th>
                    <th>پیام</th>
                    <th>تاریخ</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($notifications as $notification): ?>
                    <tr class="<?= $notification['is_read'] ? '' : 'font-weight-bold' ?>">
                        <td><?= (int) $notification['id'] ?></td>
                        <td><?= e($notification['sender']) ?></td>
                        <td><?= e($notification['message']) ?></td>
                        <td><?= e(jdate($notification['created_at'], true)) ?></td>
                        <td class="text-center">
                            <a href="<?= e($base) ?>/notifications/<?= (int) $notification['id'] ?>" class="btn btn-info btn-round">مشاهده</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
