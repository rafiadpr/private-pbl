<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/LabProfile.php';

session_protect();

$settingsModel = new Settings();
$profileModel = new LabProfile();

$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];

// Ambil overview dari materialized view jika tersedia, fallback ke entri terbaru
$overviewRes = $profileModel->getOverviewMaterialized();
$overview = $overviewRes['data'][0] ?? null;
if (!$overview) {
    $all = $profileModel->getAll();
    $overview = $all['data'][0] ?? null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Profil Lab', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0">Profil Laboratorium</h1>
            <a href="home.php" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
        </div>

        <?php if (!$overview): ?>
            <div class="alert alert-info">Profil laboratorium belum tersedia.</div>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <h2 class="h4 mb-2"><?php echo htmlspecialchars($overview['name'] ?? $overview['title'] ?? 'Laboratorium', ENT_QUOTES); ?></h2>
                    <?php if (!empty($overview['overview'])): ?>
                        <div class="mb-3"><?php echo $overview['overview']; ?></div>
                    <?php elseif (!empty($overview['description'])): ?>
                        <div class="mb-3"><?php echo $overview['description']; ?></div>
                    <?php else: ?>
                        <p class="text-muted">Belum ada deskripsi yang tersedia.</p>
                    <?php endif; ?>

                    <div class="row g-3">
                        <?php if (!empty($overview['vision'])): ?>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h3 class="h6">Visi</h3>
                                    <div><?php echo $overview['vision']; ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($overview['mission'])): ?>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h3 class="h6">Misi</h3>
                                    <div><?php echo $overview['mission']; ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>