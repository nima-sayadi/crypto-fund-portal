<?php

declare(strict_types=1);

/*
 * Create (or promote) a super admin account.
 *
 *   php bin/create-admin.php admin@example.com "Admin Name"
 *
 * The account logs in like everyone else, with a code sent to its email.
 */

use App\Database;
use App\Services\LoginService;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require dirname(__DIR__) . '/src/bootstrap.php';

[$script, $email, $name] = array_pad($argv, 3, null);
if ($email === null || $name === null || trim($name) === '') {
    fwrite(STDERR, "Usage: php bin/create-admin.php <email> \"<name>\"\n");
    exit(1);
}

try {
    $email = LoginService::normalizeEmail($email);
} catch (Throwable $e) {
    fwrite(STDERR, "Invalid email address.\n");
    exit(1);
}

$db = Database::connection();
$existing = $db->first('SELECT id FROM users WHERE email = ?', [$email]);

if ($existing !== null) {
    $db->run("UPDATE users SET role = 'super_admin', name = ? WHERE id = ?", [trim($name), $existing['id']]);
    echo "Existing account $email promoted to super admin.\n";
} else {
    $db->insert('users', ['email' => $email, 'name' => trim($name), 'role' => 'super_admin', 'created_at' => now_utc()]);
    echo "Super admin $email created.\n";
}
