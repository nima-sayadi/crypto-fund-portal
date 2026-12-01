<?php
/** Shared <head> contents. Expects $title. */

use App\Security\Csrf;
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
<title><?= e($title) ?> | <?= e(config('name')) ?></title>
<link rel="icon" href="<?= e(asset('images/favicon.png')) ?>">
<link href="<?= e(asset('vendor/bootstrap/bootstrap.rtl.min.css')) ?>" rel="stylesheet">
<link href="<?= e(asset('vendor/simple-line-icons/css/simple-line-icons.min.css')) ?>" rel="stylesheet">
<link href="<?= e(asset('vendor/font-awesome/css/font-awesome.min.css')) ?>" rel="stylesheet">
<link href="<?= e(asset('vendor/paper-ripple/paper-ripple.min.css')) ?>" rel="stylesheet">
<link href="<?= e(asset('vendor/icheck/skins/square/_all.css')) ?>" rel="stylesheet">
