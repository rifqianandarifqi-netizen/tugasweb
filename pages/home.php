
<?php

/** @var mysqli $koneksi */

// Memastikan koneksi tersedia
if (!isset($koneksi)) {
    require_once __DIR__ . '/../koneksi.php';
}


// MENGAMBIL DATA MAHASISWA
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM mahasiswa ORDER BY id DESC"
);

if (!$query) {
    die("Query mahasiswa gagal: " . mysqli_error($koneksi));
}


// MENGHITUNG TOTAL MAHASISWA
$total_mahasiswa = mysqli_num_rows($query);

?>

<div class="container-fluid px-0 py-3">

    <!-- HERO SECTION -->
    <div class="home-hero mb-4">

        <div class="hero-content">

            <span class="hero-label">
                STUDENT MANAGEMENT SYSTEM
            </span>

            <h1>
                Dashboard Mahasiswa
            </h1>

            <p class="hero-subtitle">
                Selamat datang di sistem informasi data mahasiswa.
                Kelola data mahasiswa dengan mudah dan terstruktur.
            </p>

            <a href="index.php?page=tambah"
               class="btn btn-primary-premium mt-3">
                + Tambah Mahasiswa
            </a>

        </div>

        <div class="hero-tambahan"></div>

    </div>


    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-12 col-md-6">

            <div class="stat-card">

                <div>
                    <span class="stat-label">
                        Total Mahasiswa
                    </span>

                    <h2 class="stat-value">
                        <?= $total_mahasiswa; ?>
                    </h2>

                    <small class="text-secondary">
                        Data mahasiswa terdaftar
                    </small>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>

            </div>

        </div>


        <div class="col-12 col-md-6">

            <div class="stat-card">

                <div>
                    <span class="stat-label">
                        Status Sistem
                    </span>

                    <h2 class="stat-value">
                        Aktif
                    </h2>

                    <small class="text-secondary">
                        Sistem berjalan dengan baik
                    </small>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

            </div>

        </div>

    </div>


    <!-- DAFTAR MAHASISWA -->
    <div class="daftar-mahasiswa">

        <div class="table-card">

            <!-- HEADER TABEL -->
            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center
                        gap-3 mb-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="judul-icon"></div>

                    <div class="judul-daftar">
                        <h2>Daftar Mahasiswa</h2>

                        <p class="text-secondary mb-0">
                            Informasi data mahasiswa yang terdaftar
                        </p>
                    </div>

                </div>

                <a href="index.php?page=tambah"
                   class="btn btn-primary-premium">
                    + Tambah Data
                </a>

            </div>


            <!-- TABEL DATA -->
            <div class="table-responsive">

                <table class="table table-clean tabel-mahasiswa align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Program Studi ID</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($total_mahasiswa > 0): ?>

                            <?php
                            $no = 1;

                            while ($data = mysqli_fetch_assoc($query)):
                                $id = (int) $data['id'];
                            ?>

                                <tr>

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            <?= htmlspecialchars(
                                                $data['nama_lengkap'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?= (int) $data['prodi_id']; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['alamat'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>
                                    </td>

                                    <td>

                                        <div class="d-flex gap-2 aksi-tombol">

                                            <a href="index.php?page=show&id=<?= $id; ?>"
                                               class="btn btn-show">
                                                Lihat
                                            </a>

                                            <a href="index.php?page=edit&id=<?= $id; ?>"
                                               class="btn btn-edit">
                                                Edit
                                            </a>

                                            <a href="pages/hapus.php?id=<?= $id; ?>"
                                               class="btn btn-hapus"
                                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                Hapus
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <h5 class="fw-bold">
                                        Belum Ada Data Mahasiswa
                                    </h5>

                                    <p class="text-secondary mb-3">
                                        Silakan tambahkan data mahasiswa terlebih dahulu.
                                    </p>

                                    <a href="index.php?page=tambah"
                                       class="btn btn-primary-premium">
                                        + Tambah Mahasiswa
                                    </a>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
