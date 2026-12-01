<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\ValidationException;
use App\Security\Auth;
use App\Services\NotificationService;
use App\Support\Session;
use App\View;

abstract class Controller
{
    /** Render a page inside the dashboard layout (user or admin area). */
    protected function page(string $template, string $title, array $data = []): void
    {
        $user = Auth::user();
        $notifications = new NotificationService();

        View::render($template, $data + [
            'title'               => $title,
            'user'                => $user,
            'area'                => $user['role'] === 'user' ? 'user' : 'admin',
            'unreadNotifications' => $notifications->unreadCount($user),
            'latestNotifications' => $notifications->latest($user),
        ], 'dashboard');
    }

    protected function user(): array
    {
        return Auth::user();
    }

    /**
     * Run a form action. A ValidationException sends the user back to $back with
     * the message and their input; on success they go to $success with $message.
     */
    protected function handleForm(callable $action, string $back, string $success, string $message): never
    {
        try {
            $action();
        } catch (ValidationException $e) {
            Session::flashInput($_POST);
            redirect_with($back, 'danger', $e->getMessage());
        }

        redirect_with($success, 'success', $message);
    }
}
