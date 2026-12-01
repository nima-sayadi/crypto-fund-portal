<?php
/** Public pages without navigation (fund reports). Expects $title, $content. */
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl" class="rtl">
<head>
    <?= \App\View::partial('head', ['title' => $title]) ?>
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/colors.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="active-ripple theme-cyan">
    <div id="loader"><div class="spinner"></div></div>

    <div id="page-content" class="page-content-full">
        <?= $content ?>
    </div>

    <script src="<?= e(asset('vendor/jquery/jquery.js')) ?>"></script>
    <script src="<?= e(asset('vendor/bootstrap/bootstrap.bundle.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/paper-ripple/PaperRipple.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/icheck/icheck.min.js')) ?>"></script>
    <script src="<?= e(asset('js/core.js')) ?>"></script>
    <?php foreach (\App\View::stack('scripts') as $script): ?>
        <script src="<?= e(asset($script)) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
