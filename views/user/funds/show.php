<?php /** Fund detail with returns and NAV chart. Expects $fund, $returns, $history. */ ?>
<div class="container">
    <div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
        <h1 class="font-weight-bold">گزارشات <?= e($fund['name']) ?></h1>
        <?php if ($fund['current_nav'] !== null): ?>
            <p class="m-0">قیمت هر واحد: <strong><?= e(money($fund['current_nav'])) ?> تتر</strong></p>
        <?php endif; ?>
    </div>
    <?= \App\View::partial('fund-returns', ['returns' => $returns]) ?>
    <?= \App\View::partial('nav-chart', ['history' => $history]) ?>
</div>
