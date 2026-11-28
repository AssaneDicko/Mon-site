<?php
require_once __DIR__ . '/config.php';
$message = '';
$count = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 8) {
        $stmt = db()->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
        $message = 'Compte administrateur créé. Connectez-vous puis supprimez install.php du serveur.';
        $count = 1;
    } else {
        $message = 'Vérifiez les champs : mot de passe de 8 caractères minimum.';
    }
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Installation MyCours</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><main class="auth-card"><div class="brand-mark">MC</div><h1>Installation MyCours</h1>
<?php if ($message): ?><p class="notice"><?= e($message) ?></p><?php endif; ?>
<?php if ($count === 0): ?>
<p>Créez votre premier compte administrateur.</p>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Nom complet</label><input name="name" required>
<label>Adresse e-mail</label><input type="email" name="email" required>
<label>Mot de passe (8 caractères minimum)</label><input type="password" name="password" minlength="8" required>
<button class="btn full">Créer mon compte</button></form>
<?php else: ?><p>Un compte existe déjà. <a href="login.php">Se connecter</a>.</p><?php endif; ?>
</main></body></html>
