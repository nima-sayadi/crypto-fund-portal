<?php
/**
 * Logged-in layout (investor and admin areas).
 * Expects $title, $content, $user, $area (user|admin), $unreadNotifications, $latestNotifications.
 */

use App\View;

$base = $area === 'admin' ? '/admin' : '/dashboard';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl" class="rtl">
<head>
    <?= View::partial('head', ['title' => $title]) ?>
    <link href="<?= e(asset('vendor/metismenu/metisMenu.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('vendor/malihu-scrollbar/jquery.mCustomScrollbar.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('vendor/datatables/css/jquery.dataTables.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('vendor/select2/css/select2.min.css')) ?>" rel="stylesheet">
    <?php foreach (View::stack('styles') as $style): ?>
        <link href="<?= e(asset($style)) ?>" rel="stylesheet">
    <?php endforeach; ?>
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/colors.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/wenk.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="active-ripple theme-cyan fix-header sidebar-extra">
    <div id="loader"><div class="spinner"></div></div>

    <!-- Header -->
    <div class="navbar navbar-fixed-top" id="main-navbar">
        <div class="header-right">
            <a href="<?= e($base) ?>" class="logo-con">
                <img src="<?= e(asset('images/logo.png')) ?>" class="img-responsive center-block" alt="<?= e(config('name')) ?>">
            </a>
        </div>
        <div class="header-left">
            <div class="top-bar">
                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <a href="#" class="btn" id="toggle-sidebar" data-wenk="بستن | باز کردن منو" data-wenk-pos="bottom">
                            <span class="menu"></span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="btn" id="toggle-dark-mode" data-wenk="حالت شب | روز" data-wenk-pos="bottom">
                            <i class="icon-bulb"></i>
                        </a>
                    </li>
                </ul>
                <ul class="nav navbar-nav navbar-left">
                    <li class="dropdown">
                        <a href="#" class="btn" id="toggle-fullscreen" data-wenk="تمام صفحه" data-wenk-pos="bottom">
                            <i class="icon-size-fullscreen"></i>
                        </a>
                    </li>
                    <li class="dropdown dropdown-announces" data-wenk="اعلانات" data-wenk-pos="bottom">
                        <a href="#" class="dropdown-toggle btn js-notifications-toggle" data-bs-toggle="dropdown"
                           data-read-url="<?= e($base) ?>/notifications/read-all">
                            <i class="icon-bell"></i>
                            <span class="badge badge-warning js-unread-count"><?= (int) $unreadNotifications ?></span>
                        </a>
                        <ul class="dropdown-menu has-scrollbar">
                            <li class="dropdown-header clearfix">
                                <span class="float-start">
                                    شما <span class="js-unread-count"><?= (int) $unreadNotifications ?></span> اعلان تازه دارید.
                                </span>
                            </li>
                            <li class="dropdown-body notifications-dropdown-body">
                                <ul class="dropdown-menu-list">
                                    <?php foreach ($latestNotifications as $notification): ?>
                                        <li class="clearfix">
                                            <a href="<?= e($base) ?>/notifications/<?= (int) $notification['id'] ?>">
                                                <p class="clearfix">
                                                    <strong class="float-start"><?= e($notification['sender']) ?></strong>
                                                    <small class="float-end"><?= e(jdate($notification['created_at'], true)) ?></small>
                                                </p>
                                                <p><?= e($notification['message']) ?></p>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            <li class="dropdown-footer clearfix">
                                <a href="<?= e($base) ?>/notifications">
                                    <i class="icon-list fa-flip-horizontal"></i>
                                    مشاهده همه اعلانات
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown dropdown-user">
                        <a href="#" class="dropdown-toggle dropdown-hover" data-bs-toggle="dropdown">
                            <img src="<?= e(asset('images/user/48.png')) ?>" alt="" class="img-circle img-responsive">
                            <span><?= e($user['name']) ?></span>
                            <i class="icon-arrow-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if ($area === 'user'): ?>
                                <li>
                                    <a href="/dashboard/profile"><i class="icon-note"></i> ویرایش پروفایل</a>
                                </li>
                                <li class="divider"></li>
                            <?php endif; ?>
                            <li>
                                <form action="/logout" method="post" class="logout-form">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-link"><i class="icon-power"></i> خروج</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div id="wrapper">
        <div id="sidebar">
            <div class="side-menu-container">
                <?= View::partial("sidebar-$area", ['user' => $user]) ?>
            </div>
        </div>

        <div id="page-content">
            <?= View::partial('flash') ?>
            <?= $content ?>
        </div>
    </div>

    <script src="<?= e(asset('vendor/jquery/jquery.js')) ?>"></script>
    <script src="<?= e(asset('vendor/bootstrap/bootstrap.bundle.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/metismenu/metisMenu.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/paper-ripple/PaperRipple.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/malihu-scrollbar/jquery.mCustomScrollbar.concat.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/screenfull/screenfull.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/icheck/icheck.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/select2/js/select2.full.min.js')) ?>"></script>
    <script src="<?= e(asset('vendor/select2/js/i18n/fa.js')) ?>"></script>
    <script src="<?= e(asset('vendor/datatables/js/jquery.dataTables.min.js')) ?>"></script>
    <script src="<?= e(asset('js/core.js')) ?>"></script>
    <script src="<?= e(asset('js/app.js')) ?>"></script>
    <?php foreach (View::stack('scripts') as $script): ?>
        <script src="<?= e(asset($script)) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
