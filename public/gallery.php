<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/Gallery.php';

session_protect();

$settingsModel = new Settings();
$galleryModel = new Gallery();

$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];

$limit = isset($_GET['limit']) ? max(1, min(24, (int)$_GET['limit'])) : 12;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$offset = ($page - 1) * $limit;

$listRes = $galleryModel->getAll($limit, $offset, $search ?: null, 'published');
$items = $listRes['data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Galeri', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <style>
        .gallery-img { width: 100%; height: 180px; object-fit: cover; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0">Galeri</h1>
            <a href="home.php" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
        </div>

        <form method="get" class="row g-2 mb-3">
            <div class="col-sm-8 col-md-9">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" class="form-control" placeholder="Cari foto atau deskripsi...">
            </div>
            <div class="col-sm-4 col-md-3 d-flex gap-2">
                <select name="limit" class="form-select">
                    <?php foreach ([12,24,36] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo ($opt === $limit) ? 'selected' : ''; ?>>Tampilkan <?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>

        <?php if (!$items): ?>
            <div class="alert alert-info">Belum ada item galeri atau hasil pencarian kosong.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($items as $g): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100">
                            <?php if (!empty($g['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($g['image_path'], ENT_QUOTES); ?>" alt="Gambar" class="gallery-img card-img-top" />
                            <?php endif; ?>
                            <div class="card-body">
                                <h6 class="card-title mb-1"><?php echo htmlspecialchars($g['title'] ?? 'Tanpa Judul', ENT_QUOTES); ?></h6>
                                <?php if (!empty($g['description'])): ?>
                                    <p class="card-text text-muted mb-0">
                                        <?php
                                        $desc = (string)$g['description'];
                                        $excerpt = mb_substr(strip_tags($desc), 0, 80);
                                        echo htmlspecialchars($excerpt, ENT_QUOTES);
                                        echo (mb_strlen(strip_tags($desc)) > 80) ? '...' : '';
                                        ?>
                                    </p>
                                <?php endif; ?>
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
                    <li class="page-item"><span class="page-link">Halaman <?php echo (int)$page; ?></span></li>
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