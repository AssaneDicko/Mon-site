<?php
require_once __DIR__ . '/config.php';
require_login();
$stmt = db()->prepare('SELECT * FROM courses WHERE id=? AND user_id=?');
$stmt->execute([(int)($_GET['id'] ?? 0), $_SESSION['user_id']]);
$c = $stmt->fetch();
if (!$c) { http_response_code(404); exit('Document introuvable.'); }
$path = __DIR__ . '/uploads/' . basename($c['stored_name']);
if (!is_file($path)) { http_response_code(404); exit('Fichier manquant.'); }
header('Content-Type: ' . $c['mime_type']);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . rawurlencode($c['original_name']) . '"');
readfile($path);
exit;
