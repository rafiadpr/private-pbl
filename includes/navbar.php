<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';

$user = current_user();
$isAdmin = user_is_admin();
$isEditor = user_is_editor();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <!-- Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Left Menu -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/news.php">News</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/publications.php">Publications</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/research.php">Research</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="/pbl_lab_dt/public/facilities.php">Facilities</a></li>
            </ul>
        </div>
    </div>
</nav>
