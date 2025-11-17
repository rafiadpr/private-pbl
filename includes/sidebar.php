<?php

declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';

$user = current_user();
$isAdmin = user_is_admin();
$isEditor = user_is_editor();

// Menu definitions
$adminMenus = [
    ['href' => '/pbl_lab_dt/admin/index.php', 'label' => 'Dashboard'],
    ['href' => '/pbl_lab_dt/admin/manage_news.php', 'label' => 'Berita'],
    ['href' => '/pbl_lab_dt/admin/manage_events.php', 'label' => 'Agenda'],
    ['href' => '/pbl_lab_dt/admin/manage_gallery.php', 'label' => 'Galeri'],
    ['href' => '/pbl_lab_dt/admin/manage_publications.php', 'label' => 'Publikasi'],
    ['href' => '/pbl_lab_dt/admin/manage_research.php', 'label' => 'Penelitian'],
    ['href' => '/pbl_lab_dt/admin/manage_facilities.php', 'label' => 'Fasilitas'],
    ['href' => '/pbl_lab_dt/admin/manage_profile.php', 'label' => 'Profil Lab'],
    ['href' => '/pbl_lab_dt/admin/manage_settings.php', 'label' => 'Pengaturan'],
    ['href' => '/pbl_lab_dt/admin/manage_users.php', 'label' => 'Pengguna'],
    ['href' => '/pbl_lab_dt/admin/manage_staff.php', 'label' => 'Staf'],
    ['href' => '/pbl_lab_dt/admin/manage_students.php', 'label' => 'Mahasiswa'],
];

$editorMenus = [
    ['href' => '/admin/index.php', 'label' => 'Dashboard'],
    ['href' => '/admin/manage_news.php', 'label' => 'Berita'],
    ['href' => '/admin/manage_events.php', 'label' => 'Agenda'],
    ['href' => '/admin/manage_gallery.php', 'label' => 'Galeri'],
    ['href' => '/admin/manage_publications.php', 'label' => 'Publikasi'],
    ['href' => '/admin/manage_research.php', 'label' => 'Penelitian'],
];

$menus = $isAdmin ? $adminMenus : ($isEditor ? $editorMenus : []);
?>

<aside class="bg-light border-end"
    style="width: 250px; min-height: 100vh; position: fixed; top: 0; left: 0;">

    <div class="p-3 border-bottom">
        <img src="/pbl_lab_dt/assets/images/logo/logo%20dt.png" 
             alt="Logo" 
             style="max-width: 220px; height: auto;" />
        <h5 class="mb-0">Admin Panel</h5>
        <small class="text-muted">
            Halo, <?php echo htmlspecialchars($user['name'] ?? 'User', ENT_QUOTES); ?>
        </small>
    </div>

    <nav class="nav flex-column p-2">
        <?php foreach ($menus as $m): ?>
            <a href="<?php echo htmlspecialchars($m['href'], ENT_QUOTES) ?>"
                class="nav-link py-2 px-3 text-dark rounded hover-bg">
                <?php echo htmlspecialchars($m['label'], ENT_QUOTES) ?>
            </a>
        <?php endforeach; ?>

        <?php if (!$menus): ?>
            <div class="text-muted p-3">
                <em>Tidak ada menu untuk role Anda</em>
            </div>
        <?php endif; ?>

        <?php if ($user): ?>
            <a href="/pbl_lab_dt/public/login.php?logout=1"
            class="nav-link py-2 px-3 text-danger rounded hover-bg">
                Logout
            </a>
        <?php else: ?>
            <a href="/pbl_lab_dt/public/login.php"
            class="nav-link py-2 px-3 text-primary rounded hover-bg">
                Login
            </a>
        <?php endif; ?>
    </nav>
</aside>

<style>
    /* Hover effect */
    .hover-bg:hover {
        background-color: #e9ecef;
    }
</style>