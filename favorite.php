<?php
require_once __DIR__ . '/config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    db()->prepare('UPDATE courses SET is_favorite=1-is_favorite WHERE id=? AND user_id=?')->execute([(int)($_POST['id'] ?? 0), $_SESSION['user_id']]);
}
header('Location: index.php'); exit;
