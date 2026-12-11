<?php
declare(strict_types=1);

function load_environment_file(): void
{
    $path = dirname(__DIR__) . '/.env';
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        throw new RuntimeException('Could not read the .env file.');
    }

    foreach ($lines as $lineNumber => $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_starts_with($line, 'export ')) {
            $line = substr($line, 7);
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            throw new RuntimeException('Malformed .env entry on line ' . ($lineNumber + 1) . '.');
        }
        $key = trim(substr($line, 0, $separator));
        $value = trim(substr($line, $separator + 1));
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
            throw new RuntimeException('Invalid .env variable name on line ' . ($lineNumber + 1) . '.');
        }
        if (getenv($key) !== false) {
            continue;
        }

        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $quote = $value[0];
            if (strlen($value) < 2 || substr($value, -1) !== $quote) {
                throw new RuntimeException('Unclosed quote in .env entry on line ' . ($lineNumber + 1) . '.');
            }
            $value = substr($value, 1, -1);
            if ($quote === '"') {
                $value = stripcslashes($value);
            }
        }

        putenv($key . '=' . $value);
    }
}

load_environment_file();

function database_config(): array
{
    $host = getenv('DB_HOST');
    $name = getenv('DB_NAME');
    $user = getenv('DB_USER');

    if ($host === false || $name === false || $user === false || $host === '' || $name === '' || $user === '') {
        throw new RuntimeException('Set DB_HOST, DB_NAME, and DB_USER before starting the application.');
    }

    return [
        'host' => $host,
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => $name,
        'user' => $user,
        'password' => getenv('DB_PASSWORD') ?: '',
    ];
}

function database_connection(?string $database = null): PDO
{
    $config = database_config();
    $databaseName = $database ?? $config['name'];
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $databaseName
    );

    return new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
