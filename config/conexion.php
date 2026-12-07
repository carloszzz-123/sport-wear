<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function env_val(array $keys, string $default = ''): string {
    foreach ($keys as $key) {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return (string)$val;
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string)$_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return (string)$_SERVER[$key];
        }
    }
    return $default;
}

$host = env_val(['MYSQLHOST', 'MYSQL_HOST'], 'localhost');
$port = env_val(['MYSQLPORT', 'MYSQL_PORT'], '3306');
$db   = env_val(['MYSQLDATABASE', 'MYSQL_DATABASE'], 'sport_wear_db');
$user = env_val(['MYSQLUSER', 'MYSQL_USER'], 'root');
$pass = env_val(['MYSQLPASSWORD', 'MYSQL_PASSWORD', 'MYSQL_ROOT_PASSWORD'], '');

// Si existe MYSQL_URL o DATABASE_URL (ej. mysql://user:pass@host:port/db) y falta host/db
$url = env_val(['MYSQL_URL', 'DATABASE_URL'], '');
if ($url !== '' && ($host === 'localhost' || $db === 'sport_wear_db')) {
    $parts = parse_url($url);
    if (is_array($parts)) {
        $host = $parts['host'] ?? $host;
        $port = isset($parts['port']) ? (string)$parts['port'] : $port;
        $db   = isset($parts['path']) ? ltrim($parts['path'], '/') : $db;
        $user = $parts['user'] ?? $user;
        $pass = $parts['pass'] ?? $pass;
    }
}

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
} catch (PDOException $e) {
    error_log('Error de conexión PDO: ' . $e->getMessage());
    http_response_code(500);
    exit("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

function esc(?string $valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function formatear_soles($monto): string {
    return "S/ " . number_format((float)$monto, 2, '.', ',');
}

function usuario_logueado(): bool {
    return !empty($_SESSION['usuario_id']);
}

function cantidad_carrito(): int {
    if (empty($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
        return 0;
    }
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += (int)($item['cantidad'] ?? 1);
    }
    return $total;
}
