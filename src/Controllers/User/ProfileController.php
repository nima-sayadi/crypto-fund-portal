<?php

declare(strict_types=1);

namespace App\Controllers\User;

use App\Controllers\Controller;
use App\Services\ProfileService;

final class ProfileController extends Controller
{
    public function edit(): void
    {
        $this->page('user/profile', 'پروفایل کاربری', [
            'questions' => ProfileService::QUESTIONS,
            'answers'   => ProfileService::answers($this->user()),
        ]);
    }

    public function update(): void
    {
        $this->handleForm(
            fn () => (new ProfileService())->save($this->user(), $_POST),
            '/dashboard/profile',
            '/dashboard/profile',
            'اطلاعات با موفقیت ذخیره شد.'
        );
    }
}
