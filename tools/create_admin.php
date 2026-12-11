<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$username = getenv('CMS_ADMIN_USER');
$password = getenv('CMS_ADMIN_PASSWORD');
if (!is_string($username) || !preg_match('/^[A-Za-z0-9_.-]{3,80}$/', $username)) {
    fwrite(STDERR, "Set CMS_ADMIN_USER to a 3-80 character username (letters, numbers, dot, underscore, or hyphen).\n");
    exit(1);
}
if (!is_string($password) || strlen($password) < 12) {
    fwrite(STDERR, "Set CMS_ADMIN_PASSWORD to a password with at least 12 characters.\n");
    exit(1);
}

$insert = db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
$insert->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
putenv('CMS_ADMIN_PASSWORD');
unset($password);
fwrite(STDOUT, "Admin account created for {$username}.\n");
