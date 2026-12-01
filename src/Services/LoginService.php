<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Http\ValidationException;

/**
 * Passwordless login: a one-time numeric code is emailed and then verified.
 *
 * - Only an HMAC of each code is stored (keyed with APP_KEY).
 * - Codes expire, allow a limited number of wrong guesses, and are single-use.
 * - Requests are rate-limited per email address and per IP address.
 * - A first-time email registers a new investor account.
 */
final class LoginService
{
    private Database $db;
    private array $config;

    public function __construct()
    {
        $this->db = Database::connection();
        $this->config = config('login');
    }

    public static function normalizeEmail(mixed $email): string
    {
        $email = mb_strtolower(trim(is_string($email) ? $email : ''));
        if ($email === '') {
            throw new ValidationException('لطفا ایمیل خود را وارد کنید.');
        }
        if (strlen($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new ValidationException('فرمت ایمیل وارد شده نادرست است.');
        }

        return $email;
    }

    /**
     * Create and email a login code.
     *
     * @return bool true when the email has no account yet (the UI then asks for a name)
     */
    public function requestCode(string $email, string $ip): bool
    {
        $this->db->run('DELETE FROM login_codes WHERE created_at < ?', [gmdate('Y-m-d H:i:s', time() - 86400)]);

        $hourAgo = gmdate('Y-m-d H:i:s', time() - 3600);
        $last = $this->db->first('SELECT created_at FROM login_codes WHERE email = ? ORDER BY id DESC LIMIT 1', [$email]);
        if ($last !== null && strtotime($last['created_at'] . ' UTC') > time() - $this->config['resend_cooldown']) {
            throw new ValidationException('کد تایید به تازگی ارسال شده است. لطفا یک دقیقه دیگر دوباره تلاش کنید.');
        }

        $perEmail = (int) $this->db->value('SELECT COUNT(*) FROM login_codes WHERE email = ? AND created_at > ?', [$email, $hourAgo]);
        $perIp = (int) $this->db->value('SELECT COUNT(*) FROM login_codes WHERE ip_address = ? AND created_at > ?', [$ip, $hourAgo]);
        if ($perEmail >= $this->config['max_codes_per_hour'] || $perIp >= $this->config['max_codes_per_ip']) {
            throw new ValidationException('تعداد درخواست ها بیش از حد مجاز است. لطفا بعدا تلاش کنید.');
        }

        $length = (int) $this->config['code_length'];
        $code = str_pad((string) random_int(0, 10 ** $length - 1), $length, '0', STR_PAD_LEFT);

        $codeId = $this->db->transaction(function (Database $db) use ($email, $ip, $code): int {
            // Only the newest code is valid.
            $db->run('UPDATE login_codes SET consumed_at = ? WHERE email = ? AND consumed_at IS NULL', [now_utc(), $email]);

            return $db->insert('login_codes', [
                'email'      => $email,
                'code_hash'  => $this->hash($email, $code),
                'ip_address' => $ip,
                'attempts'   => 0,
                'expires_at' => gmdate('Y-m-d H:i:s', time() + $this->config['code_ttl']),
                'created_at' => now_utc(),
            ]);
        });

        $minutes = intdiv((int) $this->config['code_ttl'], 60);
        try {
            (new Mailer())->send(
                $email,
                sprintf('کد ورود به %s', config('name')),
                "کد ورود شما: $code\n\nاین کد تا $minutes دقیقه معتبر است. اگر شما درخواست ورود نداده اید، این ایمیل را نادیده بگیرید.\n\n" . config('url')
            );
        } catch (\Throwable $e) {
            // Do not count an email that never left against the user's rate limit.
            $this->db->run('DELETE FROM login_codes WHERE id = ?', [$codeId]);
            throw $e;
        }

        return !$this->userExists($email);
    }

    /**
     * Check a code and return the (possibly newly registered) user.
     *
     * @param array{name?:mixed, phone?:mixed} $registration used only when the email is new
     */
    public function verify(string $email, mixed $code, array $registration): array
    {
        $code = is_string($code) ? strtr(trim($code), ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9']) : '';
        $user = $this->db->first('SELECT * FROM users WHERE email = ?', [$email]);

        // Validate sign-up details first, so a typo does not burn the code.
        $name = $phone = null;
        if ($user === null) {
            [$name, $phone] = $this->validateRegistration($registration);
        }

        $login = $this->db->first(
            'SELECT * FROM login_codes WHERE email = ? AND consumed_at IS NULL AND expires_at > ? ORDER BY id DESC LIMIT 1',
            [$email, now_utc()]
        );
        if ($login === null) {
            throw new ValidationException('کد تایید منقضی شده است. لطفا دوباره درخواست کد دهید.');
        }

        if (!hash_equals($login['code_hash'], $this->hash($email, $code))) {
            $attempts = (int) $login['attempts'] + 1;
            $this->db->run(
                'UPDATE login_codes SET attempts = ?, consumed_at = IF(? >= ?, ?, NULL) WHERE id = ?',
                [$attempts, $attempts, $this->config['max_attempts'], now_utc(), $login['id']]
            );
            throw new ValidationException($attempts >= $this->config['max_attempts']
                ? 'تعداد تلاش های ناموفق زیاد بود. لطفا دوباره درخواست کد دهید.'
                : 'کد وارد شده اشتباه است.');
        }

        $this->db->run('UPDATE login_codes SET consumed_at = ? WHERE id = ?', [now_utc(), $login['id']]);

        if ($user !== null) {
            return $user;
        }

        $id = $this->db->insert('users', [
            'email'      => $email,
            'name'       => $name,
            'phone'      => $phone,
            'role'       => 'user',
            'created_at' => now_utc(),
        ]);
        (new NotificationService())->notifyAdmins("کاربر جدید «{$name}» با ایمیل {$email} ثبت نام کرد.", "/admin/users/$id");

        return $this->db->first('SELECT * FROM users WHERE id = ?', [$id]);
    }

    /** @return array{0:string,1:?string} [name, phone] */
    private function validateRegistration(array $input): array
    {
        $name = trim(is_string($input['name'] ?? null) ? $input['name'] : '');
        if ($name === '') {
            throw new ValidationException('لطفا نام و نام خانوادگی خود را وارد کنید.');
        }
        if (mb_strlen($name) > 100) {
            throw new ValidationException('نام وارد شده بیش از حد طولانی است.');
        }

        $phone = ProfileService::normalizePhone($input['phone'] ?? '');
        if ($phone !== null && $this->db->value('SELECT 1 FROM users WHERE phone = ?', [$phone])) {
            throw new ValidationException('این شماره موبایل قبلا ثبت شده است.');
        }

        return [$name, $phone];
    }

    private function userExists(string $email): bool
    {
        return (bool) $this->db->value('SELECT 1 FROM users WHERE email = ?', [$email]);
    }

    private function hash(string $email, string $code): string
    {
        return hash_hmac('sha256', $email . '|' . $code, (string) config('key'));
    }
}
