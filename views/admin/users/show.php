<?php
/** Investor details. Expects $investor, $questions, $answers, $funds, $fundIds, $wallets. */

$display = static function (array $question, string $answer): string {
    if ($answer === '') {
        return '-';
    }

    return $question['type'] === 'amount' ? money($answer) . ' تومان' : $answer;
};
$half = (int) ceil(count($questions) / 2);
$columns = array_chunk($questions, $half, true);
?>
<div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
    <h1 class="font-weight-bold">جزئیات کاربر «<?= e($investor['name']) ?>»</h1>
    <p class="m-0 ltr"><?= e($investor['email']) ?> | <?= e($investor['phone'] ?? '-') ?></p>
    <p class="m-0">عضویت: <?= e(jdate($investor['created_at'])) ?> | تکمیل پروفایل: <?= (int) $investor['profile_completion'] ?>%</p>
    <a href="/admin/support/<?= (int) $investor['id'] ?>" class="btn btn-sm btn-info btn-round m-t-10">گفتگوی پشتیبانی</a>
</div>

<div class="row justify-content-around m-t-40">
    <?php foreach ($columns as $column): ?>
        <div class="portlet box border shadow m-b-20 col-md-5">
            <?php foreach ($column as $id => $question): ?>
                <h2 class="profile-answer"><?= e($question['short']) ?> : <span class="font-weight-bold"><?= e($display($question, $answers[$id])) ?></span></h2>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>
<hr>
<div class="row justify-content-around m-t-20">
    <?php foreach ($funds as $fund): ?>
        <div class="portlet box border text-center shadow m-b-20 col-md-3">
            <h2>کاردکس <?= e($fund['name']) ?> :
                <?php if (in_array((int) $fund['id'], $fundIds, true)): ?>
                    <a href="/admin/users/<?= (int) $investor['id'] ?>/statements/<?= (int) $fund['id'] ?>" class="btn btn-md btn-round btn-success">مشاهده</a>
                <?php else: ?>
                    <span class="font-weight-bold">ندارد</span>
                <?php endif; ?>
            </h2>
        </div>
    <?php endforeach; ?>
</div>
<?php if ($wallets !== []): ?>
    <div class="row justify-content-around m-t-20">
        <div class="portlet box border text-center shadow m-b-20 col-md-8">
            <h2 class="font-weight-bold">کیف پول های تایید شده</h2>
            <?php foreach ($wallets as $i => $wallet): ?>
                <p class="ltr break-all"><?= $i + 1 ?>. <?= e($wallet['address']) ?> (<?= e($wallet['network']) ?>)</p>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
