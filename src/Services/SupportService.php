<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Http\ValidationException;

/** Support chat: one conversation per investor, answered by the admin team. */
final class SupportService
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /** @return list<array> messages of one conversation, oldest first */
    public function conversation(int $userId): array
    {
        return $this->db->all('SELECT * FROM support_messages WHERE user_id = ? ORDER BY id', [$userId]);
    }

    /** @return list<array> one row per conversation with its latest message and unread count */
    public function conversations(): array
    {
        return $this->db->all(
            "SELECT u.id AS user_id, u.name AS user_name, u.email AS user_email,
                    MAX(m.created_at) AS last_message_at,
                    SUM(m.sender = 'user' AND m.is_read = 0) AS unread
             FROM support_messages m JOIN users u ON u.id = m.user_id
             GROUP BY u.id, u.name, u.email
             ORDER BY unread > 0 DESC, last_message_at DESC"
        );
    }

    /** Number of conversations with unread investor messages. */
    public function unreadConversationCount(): int
    {
        return (int) $this->db->value(
            "SELECT COUNT(DISTINCT user_id) FROM support_messages WHERE sender = 'user' AND is_read = 0"
        );
    }

    /** Mark messages from the other side as read. */
    public function markRead(int $userId, string $readBy): void
    {
        $sender = $readBy === 'support' ? 'user' : 'support';
        $this->db->run(
            'UPDATE support_messages SET is_read = 1 WHERE user_id = ? AND sender = ? AND is_read = 0',
            [$userId, $sender]
        );
    }

    /**
     * Add a message to a conversation.
     *
     * @param string $sender user|support
     */
    public function post(int $conversationUserId, string $sender, array $author, mixed $body): void
    {
        $body = trim(is_string($body) ? $body : '');
        if ($body === '') {
            throw new ValidationException('لطفا متن پیام را وارد کنید.');
        }
        if (mb_strlen($body) > 5000) {
            throw new ValidationException('متن پیام نباید بیشتر از ۵۰۰۰ کاراکتر باشد.');
        }

        $files = new FileStorage();
        $attachment = $files->storeUpload('attachment', FileStorage::ATTACHMENTS, config('uploads.attachment_types'));
        $originalName = $attachment === null ? null : mb_substr(basename((string) $_FILES['attachment']['name']), 0, 255);

        try {
            $this->db->insert('support_messages', [
                'user_id'         => $conversationUserId,
                'sender'          => $sender,
                'author_id'       => $author['id'],
                'body'            => $body,
                'attachment'      => $attachment,
                'attachment_name' => $originalName,
                'is_read'         => 0,
                'created_at'      => now_utc(),
            ]);
        } catch (\Throwable $e) {
            $files->delete(FileStorage::ATTACHMENTS, $attachment);
            throw $e;
        }

        $notifications = new NotificationService();
        if ($sender === 'user') {
            $notifications->notifyAdmins("پیام پشتیبانی جدید از «{$author['name']}».", "/admin/support/$conversationUserId");
        } else {
            $notifications->notifyUser($conversationUserId, 'یک پیام جدید از پشتیبانی دریافت کردید.', '/dashboard/support');
        }
    }
}
