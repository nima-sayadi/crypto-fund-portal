<?php /** Error page. Expects $status, $message. */ ?>
<hr>
<p class="text-center m-t-40">
    <i class="icon-shield border img-circle font-xxxlg p-20"></i>
</p>
<h1 class="page-error m-t-30"><sup>خطای</sup> <?= (int) $status ?></h1>
<p class="text-center font-lg m-b-20"><?= e($message) ?></p>
<hr class="m-b-30 m-t-30">
<a href="/" class="btn btn-default btn-round btn-block">
    بازگشت
    <i class="icon-arrow-left font-lg"></i>
</a>
