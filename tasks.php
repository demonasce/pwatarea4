<?php
// tasks.php
require_once __DIR__.'/config.php';
require_login();

$me = current_user() ?? ['name' => 'Invitado', 'role_name' => ''];

// Listado de usuarios (solo para admins, para asignar tareas)
$users = [];
if (is_admin()) {
    $users = $pdo->query("SELECT id, name, email FROM users ORDER BY name")->fetchAll();
}

// Cargar tareas (todas si admin, propias si user)
if (is_admin()) {
    $stmt = $pdo->query("
      SELECT t.id, t.title, t.description, t.is_done, t.created_at,
             u.id AS uid, u.name AS uname, u.email AS uemail
      FROM tasks t
      JOIN users u ON u.id = t.user_id
      ORDER BY t.created_at DESC
    ");
} else {
    $stmt = $pdo->prepare("
      SELECT t.id, t.title, t.description, t.is_done, t.created_at,
             u.id AS uid, u.name AS uname, u.email AS uemail
      FROM tasks t
      JOIN users u ON u.id = t.user_id
      WHERE t.user_id = :uid
      ORDER BY t.created_at DESC
    ");
    $stmt->execute([':uid' => current_user()['id']]);
}
$tasks = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tareas</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="topbar">
  <div>👤 <?= e($me['name'] ?? '') ?> (<?= e($me['role_name'] ?? '') ?>)</div>
  <nav>
    <a class="btn secondary" href="logout.php">Cerrar sesión</a>
  </nav>
</header>

<main class="container">
  <h1>Lista de Tareas</h1>

  <section class="card">
    <h2>Nueva tarea</h2>
    <form id="form-add">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <input type="text" name="title" placeholder="Título de la tarea" required>
      <textarea name="description" placeholder="Descripción (opcional)"></textarea>
      <?php if (is_admin()): ?>
        <label>Asignar a:
          <select name="assigned_user_id" required>
            <?php foreach ($users as $u): ?>
              <option value="<?= (int)$u['id'] ?>"><?= e($u['name']) ?> (<?= e($u['email']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </label>
      <?php endif; ?>
      <button class="btn" type="submit">Agregar</button>
    </form>
  </section>

  <section class="card">
    <h2>Tareas</h2>
    <ul id="task-list" class="task-list">
      <?php foreach ($tasks as $t): ?>
        <li data-id="<?= (int)$t['id'] ?>" class="<?= $t['is_done'] ? 'done':'' ?>">
          <label class="task-item">
            <input type="checkbox" class="toggle" <?= $t['is_done'] ? 'checked':'' ?>>
            <span class="title"><?= e($t['title']) ?></span>
          </label>
          <?php if (!empty($t['description'])): ?>
            <div class="desc"><?= nl2br(e($t['description'])) ?></div>
          <?php endif; ?>
          <div class="meta">
            <small>Creada: <?= e($t['created_at']) ?></small>
            <small>Usuario: <?= e($t['uname']) ?> (<?= e($t['uemail']) ?>)</small>
          </div>
          <div class="actions">
            <button class="btn danger delete">Eliminar</button>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</main>

<script>
const formAdd = document.getElementById('form-add');
const list = document.getElementById('task-list');

formAdd?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(formAdd);
  fd.append('action', 'add');
  const rsp = await fetch('tasks_action.php', { method: 'POST', body: fd });
  const data = await rsp.json();
  if (data.ok) {
    const li = document.createElement('li');
    li.dataset.id = data.task.id;
    li.className = data.task.is_done ? 'done' : '';
    li.innerHTML = `
      <label class="task-item">
        <input type="checkbox" class="toggle" ${data.task.is_done ? 'checked' : ''}>
        <span class="title"></span>
      </label>
      ${data.task.description ? `<div class="desc"></div>` : ``}
      <div class="meta">
        <small>Creada: ${data.task.created_at}</small>
        <small>Usuario: ${data.task.user_name} (${data.task.user_email})</small>
      </div>
      <div class="actions">
        <button class="btn danger delete">Eliminar</button>
      </div>
    `;
    li.querySelector('.title').textContent = data.task.title;
    if (data.task.description) li.querySelector('.desc').textContent = data.task.description;
    list.prepend(li);
    formAdd.reset();
  } else {
    alert(data.error || 'Error');
  }
});

list?.addEventListener('click', async (e) => {
  const target = e.target;
  const li = target.closest('li[data-id]');
  if (!li) return;

  if (target.classList.contains('toggle')) {
    const fd = new FormData();
    fd.append('action', 'toggle');
    fd.append('csrf', '<?= e($_SESSION['csrf']) ?>');
    fd.append('id', li.dataset.id);
    const rsp = await fetch('tasks_action.php', { method: 'POST', body: fd });
    const data = await rsp.json();
    if (data.ok) {
      li.classList.toggle('done', data.is_done);
    } else {
      alert(data.error || 'Error');
      target.checked = !target.checked;
    }
  }

  if (target.classList.contains('delete')) {
    if (!confirm('¿Eliminar esta tarea?')) return;
    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('csrf', '<?= e($_SESSION['csrf']) ?>');
    fd.append('id', li.dataset.id);
    const rsp = await fetch('tasks_action.php', { method: 'POST', body: fd });
    const data = await rsp.json();
    if (data.ok) {
      li.remove();
    } else {
      alert(data.error || 'Error');
    }
  }
});
</script>
</body>
</html>
