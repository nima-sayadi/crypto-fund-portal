<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Database;
use App\Http\ValidationException;
use App\Services\LoginService;

/** Admin accounts; super admins only. */
final class TeamController extends Controller
{
    public function index(): void
    {
        $this->page('admin/team/index', 'مدیران', [
            'admins' => Database::connection()->all(
                "SELECT * FROM users WHERE role IN ('admin', 'super_admin') ORDER BY role DESC, id"
            ),
        ]);
    }

    public function create(): void
    {
        $this->page('admin/team/create', 'افزودن مدیر');
    }

    public function store(): void
    {
        $this->handleForm(function (): void {
            $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
            if ($name === '' || mb_strlen($name) > 100) {
                throw new ValidationException('لطفا نام مدیر را وارد کنید.');
            }
            $email = LoginService::normalizeEmail($_POST['email'] ?? null);

            $db = Database::connection();
            if ($db->value('SELECT 1 FROM users WHERE email = ?', [$email])) {
                throw new ValidationException('یک کاربر با این ایمیل وجود دارد.');
            }

            $db->insert('users', ['email' => $email, 'name' => $name, 'role' => 'admin', 'created_at' => now_utc()]);
        }, '/admin/team/new', '/admin/team', 'مدیر جدید اضافه شد. او می تواند با ایمیل خود وارد شود.');
    }

    public function destroy(int $id): void
    {
        // Only regular admins can be removed (never a super admin, never yourself).
        $deleted = Database::connection()
            ->run("DELETE FROM users WHERE id = ? AND role = 'admin' AND id <> ?", [$id, $this->user()['id']])
            ->rowCount();

        $deleted > 0
            ? redirect_with('/admin/team', 'success', 'مدیر حذف شد.')
            : redirect_with('/admin/team', 'danger', 'این مدیر قابل حذف نیست.');
    }
}
