<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/News.php';
require_once __DIR__ . '/../models/Events.php';
require_once __DIR__ . '/../models/Gallery.php';
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../models/Research.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ActivityLog.php';
require_once __DIR__ . '/../controllers/dashboard_controller.php';

session_protect();
require_login();

// Token CSRF untuk form admin
$csrf = csrf_token();

$user = current_user();
$isAdmin = user_is_admin();
$isEditor = user_is_editor();

// Tangani aksi cepat (hanya admin)
$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($isAdmin && in_array($action, ['refresh_dashboard', 'refresh_all_views'], true)) {
        $dc = new DashboardController();
        if ($action === 'refresh_dashboard') {
            $res = $dc->refresh($_POST);
        } else {
            $res = $dc->refreshAllViews($_POST);
        }
        $flash = $res['message'] ?? ($res['success'] ? 'Aksi berhasil' : 'Aksi gagal');
        if (!$res['success']) {
            $flash .= isset($res['error']) ? ' — ' . $res['error'] : '';
        }
    } else {
        $flash = 'Aksi tidak diizinkan atau tidak dikenal';
    }
}

// Ambil data terbaru untuk ringkasan
$newsModel = new News();
$eventsModel = new Event();
$galleryModel = new Gallery();
$pubModel = new Publication();
$resModel = new Research();
$userModel = new User();
$logModel = new ActivityLog();

$latestNews = $newsModel->getAll(5)['data'] ?? [];
$latestEvents = $eventsModel->getAll(5)['data'] ?? [];
$latestGallery = $galleryModel->getAll(5)['data'] ?? [];
$latestPublications = $pubModel->getAll(5)['data'] ?? [];
$latestResearch = $resModel->getAll(5)['data'] ?? [];
$latestUsers = $isAdmin ? ($userModel->getAll(5)['data'] ?? []) : [];
$recentActivities = $logModel->list(10)['data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Admin</title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 220px; float: left; }
        .content { margin-left: 240px; }
        .card-table tbody tr td { vertical-align: middle; }
    </style>
    <?php // Navbar uses role-based rendering ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="content p-3">
        <div class="container-fluid py-3">
            <?php if ($flash): ?>
                <div class="alert alert-info" role="alert">
                    <?php echo htmlspecialchars($flash, ENT_QUOTES); ?>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="mb-0">Dashboard</h2>
                    <small class="text-muted">Halo, <?php echo htmlspecialchars($user['name'] ?? $user['email'] ?? 'Pengguna', ENT_QUOTES); ?></small>
                </div>
                <?php if ($isAdmin): ?>
                    <div class="d-flex gap-2">
                        <form method="post" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>" />
                            <input type="hidden" name="action" value="refresh_dashboard" />
                            <button class="btn btn-sm btn-outline-primary">Refresh Dashboard</button>
                        </form>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>" />
                            <input type="hidden" name="action" value="refresh_all_views" />
                            <button class="btn btn-sm btn-outline-secondary">Refresh Semua Views</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">Berita Terbaru</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 card-table">
                                <thead><tr><th>Judul</th><th>Tanggal</th></tr></thead>
                                <tbody>
                                <?php foreach ($latestNews as $n): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($n['title'] ?? '—', ENT_QUOTES); ?></td>
                                        <td class="text-nowrap"><?php echo htmlspecialchars($n['published_at'] ?? $n['created_at'] ?? '—', ENT_QUOTES); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestNews): ?>
                                    <tr><td colspan="2"><em>Belum ada data</em></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/pbl_lab_dt/admin/manage_news.php" class="btn btn-sm btn-primary">Kelola Berita</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">Agenda Mendatang</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 card-table">
                                <thead><tr><th>Agenda</th><th>Mulai</th><th>Lokasi</th></tr></thead>
                                <tbody>
                                <?php foreach ($latestEvents as $e): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($e['title'] ?? '—', ENT_QUOTES); ?></td>
                                        <td class="text-nowrap"><?php echo htmlspecialchars($e['start_date'] ?? '—', ENT_QUOTES); ?></td>
                                        <td><?php echo htmlspecialchars($e['location'] ?? '—', ENT_QUOTES); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestEvents): ?>
                                    <tr><td colspan="3"><em>Belum ada data</em></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/pbl_lab_dt/admin/manage_events.php" class="btn btn-sm btn-primary">Kelola Agenda</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">Galeri Terbaru</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 card-table">
                                <thead><tr><th>Judul</th><th>Diupload</th></tr></thead>
                                <tbody>
                                <?php foreach ($latestGallery as $g): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($g['title'] ?? '—', ENT_QUOTES); ?></td>
                                        <td class="text-nowrap"><?php echo htmlspecialchars($g['created_at'] ?? '—', ENT_QUOTES); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestGallery): ?>
                                    <tr><td colspan="2"><em>Belum ada data</em></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/pbl_lab_dt/admin/manage_gallery.php" class="btn btn-sm btn-primary">Kelola Galeri</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">Publikasi Terbaru</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 card-table">
                                <thead><tr><th>Judul</th><th>Tahun</th><th>Jurnal</th></tr></thead>
                                <tbody>
                                <?php foreach ($latestPublications as $p): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($p['title'] ?? '—', ENT_QUOTES); ?></td>
                                        <td class="text-nowrap"><?php echo htmlspecialchars($p['year'] ?? '—', ENT_QUOTES); ?></td>
                                        <td><?php echo htmlspecialchars($p['journal'] ?? '—', ENT_QUOTES); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestPublications): ?>
                                    <tr><td colspan="3"><em>Belum ada data</em></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/pbl_lab_dt/admin/manage_publications.php" class="btn btn-sm btn-primary">Kelola Publikasi</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">Penelitian Terbaru</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 card-table">
                                <thead><tr><th>Judul</th><th>Status</th></tr></thead>
                                <tbody>
                                <?php foreach ($latestResearch as $r): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($r['title'] ?? '—', ENT_QUOTES); ?></td>
                                        <td class="text-nowrap"><span class="badge bg-secondary"><?php echo htmlspecialchars($r['status'] ?? '—', ENT_QUOTES); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestResearch): ?>
                                    <tr><td colspan="2"><em>Belum ada data</em></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/pbl_lab_dt/admin/manage_research.php" class="btn btn-sm btn-primary">Kelola Penelitian</a>
                        </div>
                    </div>
                </div>

                <?php if ($isAdmin): ?>
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">Pengguna Terakhir Ditambahkan</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 card-table">
                                <thead><tr><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
                                <tbody>
                                <?php foreach ($latestUsers as $u): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($u['name'] ?? '—', ENT_QUOTES); ?></td>
                                        <td><?php echo htmlspecialchars($u['email'] ?? '—', ENT_QUOTES); ?></td>
                                        <td class="text-nowrap"><span class="badge bg-info"><?php echo htmlspecialchars($u['role'] ?? '—', ENT_QUOTES); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestUsers): ?>
                                    <tr><td colspan="3"><em>Belum ada data</em></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/pbl_lab_dt/admin/manage_users.php" class="btn btn-sm btn-primary">Kelola Pengguna</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Aktivitas Terbaru</div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0 card-table">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Pengguna</th>
                                        <th>Modul</th>
                                        <th>Aksi</th>
                                        <th>Deskripsi</th>
                                        <th>IP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentActivities as $a): ?>
                                        <tr>
                                            <td class="text-nowrap"><?php echo htmlspecialchars($a['created_at'] ?? '—', ENT_QUOTES); ?></td>
                                            <td><?php echo htmlspecialchars($a['user_name'] ?? $a['user_email'] ?? '—', ENT_QUOTES); ?></td>
                                            <td><?php echo htmlspecialchars($a['module'] ?? '—', ENT_QUOTES); ?></td>
                                            <td><?php echo htmlspecialchars($a['action'] ?? '—', ENT_QUOTES); ?></td>
                                            <td><?php echo htmlspecialchars($a['description'] ?? '—', ENT_QUOTES); ?></td>
                                            <td class="text-nowrap"><?php echo htmlspecialchars($a['ip_address'] ?? '—', ENT_QUOTES); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (!$recentActivities): ?>
                                        <tr><td colspan="6"><em>Tidak ada aktivitas</em></td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>