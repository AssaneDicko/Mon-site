<?php
require_once __DIR__ . '/config.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php'); exit;
    }
    $error = 'Adresse e-mail ou mot de passe incorrect.';
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Connexion - MyCours</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><main class="auth-card"><div class="brand-mark">MC</div><h1>Bienvenue sur MyCours</h1><p>Retrouvez tous vos cours au même endroit.</p>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Adresse e-mail</label><input type="email" name="email" autocomplete="username" required>
<label>Mot de passe</label><input type="password" name="password" autocomplete="current-password" required>
<button class="btn full">Se connecter</button></form><small>Première utilisation ? <a href="install.php">Créer le compte administrateur</a></small></main></body></html>
