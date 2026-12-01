<?php
/** Minimal centred-card layout: login and error pages. Expects $title, $content. */
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <?= \App\View::partial('head', ['title' => $title]) ?>
    <link href="<?= e(asset('vendor/ladda/ladda-themeless.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/colors.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="fix-header active-ripple theme-blue">
    <div id="loader"><div class="spinner"></div></div>

    <div class="fixed-modal-bg"></div>
    <a href="#" class="btn btn-info btn-icon btn-round btn-lg" id="toggle-dark-mode" aria-label="حالت شب / روز">
        <i class="icon-bulb"></i>
    </a>
    <div class="modal-page shadow">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <?= $content ?>
                </div>
            </div>
        </div>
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
