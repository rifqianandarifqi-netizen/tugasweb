
<?php
include 'koneksi.php';

// Mengambil halaman yang diminta
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Daftar halaman yang diizinkan
$halaman_allowed = [
    'home',
    'tentang',
    'kontak',
    '404',
    'tambah',
    'edit',
    'show'
];

// Judul halaman
$titles = [
    'home'    => 'Dashboard',
    'tentang' => 'Tentang',
    'kontak'  => 'Kontak',
    '404'     => '404',
    'tambah'  => 'Tambah Mahasiswa',
    'edit'    => 'Edit Mahasiswa',
    'show'    => 'Detail Mahasiswa'
];

// Memeriksa halaman
$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");

// Menentukan file konten
if (!$is_valid_page) {
    http_response_code(404);
}

$content_file = $is_valid_page
    ? "pages/$page.php"
    : "pages/404.php";

// Menentukan judul halaman
$page_title = $is_valid_page
    ? $titles[$page]
    : 'Halaman Tidak Ditemukan';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>
        - Student Management
    </title>

    <!-- Bootstrap Lokal -->
    <link rel="stylesheet" href="pages/bootstrap/css/bootstrap.min.css">

    <!-- CSS UI 2 -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside
        class="app-sidebar offcanvas-lg offcanvas-start"
        tabindex="-1"
        id="sidebarMenu"
        aria-labelledby="sidebarMenuLabel">

        <!-- BRAND -->
        <a href="index.php?page=home" class="sidebar-brand">

            <span class="brand-mark">S</span>

            <span class="brand-text">
                <span class="brand-title" id="sidebarMenuLabel">
                    Student
                </span>

                <span class="brand-subtitle">
                    MANAGEMENT SYSTEM
                </span>
            </span>

        </a>

        <div class="sidebar-divider"></div>

        <!-- NAVIGASI -->
        <nav class="sidebar-nav" aria-label="Navigasi Utama">

            <div class="sidebar-section-label">
                MAIN MENU
            </div>

            <a href="index.php?page=home"
                class="sidebar-link <?= $page === 'home' ? 'active' : ''; ?>">

                <span class="sidebar-icon">▦</span>
                <span>Dashboard</span>

            </a>

            <a href="index.php?page=tambah"
                class="sidebar-link <?= $page === 'tambah' ? 'active' : ''; ?>">

                <span class="sidebar-icon">＋</span>
                <span>Tambah Mahasiswa</span>

            </a>

            <div class="sidebar-section-label">
                GENERAL
            </div>

            <a href="index.php?page=tentang"
                class="sidebar-link <?= $page === 'tentang' ? 'active' : ''; ?>">

                <span class="sidebar-icon">ⓘ</span>
                <span>Tentang</span>

            </a>

            <a href="index.php?page=kontak"
                class="sidebar-link <?= $page === 'kontak' ? 'active' : ''; ?>">

                <span class="sidebar-icon">✉</span>
                <span>Kontak</span>

            </a>

        </nav>

        <!-- SIDEBAR BOTTOM -->
        <div class="sidebar-bottom">

            <div class="sidebar-profile">

                <div class="profile-avatar">
                    MR
                </div>

                <div class="profile-info">
                    <div class="profile-name">
                        Moh Rifqi
                    </div>

                    <div class="profile-role">
                        Administrator
                    </div>
                </div>

                <span class="profile-more">•••</span>

            </div>

            <div class="sidebar-version">
                UAS PEMROGRAMAN WEB
            </div>

        </div>

    </aside>


    <!-- AREA UTAMA -->
    <div class="app-main">

        <!-- TOPBAR -->
        <header class="app-topbar">

            <div class="topbar-left">

                <button
                    class="topbar-toggle d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu"
                    aria-label="Buka menu navigasi">

                    ☰

                </button>

                <div class="topbar-heading">

                    <div class="topbar-overline">
                        STUDENT MANAGEMENT
                    </div>

                    <div class="topbar-title">
                        <?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>
                    </div>

                </div>

            </div>

            <div class="topbar-meta">

                <div class="topbar-semester">
                    <span class="status-dot"></span>
                    Semester 3
                </div>

                <a href="index.php?page=tambah" class="btn-primary-premium">
                    <span>＋</span>
                    <span>Tambah Mahasiswa</span>
                </a>

            </div>

        </header>


        <!-- KONTEN -->
        <main class="app-content">

            <?php include($content_file); ?>

        </main>


        <!-- FOOTER -->
        <footer class="app-footer">

            <span>
                &copy; <?= date('Y'); ?> Student Management System.
            </span>

            <span>
                Designed for Academic Management
            </span>

        </footer>

    </div>

</div>


<!-- Bootstrap JS Lokal -->
<script src="pages/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
