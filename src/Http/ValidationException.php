<?php

declare(strict_types=1);

namespace App\Http;

use RuntimeException;

/** A business-rule or input error whose message is safe to show to the user. */
final class ValidationException extends RuntimeException
{
}
