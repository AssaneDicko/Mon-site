<?php
require_once __DIR__ . '/config.php';
require_login();
$userId = (int)$_SESSION['user_id'];
$q = trim($_GET['q'] ?? '');
$subject = trim($_GET['subject'] ?? '');
$sql = 'SELECT * FROM courses WHERE user_id = ?';
$args = [$userId];
if ($q !== '') { $sql .= ' AND (title LIKE ? OR subject LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }
if ($subject !== '') { $sql .= ' AND subject = ?'; $args[] = $subject; }
$sql .= ' ORDER BY created_at DESC';
$stmt = db()->prepare($sql); $stmt->execute($args); $courses = $stmt->fetchAll();
$stats = db()->prepare('SELECT COUNT(*) total, COALESCE(SUM(file_size),0) bytes, SUM(is_favorite=1) favorites FROM courses WHERE user_id=?');
$stats->execute([$userId]); $stat = $stats->fetch();
$subjects = db()->prepare('SELECT DISTINCT subject FROM courses WHERE user_id=? ORDER BY subject'); $subjects->execute([$userId]);
$subjectList = $subjects->fetchAll(PDO::FETCH_COLUMN);
function size_label(int $n): string { if ($n >= 1073741824) return round($n/1073741824,1).' Go'; if ($n >= 1048576) return round($n/1048576,1).' Mo'; if ($n >= 1024) return round($n/1024).' Ko'; return $n.' octets'; }
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Mes cours - MyCours</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark small">MC</span> MyCours</a><div class="user-area">Bonjour, <?= e($_SESSION['user_name']) ?> <a href="logout.php">Déconnexion</a></div></header>
<div class="layout"><aside class="sidebar"><p class="side-label">MENU</p><a class="active" href="index.php">▦ &nbsp; Mes cours</a><a href="upload.php">＋ &nbsp; Ajouter un cours</a><a href="index.php?favorite=1">★ &nbsp; Favoris</a><div class="side-help"><strong>Votre bibliothèque</strong><p>Gardez vos documents organisés et accessibles.</p></div></aside>
<main class="content"><div class="page-heading"><div><p class="eyebrow">VOTRE ESPACE PERSONNEL</p><h1>Mes cours</h1><p class="muted">Tous vos supports de formation réunis au même endroit.</p></div><a class="btn" href="upload.php">＋ Ajouter un cours</a></div>
<section class="stats"><div class="stat-card"><span>Documents</span><strong><?= (int)$stat['total'] ?></strong></div><div class="stat-card"><span>Espace utilisé</span><strong><?= size_label((int)$stat['bytes']) ?></strong></div><div class="stat-card"><span>Favoris</span><strong><?= (int)$stat['favorites'] ?></strong></div></section>
<form class="filters" method="get"><input name="q" placeholder="Rechercher un cours..." value="<?= e($q) ?>"><select name="subject"><option value="">Toutes les matières</option><?php foreach ($subjectList as $s): ?><option <?= $subject===$s?'selected':'' ?> value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?></select><button class="btn secondary">Rechercher</button></form>
<?php if (!$courses): ?><div class="empty"><div class="empty-icon">📚</div><h2>Aucun cours pour le moment</h2><p>Ajoutez votre premier document pour commencer votre bibliothèque.</p><a class="btn" href="upload.php">Ajouter mon premier cours</a></div>
<?php else: ?><div class="course-grid"><?php foreach ($courses as $c): ?><article class="course-card"><div class="file-icon"><?= strtoupper(pathinfo($c['original_name'], PATHINFO_EXTENSION)) ?></div><div class="course-info"><span class="subject"><?= e($c['subject']) ?></span><h3><?= e($c['title']) ?></h3><p><?= e($c['description'] ?? '') ?></p><small><?= e($c['original_name']) ?> · <?= size_label((int)$c['file_size']) ?></small></div><div class="card-actions"><a title="Télécharger" href="download.php?id=<?= (int)$c['id'] ?>">↓</a><form method="post" action="favorite.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button title="Favori" class="icon-btn"><?= $c['is_favorite']?'★':'☆' ?></button></form><form method="post" action="delete.php" onsubmit="return confirm('Supprimer ce cours ?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button title="Supprimer" class="icon-btn danger">×</button></form></div></article><?php endforeach; ?></div><?php endif; ?>
<footer>© <?= date('Y') ?> MyCours · Votre bibliothèque de cours</footer></main></div></body></html>
