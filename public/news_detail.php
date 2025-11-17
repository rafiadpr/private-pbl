<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/News.php';

session_protect();

$settingsModel = new Settings();
$newsModel = new News();

$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = $id > 0 ? $newsModel->getById($id) : ['success' => false];
$item = $res['data'] ?? null;
// Hanya tampilkan jika status published di halaman publik
$isPublished = isset($item['status']) ? ($item['status'] === 'published') : false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($item['title'] ?? ($site['site_title'] ?? 'Detail Berita'), ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <style>
        .cover-img { max-height: 360px; object-fit: cover; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="mb-3">
            <a href="news.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Berita</a>
        </div>

        <?php if (!$item || !$isPublished): ?>
            <div class="alert alert-warning">Berita tidak ditemukan atau belum dipublikasikan.</div>
        <?php else: ?>
            <article class="mb-4">
                <h1 class="h3 mb-2"><?php echo htmlspecialchars($item['title'] ?? 'Tanpa Judul', ENT_QUOTES); ?></h1>
                <?php if (!empty($item['published_at'])): ?>
                    <p class="text-muted"><small>Dipublikasikan: <?php echo htmlspecialchars(date('d M Y', strtotime((string)$item['published_at'])), ENT_QUOTES); ?></small></p>
                <?php endif; ?>
                <?php if (!empty($item['cover_image'])): ?>
                    <img src="<?php echo htmlspecialchars($item['cover_image'], ENT_QUOTES); ?>" class="img-fluid rounded mb-3 cover-img" alt="Cover">
                <?php endif; ?>
                <div class="content">
                    <?php // Konten diasumsikan aman dari XSS karena dikontrol oleh admin/editor
                    echo $item['content'] ?? ''; ?>
                </div>
            </article>
        <?php endif; ?>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>