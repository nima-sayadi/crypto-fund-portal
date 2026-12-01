<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\HttpException;
use App\Services\NotificationService;

/** Notifications for both areas; the audience follows the logged-in user's role. */
final class NotificationController extends Controller
{
    public function index(): void
    {
        $this->page('shared/notifications/index', 'اعلانات', [
            'notifications' => (new NotificationService())->forUser($this->user()),
        ]);
    }

    public function show(int $id): void
    {
        $notification = (new NotificationService())->open($this->user(), $id) ?? throw new HttpException(404);

        $this->page('shared/notifications/show', 'نمایش اعلان', ['notification' => $notification]);
    }

    public function readAll(): void
    {
        (new NotificationService())->markAllRead($this->user());
        json_response(['ok' => true]);
    }
}
