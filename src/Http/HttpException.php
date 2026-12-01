<?php

declare(strict_types=1);

namespace App\Http;

use RuntimeException;

/** Aborts the request with an HTTP status code and a user-facing message. */
final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message = '')
    {
        parent::__construct($message, $status);
    }
}
