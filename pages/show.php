<?php

/** @var mysqli $koneksi */

// Memastikan koneksi tersedia
if (!isset($koneksi)) {
    require_once __DIR__ . '/../koneksi.php';
}


// MEMERIKSA ID MAHASISWA
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

$mahasiswa = null;
$error = '';


// MENGAMBIL DETAIL MAHASISWA
if ($id === false || $id === null || $id <= 0) {

    $error = "ID mahasiswa tidak valid.";

} else {

    $query = "SELECT
                mahasiswa.id,
                mahasiswa.nama_lengkap,
                mahasiswa.alamat,
                prodi.prodi
              FROM mahasiswa
              LEFT JOIN prodi
                ON mahasiswa.prodi_id = prodi.id
              WHERE mahasiswa.id = ?";

    $stmt = mysqli_prepare($koneksi, $query);

    if (!$stmt) {

        $error = "Query gagal disiapkan.";

    } else {

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            $result = mysqli_stmt_get_result($stmt);

            if ($result) {
                $mahasiswa = mysqli_fetch_assoc($result);
            } else {
                $error = "Gagal mengambil data mahasiswa.";
            }

        } else {

            $error = "Query gagal dijalankan.";
        }

        mysqli_stmt_close($stmt);
    }
}

?>


<div class="container-fluid px-0 py-3">

    <!-- HEADER HALAMAN -->
    <div class="info-header mb-4">

        <span class="info-label">
            DATA MAHASISWA
        </span>

        <h2>Detail Mahasiswa</h2>

        <p>
            Lihat informasi lengkap mahasiswa yang terdaftar
            dalam sistem.
        </p>

    </div>


    <?php if ($error || !$mahasiswa): ?>

        <!-- DATA TIDAK DITEMUKAN -->
        <div class="card form-card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <div class="error-code mb-3">
                    !
                </div>

                <h5 class="fw-bold">
                    Data Tidak Ditemukan
                </h5>

                <p class="text-secondary">
                    <?= htmlspecialchars(
                        $error ?: "Data mahasiswa tidak ditemukan.",
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </p>

                <a
                    href="index.php?page=home"
                    class="btn btn-kembali mt-2">

                    ← Kembali ke Dashboard

                </a>

            </div>

        </div>

    <?php else: ?>


        <!-- KARTU DETAIL MAHASISWA -->
        <div class="card form-card border-0 shadow-sm">

            <div class="card-body p-4 p-md-5">

                <!-- PROFIL MAHASISWA -->
                <div class="d-flex flex-column flex-sm-row
                            align-items-center align-items-sm-center
                            gap-3 mb-4">

                    <div class="profil-avatar mb-0">

                        <span class="fw-bold">

                            <?= htmlspecialchars(
                                strtoupper(
                                    substr(
                                        trim($mahasiswa['nama_lengkap'] ?? ''),
                                        0,
                                        1
                                    )
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </span>

                    </div>

                    <div class="text-center text-sm-start">

                        <span class="info-label">
                            PROFIL MAHASISWA
                        </span>

                        <h4 class="fw-bold mb-1">

                            <?= htmlspecialchars(
                                $mahasiswa['nama_lengkap'] ?? '-',
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </h4>

                        <p class="text-secondary mb-0">
                            Informasi lengkap mahasiswa
                        </p>

                    </div>

                </div>


                <hr class="my-4">


                <!-- INFORMASI MAHASISWA -->
                <div class="mb-4">

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="judul-icon"></div>

                        <h5 class="fw-bold mb-0">
                            Informasi Data
                        </h5>

                    </div>


                    <div class="detail-list">

                        <!-- ID MAHASISWA -->
                        <div class="detail-list-item">

                            <div class="detail-key">
                                ID Mahasiswa
                            </div>

                            <div class="detail-val">
                                #<?= (int) $mahasiswa['id']; ?>
                            </div>

                        </div>


                        <!-- NAMA LENGKAP -->
                        <div class="detail-list-item">

                            <div class="detail-key">
                                Nama Lengkap
                            </div>

                            <div class="detail-val">

                                <?= htmlspecialchars(
                                    $mahasiswa['nama_lengkap'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </div>

                        </div>


                        <!-- PROGRAM STUDI -->
                        <div class="detail-list-item">

                            <div class="detail-key">
                                Program Studi
                            </div>

                            <div class="detail-val">

                                <?= htmlspecialchars(
                                    $mahasiswa['prodi'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </div>

                        </div>


                        <!-- ALAMAT -->
                        <div class="detail-list-item">

                            <div class="detail-key">
                                Alamat
                            </div>

                            <div class="detail-val">

                                <?= nl2br(htmlspecialchars(
                                    $mahasiswa['alamat'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                )); ?>

                            </div>

                        </div>

                    </div>

                </div>


                <hr class="my-4">


                <!-- TOMBOL AKSI -->
                <div class="d-flex flex-column flex-sm-row gap-3">

                    <a
                        href="index.php?page=edit&id=<?= (int) $mahasiswa['id']; ?>"
                        class="btn btn-simpan">

                        ✎ Edit Data

                    </a>

                    <a
                        href="index.php?page=home"
                        class="btn btn-kembali">

                        ← Kembali ke Dashboard

                    </a>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>