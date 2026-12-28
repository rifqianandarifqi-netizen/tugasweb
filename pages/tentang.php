<?php

$nama = "Moh rifqi amin";
$jurusan = "Teknik Informatika";
$semester = "Semester 3";

// Membuat inisial nama
$inisial = "MR";

?>

<div class="container-fluid px-0 py-3">

    <!-- HEADER HALAMAN -->
    <div class="info-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">

        <div>
            <span class="info-label">
                PROFIL MAHASISWA
            </span>

            <h2>Tentang Saya</h2>

            <p class="mb-0">
                Mengenal lebih dekat tentang diri saya.
            </p>
        </div>

        <a
            href="index.php?page=home"
            class="btn btn-kembali">

            ← Kembali ke Home

        </a>

    </div>


    <!-- KONTEN 2 KOLOM -->
    <div class="row g-4 align-items-stretch">

        <!-- KARTU PROFIL BIRU -->
        <div class="col-12 col-lg-5">

            <div class="card profil-card profil-card-foto h-100">

                <div class="card-body p-4 d-flex flex-column justify-content-between">

                    <div>

                        <div class="profil-avatar avatar-monogram mb-4">

                            <span class="fw-bold">
                                <?= htmlspecialchars(
                                    $inisial,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </span>

                        </div>

                        <h3 class="profil-nama mb-2">

                            <?= htmlspecialchars(
                                $nama,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </h3>

                        <span class="profil-badge">

                            <?= htmlspecialchars(
                                $jurusan,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?> · <?= htmlspecialchars(
                                $semester,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </span>

                    </div>

                    <div class="profil-footer-foto">

                        Pengembang Aplikasi Manajemen Mahasiswa

                    </div>

                </div>

            </div>

        </div>


        <!-- KARTU DESKRIPSI PUTIH -->
        <div class="col-12 col-lg-7">

            <div class="card profil-card profil-card-putih h-100">

                <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-between">

                    <div>

                        <span class="info-label d-block mb-3">
                            LATAR BELAKANG AKADEMIK
                        </span>

                        <p class="profil-lead mb-3">

                            Perkenalkan, saya seorang mahasiswa
                            <?= htmlspecialchars(
                                $jurusan,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>.
                            Saat ini saya sedang menempuh pendidikan di
                            <?= htmlspecialchars(
                                $semester,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>.

                        </p>

                        <p class="profil-desc mb-4">

                            Saya sedang mencoba membuat website
                            menggunakan bahasa pemrograman PHP
                            dan styling menggunakan Bootstrap
                            untuk membangun tampilan web yang rapi
                            dan responsif.

                        </p>

                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">

                        <a
                            href="index.php?page=home"
                            class="btn btn-kembali btn-foto-gelap">

                            Kembali ke Home

                        </a>

                        <a
                            href="index.php?page=kontak"
                            class="link-kontak-foto">

                            Informasi Kontak

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>