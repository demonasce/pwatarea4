<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';

$_SESSION['counter'] = ($_SESSION['counter'] ?? 0) + 1;

header('Content-Type: text/plain; charset=utf-8');
echo "Session OK
";
echo "session_id: " . session_id() . "
";
echo "counter: " . $_SESSION['counter'] . "
";
$path = ini_get('session.save_path');
echo "session.save_path: " . $path . "
";
echo "is_writeable(session.save_path): " . (is_writable($path) ? 'yes' : 'no') . "
";
