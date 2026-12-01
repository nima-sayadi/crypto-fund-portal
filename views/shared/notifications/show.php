<?php /** One notification. Expects $notification. */ ?>
<div class="col-12">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            اعلان شماره <?= (int) $notification['id'] ?> از «<?= e($notification['sender']) ?>» - <?= e(jdate($notification['created_at'], true)) ?>
        </div>
        <div class="portlet-body">
            <h3><?= e($notification['message']) ?></h3>
            <?php if ($notification['link'] !== null && preg_match('#^/(?!/)#', $notification['link'])): ?>
                <a href="<?= e($notification['link']) ?>" class="btn btn-primary btn-round m-t-20">مشاهده</a>
            <?php endif; ?>
        </div>
    </div>
</div>
