<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Services\SupportService;

final class SupportController extends Controller
{
    public function index(): void
    {
        $support = new SupportService();
        $userId = (int) $this->user()['id'];
        $support->markRead($userId, 'user');

        $this->page('shared/support-chat', 'پشتیبانی', [
            'messages'   => $support->conversation($userId),
            'investor'   => $this->user(),
            'viewer'     => 'user',
            'formAction' => '/dashboard/support',
        ]);
    }

    public function store(): void
    {
        $this->handleForm(
            fn () => (new SupportService())->post((int) $this->user()['id'], 'user', $this->user(), $_POST['body'] ?? null),
            '/dashboard/support',
            '/dashboard/support',
            'پیام شما ارسال شد.'
        );
    }
}
