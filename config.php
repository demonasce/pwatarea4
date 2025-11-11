<?php
// config.php
declare(strict_types=1);

session_start();

$DB_HOST = 'localhost';     // Cambia según tu hosting
$DB_NAME = 'todo_app';
$DB_USER = 'root';          // En XAMPP normalmente 'root'
$DB_PASS = '';              // En XAMPP normalmente vacío

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (Throwable $e) {
    exit("Error de conexión a la BD");
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function current_user(): ?array { return $_SESSION['user'] ?? null; }

function is_admin(): bool { return (current_user()['role_name'] ?? '') === 'admin'; }

function require_login(): void {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}
