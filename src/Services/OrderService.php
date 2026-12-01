<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Http\HttpException;
use App\Http\ValidationException;
use App\Support\Money;

/**
 * Buy (issue) and sell (redeem) orders.
 *
 * Holdings are tracked per lot: every approved buy order is a lot whose
 * remaining_units go down as units are redeemed. Approving a sell order consumes
 * the investor's lots oldest-first (FIFO); each unit is charged the redemption
 * fee that was in force when its lot was bought.
 */
final class OrderService
{
    private Database $db;
    private FileStorage $files;
    private NotificationService $notifications;

    public function __construct()
    {
        $this->db = Database::connection();
        $this->files = new FileStorage();
        $this->notifications = new NotificationService();
    }

    // ---------------------------------------------------------------- queries

    /** Units held in approved lots. */
    public function heldUnits(int $userId, int $fundId): int
    {
        return (int) $this->db->value(
            "SELECT COALESCE(SUM(remaining_units), 0) FROM orders
             WHERE user_id = ? AND fund_id = ? AND type = 'buy' AND status = 'approved'",
            [$userId, $fundId]
        );
    }

    /** Units that can still be sold: held units minus units in pending sell orders. */
    public function availableUnits(int $userId, int $fundId): int
    {
        $pending = (int) $this->db->value(
            "SELECT COALESCE(SUM(units), 0) FROM orders
             WHERE user_id = ? AND fund_id = ? AND type = 'sell' AND status = 'pending'",
            [$userId, $fundId]
        );

        return max(0, $this->heldUnits($userId, $fundId) - $pending);
    }

    /** @return list<array> a user's orders (optionally in one fund), newest first */
    public function forUser(int $userId, ?int $fundId = null): array
    {
        $sql = 'SELECT o.*, f.name AS fund_name FROM orders o JOIN funds f ON f.id = o.fund_id WHERE o.user_id = ?';
        $params = [$userId];
        if ($fundId !== null) {
            $sql .= ' AND o.fund_id = ?';
            $params[] = $fundId;
        }

        return $this->db->all($sql . ' ORDER BY o.id DESC', $params);
    }

    /** @return list<array> every order with its investor and fund, newest first */
    public function all(): array
    {
        return $this->db->all(
            'SELECT o.*, f.name AS fund_name, u.name AS user_name, u.email AS user_email
             FROM orders o
             JOIN funds f ON f.id = o.fund_id
             JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC'
        );
    }

    public function findWithDetails(int $id): array
    {
        return $this->db->first(
            'SELECT o.*, f.name AS fund_name, u.name AS user_name, u.email AS user_email
             FROM orders o
             JOIN funds f ON f.id = o.fund_id
             JOIN users u ON u.id = o.user_id
             WHERE o.id = ?',
            [$id]
        ) ?? throw new HttpException(404);
    }

    public function pendingCount(): int
    {
        return (int) $this->db->value("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    }

    /** Fund ids in which the user has placed at least one order. */
    public function fundIdsWithOrders(int $userId): array
    {
        return array_map('intval', array_column(
            $this->db->all('SELECT DISTINCT fund_id FROM orders WHERE user_id = ?', [$userId]),
            'fund_id'
        ));
    }

    /** @return array{held_units:int, total_bought:string, total_sold:string, total_fees:string} */
    public function statementSummary(int $userId, int $fundId): array
    {
        $row = $this->db->first(
            "SELECT
                COALESCE(SUM(CASE WHEN type = 'buy'  THEN remaining_units END), 0) AS held_units,
                COALESCE(SUM(CASE WHEN type = 'buy'  THEN total_amount END), 0)    AS total_bought,
                COALESCE(SUM(CASE WHEN type = 'sell' THEN payout_amount END), 0)   AS total_sold,
                COALESCE(SUM(CASE WHEN type = 'sell' THEN fee_amount END), 0)      AS total_fees
             FROM orders WHERE user_id = ? AND fund_id = ? AND status = 'approved'",
            [$userId, $fundId]
        );

        return [
            'held_units'   => (int) $row['held_units'],
            'total_bought' => (string) $row['total_bought'],
            'total_sold'   => (string) $row['total_sold'],
            'total_fees'   => (string) $row['total_fees'],
        ];
    }

    // ---------------------------------------------------------------- investor actions

    /** Place a buy order. The investor has already sent USDT to the fund's deposit wallet. */
    public function placeBuy(array $user, array $fund, array $input): int
    {
        if (!FundService::acceptsOrders($fund)) {
            throw new ValidationException('در حال حاضر امکان خرید از این صندوق وجود ندارد.');
        }

        $units = $this->validateUnits($input['units'] ?? null);
        $preference = $this->validatePreference($input['price_preference'] ?? null);
        $proofUrl = $this->validateProofUrl($input['proof_url'] ?? null);

        $proofFile = $this->files->storeUpload('proof_file', FileStorage::RECEIPTS, config('uploads.receipt_types'));
        if ($proofUrl === null && $proofFile === null) {
            throw new ValidationException('لطفا لینک تراکنش یا تصویر رسید پرداخت را وارد کنید.');
        }

        try {
            $id = $this->db->insert('orders', [
                'user_id'                 => $user['id'],
                'fund_id'                 => $fund['id'],
                'type'                    => 'buy',
                'units'                   => $units,
                'nav_at_request'          => $fund['current_nav'],
                'price_preference'        => $preference,
                'status'                  => 'pending',
                'deposit_address'         => $fund['deposit_address'],
                'deposit_network'         => $fund['deposit_network'],
                'redemption_fee_per_unit' => $fund['redemption_fee'],
                'proof_url'               => $proofUrl,
                'proof_file'              => $proofFile,
                'created_at'              => now_utc(),
            ]);
        } catch (\Throwable $e) {
            $this->files->delete(FileStorage::RECEIPTS, $proofFile);
            throw $e;
        }

        $this->notifications->notifyAdmins("درخواست خرید جدید از «{$user['name']}» در {$fund['name']}.", "/admin/orders/$id");

        return $id;
    }

    /** Place a sell order, paid out to one of the investor's approved wallets. */
    public function placeSell(array $user, array $fund, array $input): int
    {
        if ($fund['current_nav'] === null) {
            throw new ValidationException('قیمت این صندوق هنوز ثبت نشده است.');
        }

        $units = $this->validateUnits($input['units'] ?? null);
        $preference = $this->validatePreference($input['price_preference'] ?? null);

        $wallet = $this->db->first(
            "SELECT * FROM user_wallets WHERE id = ? AND user_id = ? AND status = 'approved'",
            [(int) ($input['wallet_id'] ?? 0), $user['id']]
        );
        if ($wallet === null) {
            throw new ValidationException('لطفا یکی از کیف پول های تایید شده خود را انتخاب کنید.');
        }

        $id = $this->db->transaction(function (Database $db) use ($user, $fund, $units, $preference, $wallet): int {
            // Serialise this investor's sell orders so two requests cannot both spend the same units.
            $db->run('SELECT id FROM users WHERE id = ? FOR UPDATE', [$user['id']]);

            if ($units > $this->availableUnits((int) $user['id'], (int) $fund['id'])) {
                throw new ValidationException('تعداد واحد های درخواستی از موجودی قابل فروش شما بیشتر است.');
            }

            return $db->insert('orders', [
                'user_id'          => $user['id'],
                'fund_id'          => $fund['id'],
                'type'             => 'sell',
                'units'            => $units,
                'nav_at_request'   => $fund['current_nav'],
                'price_preference' => $preference,
                'status'           => 'pending',
                'payout_wallet_id' => $wallet['id'],
                'payout_address'   => $wallet['address'],
                'payout_network'   => $wallet['network'],
                'created_at'       => now_utc(),
            ]);
        });

        $this->notifications->notifyAdmins("درخواست فروش جدید از «{$user['name']}» در {$fund['name']}.", "/admin/orders/$id");

        return $id;
    }

    // ---------------------------------------------------------------- admin actions

    /**
     * Approve a pending order.
     *
     * $input['total_amount'] is the order value in USDT (prefilled with units x NAV
     * at request). For a sell order the redemption fees are deducted from it and
     * the admin must attach proof of the payout transfer.
     */
    public function approve(int $orderId, array $admin, array $input): void
    {
        $total = Money::parse($input['total_amount'] ?? null);
        if ($total === null || Money::compare($total, '0') <= 0) {
            throw new ValidationException('مبلغ کل باید یک عدد بزرگتر از صفر باشد.');
        }

        $order = $this->findWithDetails($orderId);
        $proofUrl = $proofFile = null;
        if ($order['type'] === 'sell') {
            $proofUrl = $this->validateProofUrl($input['proof_url'] ?? null);
            $proofFile = $this->files->storeUpload('proof_file', FileStorage::RECEIPTS, config('uploads.receipt_types'));
            if ($proofUrl === null && $proofFile === null) {
                throw new ValidationException('لطفا لینک تراکنش یا تصویر رسید پرداخت به کاربر را وارد کنید.');
            }
        }

        try {
            $this->db->transaction(function (Database $db) use ($orderId, $admin, $total, $proofUrl, $proofFile): void {
                $order = $db->first('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId]);
                if ($order === null || $order['status'] !== 'pending') {
                    throw new ValidationException('این درخواست قبلا بررسی شده است.');
                }

                if ($order['type'] === 'buy') {
                    $db->run(
                        "UPDATE orders SET status = 'approved', total_amount = ?, remaining_units = units,
                                           decided_at = ?, decided_by = ?
                         WHERE id = ?",
                        [$total, now_utc(), $admin['id'], $orderId]
                    );

                    return;
                }

                $fee = $this->redeemLots($db, $order);
                $payout = Money::sub($total, $fee);
                if (Money::compare($payout, '0') < 0) {
                    throw new ValidationException('مبلغ کل از هزینه ابطال (' . money($fee) . ' تتر) کمتر است.');
                }

                $db->run(
                    "UPDATE orders SET status = 'approved', total_amount = ?, fee_amount = ?, payout_amount = ?,
                                       proof_url = ?, proof_file = ?, decided_at = ?, decided_by = ?
                     WHERE id = ?",
                    [$total, $fee, $payout, $proofUrl, $proofFile, now_utc(), $admin['id'], $orderId]
                );
            });
        } catch (\Throwable $e) {
            $this->files->delete(FileStorage::RECEIPTS, $proofFile);
            throw $e;
        }

        $kind = $order['type'] === 'buy' ? 'خرید' : 'فروش';
        $this->notifications->notifyUser(
            (int) $order['user_id'],
            "درخواست {$kind} شما (شماره {$orderId}) در {$order['fund_name']} تایید شد.",
            "/dashboard/statements/{$order['fund_id']}"
        );
    }

    public function reject(int $orderId, array $admin): void
    {
        $order = $this->findWithDetails($orderId);
        $updated = $this->db->run(
            "UPDATE orders SET status = 'rejected', decided_at = ?, decided_by = ? WHERE id = ? AND status = 'pending'",
            [now_utc(), $admin['id'], $orderId]
        )->rowCount();

        if ($updated === 0) {
            throw new ValidationException('این درخواست قبلا بررسی شده است.');
        }

        $kind = $order['type'] === 'buy' ? 'خرید' : 'فروش';
        $this->notifications->notifyUser(
            (int) $order['user_id'],
            "درخواست {$kind} شما (شماره {$orderId}) در {$order['fund_name']} تایید نشد.",
            '/dashboard/orders'
        );
    }

    /**
     * Consume the investor's lots oldest-first for a sell order and return the
     * total redemption fee. Must run inside a transaction.
     */
    private function redeemLots(Database $db, array $sellOrder): string
    {
        $lots = $db->all(
            "SELECT id, remaining_units, redemption_fee_per_unit FROM orders
             WHERE user_id = ? AND fund_id = ? AND type = 'buy' AND status = 'approved' AND remaining_units > 0
             ORDER BY id
             FOR UPDATE",
            [$sellOrder['user_id'], $sellOrder['fund_id']]
        );

        $toRedeem = (int) $sellOrder['units'];
        if (array_sum(array_column($lots, 'remaining_units')) < $toRedeem) {
            throw new ValidationException('موجودی واحد های کاربر برای این فروش کافی نیست.');
        }

        $fee = '0';
        foreach ($lots as $lot) {
            if ($toRedeem === 0) {
                break;
            }

            $taken = min($toRedeem, (int) $lot['remaining_units']);
            $fee = Money::add($fee, Money::mul((string) $lot['redemption_fee_per_unit'], $taken));
            $toRedeem -= $taken;

            $db->run('UPDATE orders SET remaining_units = remaining_units - ? WHERE id = ?', [$taken, $lot['id']]);
        }

        return $fee;
    }

    // ---------------------------------------------------------------- validation

    private function validateUnits(mixed $input): int
    {
        $units = Money::parseUnits($input);
        if ($units === null) {
            throw new ValidationException('تعداد واحد ها باید یک عدد صحیح بزرگتر از صفر باشد.');
        }
        if ($units > (int) config('max_units_per_order')) {
            throw new ValidationException('تعداد واحد های درخواستی بیش از حد مجاز است.');
        }

        return $units;
    }

    private function validatePreference(mixed $input): string
    {
        if (!in_array($input, ['market', 'limit'], true)) {
            throw new ValidationException('ترجیح قیمت انتخاب شده معتبر نیست.');
        }

        return $input;
    }

    private function validateProofUrl(mixed $input): ?string
    {
        $url = trim(is_string($input) ? $input : '');
        if ($url === '') {
            return null;
        }
        if (strlen($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false || !preg_match('#^https?://#i', $url)) {
            throw new ValidationException('لینک تراکنش باید یک آدرس معتبر (http یا https) باشد.');
        }

        return $url;
    }
}
