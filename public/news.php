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

$limit = isset($_GET['limit']) ? max(1, min(20, (int)$_GET['limit'])) : 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$offset = ($page - 1) * $limit;

$listRes = $newsModel->getAll($limit, $offset, $search ?: null, 'published');
$items = $listRes['data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Berita', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <style>
        .news-card-img { max-height: 160px; object-fit: cover; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0">Berita</h1>
            <a href="home.php" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
        </div>

        <form method="get" class="row g-2 mb-3">
            <div class="col-sm-8 col-md-9">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" class="form-control" placeholder="Cari judul atau konten...">
            </div>
            <div class="col-sm-4 col-md-3 d-flex gap-2">
                <select name="limit" class="form-select">
                    <?php foreach ([5,10,15,20] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo ($opt === $limit) ? 'selected' : ''; ?>><?php echo $opt; ?>/halaman</option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>

        <?php if (!$items): ?>
            <div class="alert alert-info">Belum ada berita yang dipublikasikan atau hasil pencarian kosong.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($items as $n): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <?php if (!empty($n['cover_image'])): ?>
                                <img src="<?php echo htmlspecialchars($n['cover_image'], ENT_QUOTES); ?>" class="card-img-top news-card-img" alt="Cover">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="news_detail.php?id=<?php echo (int)($n['id'] ?? 0); ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($n['title'] ?? 'Tanpa Judul', ENT_QUOTES); ?>
                                    </a>
                                </h5>
                                <p class="text-muted mb-2">
                                    <?php if (!empty($n['published_at'])): ?>
                                        <small>Dipublikasikan: <?php echo htmlspecialchars(date('d M Y', strtotime((string)$n['published_at'])), ENT_QUOTES); ?></small>
                                    <?php endif; ?>
                                </p>
                                <p class="card-text flex-grow-1">
                                    <?php
                                    $content = (string)($n['content'] ?? '');
                                    $excerpt = mb_substr(strip_tags($content), 0, 140);
                                    echo htmlspecialchars($excerpt, ENT_QUOTES);
                                    ?>
                                    <?php if (mb_strlen(strip_tags($content)) > 140): ?>
                                        ...
                                    <?php endif; ?>
                                </p>
                                <div>
                                    <a class="btn btn-sm btn-outline-primary" href="news_detail.php?id=<?php echo (int)($n['id'] ?? 0); ?>">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <nav aria-label="Navigasi halaman" class="mt-3">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(['search' => $search, 'limit' => $limit, 'page' => max(1, $page - 1)]); ?>">Sebelumnya</a>
                    </li>
                    <li class="page-item">
                        <span class="page-link">Halaman <?php echo (int)$page; ?></span>
                    </li>
                    <li class="page-item <?php echo (count($items) < $limit) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(['search' => $search, 'limit' => $limit, 'page' => $page + 1]); ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>