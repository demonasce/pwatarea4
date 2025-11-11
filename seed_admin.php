<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
header('Content-Type: text/plain; charset=utf-8');

try {
    // Ensure roles
    $pdo->exec("INSERT IGNORE INTO roles (id,name) VALUES (1,'admin'),(2,'user')");

    // Create or update admin user
    $email = 'admin@example.com';
    $name  = 'Admin';
    $pass  = 'admin123';

    $roleId = (int)$pdo->query("SELECT id FROM roles WHERE name='admin'")->fetchColumn();
    if (!$roleId) { throw new RuntimeException('No role admin'); }

    $exists = $pdo->prepare("SELECT id FROM users WHERE email=:e");
    $exists->execute([':e'=>$email]);
    $uid = $exists->fetchColumn();

    if ($uid) {
        $stmt = $pdo->prepare("UPDATE users SET name=:n, password_hash=:h, role_id=:r WHERE id=:id");
        $stmt->execute([':n'=>$name, ':h'=>password_hash($pass, PASSWORD_BCRYPT), ':r'=>$roleId, ':id'=>$uid]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role_id) VALUES (:n,:e,:h,:r)");
        $stmt->execute([':n'=>$name, ':e'=>$email, ':h'=>password_hash($pass, PASSWORD_BCRYPT), ':r'=>$roleId]);
        $uid = (int)$pdo->lastInsertId();
    }

    // Auto-login
    $_SESSION['user'] = [
        'id' => (int)$uid,
        'name' => $name,
        'email' => $email,
        'role_name' => 'admin',
    ];

    echo "Seed OK. User: $email / $pass\n";
    echo "Sesión iniciada. Visita /tasks.php\n";
    echo "IMPORTANTE: elimina este archivo seed_admin.php después de usarlo.\n";
} catch (Throwable $e) {
    echo "Seed error: " . $e->getMessage() . "\n";
}
