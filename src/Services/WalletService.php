<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Http\HttpException;
use App\Http\ValidationException;

/** Investors' payout wallets. A wallet must be approved by an admin before use. */
final class WalletService
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /** @return list<array> */
    public function forUser(int $userId, ?string $status = null): array
    {
        $sql = 'SELECT * FROM user_wallets WHERE user_id = ?';
        $params = [$userId];
        if ($status !== null) {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }

        return $this->db->all($sql . ' ORDER BY id DESC', $params);
    }

    /** @return list<array> every wallet with its owner, pending first */
    public function all(): array
    {
        return $this->db->all(
            "SELECT w.*, u.name AS user_name, u.email AS user_email
             FROM user_wallets w JOIN users u ON u.id = w.user_id
             ORDER BY w.status = 'pending' DESC, w.id DESC"
        );
    }

    public function add(array $user, array $input): void
    {
        $address = trim(is_string($input['address'] ?? null) ? $input['address'] : '');
        $network = is_string($input['network'] ?? null) ? $input['network'] : '';

        if (!preg_match('/^[A-Za-z0-9:_-]{20,128}$/', $address)) {
            throw new ValidationException('آدرس کیف پول معتبر نیست.');
        }
        if (!in_array($network, config('networks'), true)) {
            throw new ValidationException('شبکه انتخاب شده معتبر نیست.');
        }
        if ($this->db->value('SELECT 1 FROM user_wallets WHERE user_id = ? AND network = ? AND address = ?', [$user['id'], $network, $address])) {
            throw new ValidationException('این کیف پول قبلا ثبت شده است.');
        }

        $this->db->insert('user_wallets', [
            'user_id'    => $user['id'],
            'address'    => $address,
            'network'    => $network,
            'status'     => 'pending',
            'created_at' => now_utc(),
        ]);

        (new NotificationService())->notifyAdmins("درخواست ثبت کیف پول جدید از کاربر «{$user['name']}».", '/admin/wallets');
    }

    /** Approve or reject a wallet and tell its owner. */
    public function setStatus(int $walletId, string $status): void
    {
        $wallet = $this->db->first('SELECT * FROM user_wallets WHERE id = ?', [$walletId]) ?? throw new HttpException(404);
        if ($wallet['status'] === $status) {
            return;
        }

        $this->db->run('UPDATE user_wallets SET status = ? WHERE id = ?', [$status, $walletId]);
        (new NotificationService())->notifyUser(
            (int) $wallet['user_id'],
            $status === 'approved'
                ? 'کیف پول شما با آدرس ' . $wallet['address'] . ' تایید شد.'
                : 'کیف پول شما با آدرس ' . $wallet['address'] . ' تایید نشد.',
            '/dashboard/wallets'
        );
    }
}
