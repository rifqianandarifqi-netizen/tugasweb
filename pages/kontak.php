<?php

$judul = "Kontak Saya";
$email = "rifqianandarifqi@gmail.com";
$telepon = "087763501595";
$alamat = "Indonesia";

?>

<div class="container-fluid px-0 py-3">

    <!-- HEADER HALAMAN -->
    <div class="info-header mb-4">

        <span class="info-label">
            INFORMASI
        </span>

        <h2>
            <?= htmlspecialchars(
                $judul,
                ENT_QUOTES,
                'UTF-8'
            ); ?>
        </h2>

        <p>
            Temukan informasi kontak yang dapat digunakan
            untuk menghubungi saya.
        </p>

    </div>


    <!-- KARTU KONTAK -->
    <div class="card shadow-sm border-0 mx-auto profil-card">

        <div class="card-body p-4 p-md-5">

            <!-- JUDUL KONTAK -->
            <div class="mb-4">

                <span class="info-label">
                    CONTACT INFORMATION
                </span>

                <h4 class="fw-bold profil-nama mb-2">
                    Informasi Kontak
                </h4>

                <p class="text-secondary mb-0">
                    Informasi dasar mengenai kontak dan alamat saya.
                </p>

            </div>


            <hr class="my-4">


            <!-- NOMOR TELEPON -->
            <div class="kontak-item d-flex align-items-center gap-3">

                <div class="rounded-3 p-3 flex-shrink-0"
                    style="background-color: #f1f3f7; color: #101a32;">

                    <span class="fs-4">☎</span>

                </div>

                <div>

                    <span>Nomor Telepon</span>

                    <strong>
                        <?= htmlspecialchars(
                            $telepon,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </strong>

                </div>

            </div>


            <!-- EMAIL -->
            <div class="kontak-item d-flex align-items-center gap-3">

                <div class="rounded-3 p-3 flex-shrink-0"
                    style="background-color: #f8f3e9; color: #a78343;">

                    <span class="fs-4">✉</span>

                </div>

                <div>

                    <span>Email</span>

                    <strong>
                        <?= htmlspecialchars(
                            $email,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </strong>

                </div>

            </div>


            <!-- ALAMAT -->
            <div class="kontak-item d-flex align-items-center gap-3">

                <div class="rounded-3 p-3 flex-shrink-0"
                    style="background-color: #f1f3f7; color: #101a32;">

                    <span class="fs-4">⌖</span>

                </div>

                <div>

                    <span>Alamat</span>

                    <strong>
                        <?= htmlspecialchars(
                            $alamat,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </strong>

                </div>

            </div>


            <hr class="my-4">


            <!-- TOMBOL KEMBALI -->
            <div class="text-center">

                <a
                    href="index.php?page=home"
                    class="btn btn-kembali">

                    ← Kembali ke Dashboard

                </a>

            </div>

        </div>

    </div>

</div>