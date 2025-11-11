<?php
// register.php
require_once __DIR__.'/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $csrf = $_POST['csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf'] ?? '', $csrf)) {
        $error = 'CSRF inválido.';
    } elseif (!$name || !$email || !$pass) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        // ¿Es el primer usuario? => admin
        $count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $roleName = $count === 0 ? 'admin' : 'user';

        $stmtRole = $pdo->prepare("SELECT id FROM roles WHERE name = :n");
        $stmtRole->execute([':n' => $roleName]);
        $roleId = (int)($stmtRole->fetchColumn() ?: 0);

        if (!$roleId) {
            $error = 'Rol no encontrado.';
        } else {
            try {
                $stmt = $pdo->prepare("
                  INSERT INTO users (name, email, password_hash, role_id)
                  VALUES (:name, :email, :hash, :role_id)
                ");
                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':hash' => password_hash($pass, PASSWORD_BCRYPT),
                    ':role_id' => $roleId,
                ]);

                // Autologin
                $_SESSION['user'] = [
                    'id' => (int)$pdo->lastInsertId(),
                    'name' => $name,
                    'email' => $email,
                    'role_name' => $roleName,
                ];
                header('Location: tasks.php');
                exit;
            } catch (Throwable $e) {
                $error = 'Email ya registrado.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrarme</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container">
    <h1>Crear cuenta</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="card">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <label>Nombre
        <input type="text" name="name" required>
      </label>
      <label>Email
        <input type="email" name="email" required>
      </label>
      <label>Contraseña
        <input type="password" name="password" required minlength="6">
      </label>
      <button class="btn" type="submit">Registrarme</button>
      <p class="hint">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </form>
  </main>
</body>
</html>
