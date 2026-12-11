<?php
declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = rawurldecode(is_string($requestPath) ? $requestPath : '/');
$requestPath = str_replace('\\', '/', $requestPath);
$segments = explode('/', trim($requestPath, '/'));

foreach ($segments as $segment) {
    if ($segment === '..' || ($segment !== '' && $segment[0] === '.')) {
        http_response_code(404);
        exit;
    }
}

$privateDirectories = ['app', 'config', 'database', 'legacy', 'tools'];
if (isset($segments[0]) && in_array(strtolower($segments[0]), $privateDirectories, true)) {
    http_response_code(404);
    exit;
}

$extension = strtolower(pathinfo($requestPath, PATHINFO_EXTENSION));
if (isset($segments[0]) && strtolower($segments[0]) === 'uploads' && in_array($extension, ['php', 'phtml', 'phar'], true)) {
    http_response_code(404);
    exit;
}

$root = realpath(dirname(__DIR__));
$requestedPath = realpath($root . DIRECTORY_SEPARATOR . ltrim($requestPath, '/'));
if ($requestedPath === false || !str_starts_with($requestedPath, $root . DIRECTORY_SEPARATOR) && $requestedPath !== $root) {
    http_response_code(404);
    exit;
}

if (is_dir($requestedPath)) {
    if ($requestedPath === $root) {
        require $root . '/index.php';
        exit;
    }
    http_response_code(404);
    exit;
}

return false;
