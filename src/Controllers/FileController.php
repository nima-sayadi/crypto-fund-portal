<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Http\HttpException;
use App\Security\Auth;
use App\Services\FileStorage;

/** Serves uploaded files to their owner and to admins only. */
final class FileController
{
    public function receipt(string $name): void
    {
        $order = Database::connection()->first('SELECT user_id FROM orders WHERE proof_file = ?', [$name]);
        $this->authorize($order['user_id'] ?? null);

        (new FileStorage())->send(FileStorage::RECEIPTS, $name);
    }

    public function attachment(string $name): void
    {
        $message = Database::connection()->first(
            'SELECT user_id, attachment_name FROM support_messages WHERE attachment = ?',
            [$name]
        );
        $this->authorize($message['user_id'] ?? null);

        (new FileStorage())->send(FileStorage::ATTACHMENTS, $name, $message['attachment_name'] ?: null);
    }

    private function authorize(mixed $ownerId): void
    {
        if ($ownerId === null || (!Auth::isAdmin() && (int) $ownerId !== Auth::id())) {
            throw new HttpException(404);
        }
    }
}
