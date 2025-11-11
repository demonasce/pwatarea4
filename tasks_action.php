<?php
// tasks_action.php
require_once __DIR__.'/config.php';
require_login();

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$csrf   = $_POST['csrf'] ?? '';

// Para todas las acciones exigimos CSRF
if (!hash_equals($_SESSION['csrf'] ?? '', $csrf)) {
    echo json_encode(['ok' => false, 'error' => 'CSRF inválido']);
    exit;
}

try {
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $uid   = (int)(current_user()['id']);

        if (is_admin()) {
            $assigned = (int)($_POST['assigned_user_id'] ?? 0);
            if ($assigned > 0) $uid = $assigned;
        }

        if ($title === '') {
            echo json_encode(['ok' => false, 'error' => 'Título requerido']);
            exit;
        }

        $stmtU = $pdo->prepare("SELECT id, name, email FROM users WHERE id = :id");
        $stmtU->execute([':id' => $uid]);
        $user = $stmtU->fetch();
        if (!$user) {
            echo json_encode(['ok' => false, 'error' => 'Usuario destino inválido']);
            exit;
        }

        $stmt = $pdo->prepare("
          INSERT INTO tasks (user_id, title, description)
          VALUES (:uid, :title, :desc)
        ");
        $stmt->execute([
            ':uid' => $uid,
            ':title' => $title,
            ':desc' => $desc ?: null,
        ]);

        $taskId = (int)$pdo->lastInsertId();
        $taskRow = [
            'id' => $taskId,
            'title' => $title,
            'description' => $desc ?: '',
            'is_done' => false,
            'created_at' => date('Y-m-d H:i:s'),
            'user_name' => $user['name'],
            'user_email' => $user['email'],
        ];
        echo json_encode(['ok' => true, 'task' => $taskRow]);
        exit;
    }

    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT id, user_id, is_done FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $t = $stmt->fetch();
        if (!$t) {
            echo json_encode(['ok' => false, 'error' => 'Tarea no encontrada']);
            exit;
        }

        if (!is_admin() && (int)$t['user_id'] !== (int)current_user()['id']) {
            echo json_encode(['ok' => false, 'error' => 'No autorizado']);
            exit;
        }

        $new = (int)!((int)$t['is_done']);
        $upd = $pdo->prepare("UPDATE tasks SET is_done = :b WHERE id = :id");
        $upd->execute([':b' => $new, ':id' => $id]);

        echo json_encode(['ok' => true, 'is_done' => (bool)$new]);
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT id, user_id FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $t = $stmt->fetch();
        if (!$t) {
            echo json_encode(['ok' => false, 'error' => 'Tarea no encontrada']);
            exit;
        }

        if (!is_admin() && (int)$t['user_id'] !== (int)current_user()['id']) {
            echo json_encode(['ok' => false, 'error' => 'No autorizado']);
            exit;
        }

        $del = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
        $del->execute([':id' => $id]);

        echo json_encode(['ok' => true]);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Acción inválida']);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => 'Error inesperado']);
}
