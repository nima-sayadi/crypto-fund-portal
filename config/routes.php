<?php

declare(strict_types=1);

use App\Controllers\Admin;
use App\Controllers\AuthController;
use App\Controllers\FileController;
use App\Controllers\NotificationController;
use App\Controllers\PublicFundController;
use App\Controllers\User;
use App\Http\Router;

/** @var Router $router */

// Public
$router->get('/', [AuthController::class, 'showLogin'], 'guest');
$router->post('/auth/code', [AuthController::class, 'requestCode'], 'guest');
$router->post('/auth/verify', [AuthController::class, 'verify'], 'guest');
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/funds/{fundId}', [PublicFundController::class, 'show']);
$router->get('/fund{number}', [PublicFundController::class, 'legacy']);

// Uploaded files (owner or admin)
$router->get('/files/receipts/{name}', [FileController::class, 'receipt'], 'user_or_admin');
$router->get('/files/attachments/{name}', [FileController::class, 'attachment'], 'user_or_admin');

// Investor area
$router->get('/dashboard', [User\DashboardController::class, 'index'], 'user');
$router->get('/dashboard/funds', [User\FundController::class, 'index'], 'user');
$router->get('/dashboard/funds/{fundId}', [User\FundController::class, 'show'], 'user');
$router->get('/dashboard/statements', [User\StatementController::class, 'index'], 'user');
$router->get('/dashboard/statements/{fundId}', [User\StatementController::class, 'show'], 'user');
$router->get('/dashboard/orders', [User\OrderController::class, 'index'], 'user');
$router->get('/dashboard/orders/buy', [User\OrderController::class, 'buyForm'], 'user');
$router->post('/dashboard/orders/buy', [User\OrderController::class, 'buy'], 'user');
$router->get('/dashboard/orders/sell', [User\OrderController::class, 'sellForm'], 'user');
$router->post('/dashboard/orders/sell', [User\OrderController::class, 'sell'], 'user');
$router->get('/dashboard/wallets', [User\WalletController::class, 'index'], 'user');
$router->get('/dashboard/wallets/new', [User\WalletController::class, 'create'], 'user');
$router->post('/dashboard/wallets', [User\WalletController::class, 'store'], 'user');
$router->get('/dashboard/profile', [User\ProfileController::class, 'edit'], 'user');
$router->post('/dashboard/profile', [User\ProfileController::class, 'update'], 'user');
$router->get('/dashboard/support', [User\SupportController::class, 'index'], 'user');
$router->post('/dashboard/support', [User\SupportController::class, 'store'], 'user');
$router->get('/dashboard/notifications', [NotificationController::class, 'index'], 'user');
$router->get('/dashboard/notifications/{id}', [NotificationController::class, 'show'], 'user');
$router->post('/dashboard/notifications/read-all', [NotificationController::class, 'readAll'], 'user');

// Admin area
$router->get('/admin', [Admin\DashboardController::class, 'index'], 'admin');
$router->get('/admin/orders', [Admin\OrderController::class, 'index'], 'admin');
$router->get('/admin/orders/{id}', [Admin\OrderController::class, 'show'], 'admin');
$router->post('/admin/orders/{id}/approve', [Admin\OrderController::class, 'approve'], 'admin');
$router->post('/admin/orders/{id}/reject', [Admin\OrderController::class, 'reject'], 'admin');
$router->get('/admin/wallets', [Admin\WalletController::class, 'index'], 'admin');
$router->post('/admin/wallets/{id}/approve', [Admin\WalletController::class, 'approve'], 'admin');
$router->post('/admin/wallets/{id}/reject', [Admin\WalletController::class, 'reject'], 'admin');
$router->get('/admin/users', [Admin\UserController::class, 'index'], 'admin');
$router->get('/admin/users/{id}', [Admin\UserController::class, 'show'], 'admin');
$router->get('/admin/users/{id}/statements/{fundId}', [Admin\UserController::class, 'statement'], 'admin');
$router->get('/admin/support', [Admin\SupportController::class, 'index'], 'admin');
$router->get('/admin/support/{userId}', [Admin\SupportController::class, 'show'], 'admin');
$router->post('/admin/support/{userId}', [Admin\SupportController::class, 'reply'], 'admin');
$router->get('/admin/nav', [Admin\NavController::class, 'edit'], 'admin');
$router->post('/admin/nav', [Admin\NavController::class, 'update'], 'admin');
$router->get('/admin/funds', [Admin\FundSettingsController::class, 'edit'], 'admin');
$router->post('/admin/funds', [Admin\FundSettingsController::class, 'update'], 'admin');
$router->get('/admin/notifications', [NotificationController::class, 'index'], 'admin');
$router->get('/admin/notifications/{id}', [NotificationController::class, 'show'], 'admin');
$router->post('/admin/notifications/read-all', [NotificationController::class, 'readAll'], 'admin');
$router->get('/admin/team', [Admin\TeamController::class, 'index'], 'super_admin');
$router->get('/admin/team/new', [Admin\TeamController::class, 'create'], 'super_admin');
$router->post('/admin/team', [Admin\TeamController::class, 'store'], 'super_admin');
$router->post('/admin/team/{id}/delete', [Admin\TeamController::class, 'destroy'], 'super_admin');

