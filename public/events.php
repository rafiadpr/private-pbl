<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/Event.php';

session_protect();

$settingsModel = new Settings();
$eventModel = new Event();

$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];

$limit = isset($_GET['limit']) ? max(1, min(20, (int)$_GET['limit'])) : 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$offset = ($page - 1) * $limit;
$showUpcoming = isset($_GET['upcoming']) ? (bool)$_GET['upcoming'] : false;

if ($showUpcoming) {
    $listRes = $eventModel->getUpcomingEventsFromView($limit);
    $items = $listRes['data'] ?? [];
} else {
    $listRes = $eventModel->getAll($limit, $offset, $search ?: null);
    $items = $listRes['data'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Agenda', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0">Agenda</h1>
            <a href="home.php" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
        </div>

        <form method="get" class="row g-2 mb-3">
            <div class="col-sm-8 col-md-9">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" class="form-control" placeholder="Cari agenda...">
            </div>
            <div class="col-sm-4 col-md-3 d-flex gap-2">
                <select name="limit" class="form-select">
                    <?php foreach ([5,10,15,20] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo ($opt === $limit) ? 'selected' : ''; ?>><?php echo $opt; ?>/halaman</option>
                    <?php endforeach; ?>
                </select>
                <div class="form-check align-self-center">
                    <input class="form-check-input" type="checkbox" value="1" id="upcoming" name="upcoming" <?php echo $showUpcoming ? 'checked' : ''; ?> />
                    <label class="form-check-label" for="upcoming">Hanya yang akan datang</label>
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        <?php if (!$items): ?>
            <div class="alert alert-info">Belum ada agenda atau hasil pencarian kosong.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($items as $e): ?>
                    <?php
                    $dateRaw = $e['event_date'] ?? $e['start_date'] ?? $e['date'] ?? $e['scheduled_at'] ?? null;
                    $dateFmt = $dateRaw ? date('d M Y', strtotime((string)$dateRaw)) : null;
                    $desc = (string)($e['description'] ?? $e['summary'] ?? '');
                    $excerpt = $desc ? mb_substr(strip_tags($desc), 0, 160) : '';
                    ?>
                    <a class="list-group-item list-group-item-action" href="#" onclick="return false;">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?php echo htmlspecialchars($e['title'] ?? 'Tanpa Judul', ENT_QUOTES); ?></h5>
                            <?php if ($dateFmt): ?><small class="text-muted"><?php echo htmlspecialchars($dateFmt, ENT_QUOTES); ?></small><?php endif; ?>
                        </div>
                        <?php if ($excerpt): ?><p class="mb-1"><?php echo htmlspecialchars($excerpt, ENT_QUOTES); ?><?php echo (mb_strlen(strip_tags($desc)) > 160) ? '...' : ''; ?></p><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <nav aria-label="Navigasi halaman" class="mt-3">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo ($page <= 1 || $showUpcoming) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(['search' => $search, 'limit' => $limit, 'page' => max(1, $page - 1), 'upcoming' => $showUpcoming ? 1 : 0]); ?>">Sebelumnya</a>
                    </li>
                    <li class="page-item"><span class="page-link">Halaman <?php echo (int)$page; ?></span></li>
                    <li class="page-item <?php echo ($showUpcoming || count($items) < $limit) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(['search' => $search, 'limit' => $limit, 'page' => $page + 1, 'upcoming' => $showUpcoming ? 1 : 0]); ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>