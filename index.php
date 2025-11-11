<?php
// index.php
require_once __DIR__.'/config.php';

if (current_user()) {
    header('Location: tasks.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lista de Tareas</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container">
    <h1>Lista de Tareas</h1>
    <p>Inicia sesión o crea tu cuenta.</p>
    <div class="actions">
      <a class="btn" href="login.php">Iniciar sesión</a>
      <a class="btn secondary" href="register.php">Registrarme</a>
    </div>
  </main>
</body>
</html>
