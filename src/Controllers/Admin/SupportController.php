<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Database;
use App\Http\HttpException;
use App\Services\SupportService;

final class SupportController extends Controller
{
    public function index(): void
    {
        $this->page('admin/support', 'تیکت ها', ['conversations' => (new SupportService())->conversations()]);
    }

    public function show(int $userId): void
    {
        $investor = $this->findInvestor($userId);
        $support = new SupportService();
        $support->markRead($userId, 'support');

        $this->page('shared/support-chat', 'تیکت کاربر', [
            'messages'   => $support->conversation($userId),
            'investor'   => $investor,
            'viewer'     => 'support',
            'formAction' => "/admin/support/$userId",
        ]);
    }

    public function reply(int $userId): void
    {
        $this->findInvestor($userId);
        $this->handleForm(
            fn () => (new SupportService())->post($userId, 'support', $this->user(), $_POST['body'] ?? null),
            "/admin/support/$userId",
            "/admin/support/$userId",
            'پیام ارسال شد.'
        );
    }

    private function findInvestor(int $id): array
    {
        return Database::connection()->first("SELECT * FROM users WHERE id = ? AND role = 'user'", [$id])
            ?? throw new HttpException(404);
    }
}
