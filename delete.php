<?php
require_once __DIR__ . '/config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$stmt = db()->prepare('SELECT stored_name FROM courses WHERE id=? AND user_id=?');
$stmt->execute([(int)($_POST['id'] ?? 0), $_SESSION['user_id']]);
$c = $stmt->fetch();
if ($c) {
    db()->prepare('DELETE FROM courses WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $_SESSION['user_id']]);
    $path = __DIR__ . '/uploads/' . basename($c['stored_name']);
    if (is_file($path)) unlink($path);
}
header('Location: index.php'); exit;
