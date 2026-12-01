<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\ValidationException;
use App\Security\Auth;
use App\Services\LoginService;
use App\View;

/** Passwordless email login / sign-up (JSON endpoints used by public/assets/js/login.js). */
final class AuthController
{
    public function showLogin(): void
    {
        View::render('auth/login', ['title' => 'ورود / ثبت نام'], 'auth');
    }

    public function requestCode(): void
    {
        try {
            $email = LoginService::normalizeEmail($_POST['email'] ?? null);
            $isNewUser = (new LoginService())->requestCode($email, client_ip());
        } catch (ValidationException $e) {
            json_response(['ok' => false, 'message' => $e->getMessage()], 422);
        }

        json_response(['ok' => true, 'new_user' => $isNewUser]);
    }

    public function verify(): void
    {
        try {
            $email = LoginService::normalizeEmail($_POST['email'] ?? null);
            $user = (new LoginService())->verify($email, $_POST['code'] ?? null, [
                'name'  => $_POST['name'] ?? null,
                'phone' => $_POST['phone'] ?? null,
            ]);
        } catch (ValidationException $e) {
            json_response(['ok' => false, 'message' => $e->getMessage()], 422);
        }

        Auth::login((int) $user['id']);
        json_response(['ok' => true, 'redirect' => Auth::homeFor($user)]);
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/');
    }
}
