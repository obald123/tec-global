<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

try {
    $pdo = db();
} catch (PDOException | RuntimeException $error) {
    error_log('Tec-Global CMS database unavailable: ' . $error->getMessage());
    http_response_code(503);
    exit('The CMS database is unavailable. Check the server configuration and database setup.');
}

require_admin();
