<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;

/**
 * In-app notifications. Messages are plain text (escaped when shown).
 * A notification with recipient_id NULL belongs to the whole admin team.
 */
final class NotificationService
{
    public const SYSTEM = 'سیستم';

    private Database $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function notifyUser(int $userId, string $message, ?string $link = null): void
    {
        $this->create($userId, $message, $link);
    }

    public function notifyAdmins(string $message, ?string $link = null): void
    {
        $this->create(null, $message, $link);
    }

    private function create(?int $recipientId, string $message, ?string $link): void
    {
        $this->db->insert('notifications', [
            'recipient_id' => $recipientId,
            'sender'       => self::SYSTEM,
            'message'      => $message,
            'link'         => $link,
            'is_read'      => 0,
            'created_at'   => now_utc(),
        ]);
    }

    /** SQL condition + params selecting the notifications visible to a user. */
    private function audience(array $user): array
    {
        return $user['role'] === 'user'
            ? ['recipient_id = ?', [$user['id']]]
            : ['recipient_id IS NULL', []];
    }

    public function unreadCount(array $user): int
    {
        [$where, $params] = $this->audience($user);

        return (int) $this->db->value("SELECT COUNT(*) FROM notifications WHERE $where AND is_read = 0", $params);
    }

    /** @return list<array> newest first */
    public function latest(array $user, int $limit = 15): array
    {
        [$where, $params] = $this->audience($user);

        return $this->db->all(
            "SELECT * FROM notifications WHERE $where ORDER BY id DESC LIMIT " . max(1, $limit),
            $params
        );
    }

    /** @return list<array> */
    public function forUser(array $user): array
    {
        [$where, $params] = $this->audience($user);

        return $this->db->all("SELECT * FROM notifications WHERE $where ORDER BY id DESC", $params);
    }

    /** A notification the user is allowed to see (and marks it read), or null. */
    public function open(array $user, int $id): ?array
    {
        [$where, $params] = $this->audience($user);
        $notification = $this->db->first("SELECT * FROM notifications WHERE id = ? AND $where", [$id, ...$params]);
        if ($notification !== null && !$notification['is_read']) {
            $this->db->run('UPDATE notifications SET is_read = 1 WHERE id = ?', [$id]);
        }

        return $notification;
    }

    public function markAllRead(array $user): void
    {
        [$where, $params] = $this->audience($user);
        $this->db->run("UPDATE notifications SET is_read = 1 WHERE $where AND is_read = 0", $params);
    }
}
