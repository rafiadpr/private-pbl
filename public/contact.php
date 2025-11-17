<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../controllers/contact_controller.php';

session_protect();

$settingsModel = new Settings();
$settings = ($settingsModel->getAll()['data'] ?? []);
$site = $settings[0] ?? [];
$csrf = csrf_token();

$statusMsg = null;
$statusType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new ContactController();
    $res = $controller->sendMessage($_POST);
    if (!empty($res['success'])) {
        $statusType = 'success';
        $statusMsg = $res['message'] ?? 'Pesan berhasil dikirim.';
    } else {
        $statusType = 'danger';
        $statusMsg = $res['message'] ?? 'Gagal mengirim pesan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($site['site_title'] ?? 'Kontak', ENT_QUOTES); ?></title>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-4" style="max-width: 800px;">
        <h1 class="h3 mb-3">Kontak</h1>
        <p class="text-muted">Silakan kirimkan pertanyaan, saran, atau masukan Anda melalui formulir di bawah ini.</p>

        <?php if ($statusMsg): ?>
            <div class="alert alert-<?php echo htmlspecialchars($statusType, ENT_QUOTES); ?>" role="alert">
                <?php echo htmlspecialchars($statusMsg, ENT_QUOTES); ?>
            </div>
        <?php endif; ?>

        <form method="post" class="card">
            <div class="card-body">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>" />

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" id="name" name="name" class="form-control" required maxlength="100" placeholder="Nama lengkap Anda" />
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required maxlength="150" placeholder="nama@domain.com" />
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Pesan</label>
                    <textarea id="message" name="message" class="form-control" rows="6" required maxlength="2000" placeholder="Tulis pesan Anda..."></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    <a href="home.php" class="btn btn-outline-secondary">Kembali ke Beranda</a>
                </div>
            </div>
        </form>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>