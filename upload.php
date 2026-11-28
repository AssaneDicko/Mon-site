<?php
require_once __DIR__ . '/config.php';
require_login();
$error = '';
$allowed = ['pdf','doc','docx','ppt','pptx','xls','xlsx','txt','jpg','jpeg','png','webp'];
$maxSize = 20 * 1024 * 1024;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $file = $_FILES['course_file'] ?? null;
    if (!$title || !$subject || !$file || $file['error'] !== UPLOAD_ERR_OK) $error = 'Veuillez remplir les champs et sélectionner un fichier.';
    elseif ($file['size'] > $maxSize) $error = 'Le fichier dépasse la limite de 20 Mo.';
    else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($file['tmp_name']) ?: 'application/octet-stream';
        if (!in_array($ext, $allowed, true)) $error = 'Format non autorisé.';
        else {
            $stored = bin2hex(random_bytes(18)) . '.' . $ext;
            $dir = __DIR__ . '/uploads';
            if (!is_dir($dir)) mkdir($dir, 0750, true);
            if (move_uploaded_file($file['tmp_name'], $dir . '/' . $stored)) {
                $stmt = db()->prepare('INSERT INTO courses(user_id,title,subject,description,original_name,stored_name,mime_type,file_size) VALUES(?,?,?,?,?,?,?,?)');
                $stmt->execute([$_SESSION['user_id'],$title,$subject,$description,$file['name'],$stored,$mime,$file['size']]);
                header('Location: index.php'); exit;
            } else $error = 'Impossible d’enregistrer le fichier. Vérifiez les permissions du dossier uploads.';
        }
    }
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ajouter un cours - MyCours</title><link rel="stylesheet" href="assets/style.css"></head><body><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark small">MC</span> MyCours</a><a href="logout.php">Déconnexion</a></header><main class="form-wrap"><a class="back" href="index.php">← Retour à mes cours</a><h1>Ajouter un cours</h1><p class="muted">Ajoutez un document à votre bibliothèque personnelle.</p><?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form class="panel" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Titre du cours</label><input name="title" required placeholder="Ex. Introduction à l'informatique"><label>Matière</label><input name="subject" required placeholder="Ex. Informatique"><label>Description (facultatif)</label><textarea name="description" rows="4" placeholder="Quelques détails sur ce cours..."></textarea><label>Fichier du cours</label><input type="file" name="course_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.webp" required><small>Formats acceptés : PDF, Word, PowerPoint, Excel, TXT et images. Maximum 20 Mo.</small><button class="btn full">Enregistrer le cours</button></form></main></body></html>
