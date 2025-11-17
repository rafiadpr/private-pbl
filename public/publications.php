<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/Publication.php';

session_protect();

$settingsModel = new Settings();
$pubModel = new Publication();

$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];

$limit = isset($_GET['limit']) ? max(1, min(50, (int)$_GET['limit'])) : 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$offset = ($page - 1) * $limit;

$listRes = $pubModel->getAll($limit, $offset, $search ?: null);
$items = $listRes['data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Publikasi', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0">Publikasi</h1>
            <a href="home.php" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
        </div>

        <form method="get" class="row g-2 mb-3">
            <div class="col-md-9">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" class="form-control" placeholder="Cari judul, penulis, atau jurnal...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <select name="limit" class="form-select">
                    <?php foreach ([10,20,30,50] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo ($opt === $limit) ? 'selected' : ''; ?>><?php echo $opt; ?>/halaman</option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>

        <?php if (!$items): ?>
            <div class="alert alert-info">Belum ada publikasi atau hasil pencarian kosong.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun</th>
                            <th>Jurnal</th>
                            <th>Tautan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['title'] ?? 'Tanpa Judul', ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($p['authors'] ?? '-', ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars((string)($p['year'] ?? '-'), ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($p['journal'] ?? '-', ENT_QUOTES); ?></td>
                                <td>
                                    <?php if (!empty($p['doi'])): ?>
                                        <a href="https://doi.org/<?php echo htmlspecialchars($p['doi'], ENT_QUOTES); ?>" target="_blank" rel="noopener">DOI</a>
                                    <?php endif; ?>
                                    <?php if (!empty($p['pdf_url'])): ?>
                                        <?php if (!empty($p['doi'])): ?> | <?php endif; ?>
                                        <a href="<?php echo htmlspecialchars($p['pdf_url'], ENT_QUOTES); ?>" target="_blank" rel="noopener">PDF</a>
                                    <?php endif; ?>
                                    <?php if (empty($p['doi']) && empty($p['pdf_url'])): ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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