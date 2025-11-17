<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/Research.php';

session_protect();

$settingsModel = new Settings();
$resModel = new Research();

$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];

$limit = isset($_GET['limit']) ? max(1, min(50, (int)$_GET['limit'])) : 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$offset = ($page - 1) * $limit;

$listRes = $resModel->getAll($limit, $offset, $search ?: null);
$items = $listRes['data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Penelitian', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0">Penelitian</h1>
            <a href="home.php" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
        </div>

        <form method="get" class="row g-2 mb-3">
            <div class="col-md-9">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" class="form-control" placeholder="Cari judul atau tim penelitian...">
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
            <div class="alert alert-info">Belum ada penelitian atau hasil pencarian kosong.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($items as $r): ?>
                    <?php
                    $years = [];
                    if (!empty($r['start_year'])) $years[] = (string)$r['start_year'];
                    if (!empty($r['end_year'])) $years[] = (string)$r['end_year'];
                    $yearRange = $years ? implode(' - ', $years) : null;
                    $sum = (string)($r['summary'] ?? '');
                    $excerpt = $sum ? mb_substr(strip_tags($sum), 0, 160) : '';
                    ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?php echo htmlspecialchars($r['title'] ?? 'Tanpa Judul', ENT_QUOTES); ?></h5>
                            <small class="text-muted">
                                <?php echo htmlspecialchars($r['status'] ?? '-', ENT_QUOTES); ?>
                                <?php if ($yearRange): ?> | <?php echo htmlspecialchars($yearRange, ENT_QUOTES); ?><?php endif; ?>
                            </small>
                        </div>
                        <?php if (!empty($r['team'])): ?><p class="mb-1"><strong>Tim:</strong> <?php echo htmlspecialchars($r['team'], ENT_QUOTES); ?></p><?php endif; ?>
                        <?php if ($excerpt): ?><p class="mb-1"><?php echo htmlspecialchars($excerpt, ENT_QUOTES); ?><?php echo (mb_strlen(strip_tags($sum)) > 160) ? '...' : ''; ?></p><?php endif; ?>
                        <div>
                            <?php if (!empty($r['document_url'])): ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($r['document_url'], ENT_QUOTES); ?>" target="_blank" rel="noopener">Dokumen</a>
                            <?php endif; ?>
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