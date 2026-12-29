<?php

/** @var mysqli $koneksi */

// Memastikan koneksi tersedia
if (!isset($koneksi)) {
    require_once __DIR__ . '/../koneksi.php';
}


// MENGAMBIL ID MAHASISWA
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$error = '';
$data = null;


// MENGAMBIL DATA MAHASISWA
if ($id > 0) {

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM mahasiswa WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}


// PROSES UPDATE DATA
if (isset($_POST['simpan']) && $data) {

    $id = (int) $_POST['id'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $prodi_id = (int) $_POST['prodi_id'];
    $alamat = trim($_POST['alamat']);

    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE mahasiswa
         SET nama_lengkap = ?, prodi_id = ?, alamat = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sisi",
        $nama_lengkap,
        $prodi_id,
        $alamat,
        $id
    );

    $query = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    if ($query) {

        echo "<script>
            alert('Data mahasiswa berhasil diubah.');
            window.location.href='index.php?page=home';
        </script>";

        exit;

    } else {

        $error = "Gagal mengubah data mahasiswa.";
    }
}


// MENGAMBIL DATA PROGRAM STUDI
$prodi = mysqli_query($koneksi, "SELECT * FROM prodi");

if (!$prodi) {
    die("Query program studi gagal: " . mysqli_error($koneksi));
}

?>

<div class="container-fluid px-0 py-3">

    <!-- HEADER HALAMAN -->
    <div class="info-header mb-4">

        <span class="info-label">
            DATA MAHASISWA
        </span>

        <h2>Edit Mahasiswa</h2>

        <p>
            Perbarui informasi mahasiswa dengan mudah
            melalui formulir yang tersedia.
        </p>

    </div>


    <?php if (!$data): ?>

        <!-- DATA TIDAK DITEMUKAN -->
        <div class="card form-card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <div class="error-code mb-3">
                    !
                </div>

                <h5 class="fw-bold">
                    Data Mahasiswa Tidak Ditemukan
                </h5>

                <p class="text-secondary">
                    ID mahasiswa tidak tersedia atau tidak valid.
                </p>

                <a href="index.php?page=home"
                    class="btn btn-kembali mt-2">

                    ← Kembali ke Dashboard

                </a>

            </div>

        </div>

    <?php else: ?>


        <!-- FORM EDIT MAHASISWA -->
        <div class="card form-card border-0 shadow-sm">

            <div class="card-body p-4 p-md-5">

                <!-- JUDUL FORM -->
                <div class="mb-4">

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="judul-icon"></div>

                        <h4 class="fw-bold mb-0">
                            Formulir Edit Mahasiswa
                        </h4>

                    </div>

                    <p class="text-secondary mb-0">
                        Periksa kembali informasi mahasiswa
                        sebelum menyimpan perubahan.
                    </p>

                </div>


                <hr class="mb-4">


                <!-- PESAN ERROR -->
                <?php if ($error): ?>

                    <div class="alert alert-danger" role="alert">

                        <?= htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>

                    </div>

                <?php endif; ?>


                <!-- FORM INPUT -->
                <form action="" method="POST">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $data['id']; ?>">


                    <!-- NAMA LENGKAP -->
                    <div class="mb-4">

                        <label for="nama_lengkap"
                            class="form-label fw-semibold">

                            Nama Lengkap

                        </label>

                        <input
                            type="text"
                            name="nama_lengkap"
                            id="nama_lengkap"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            value="<?= htmlspecialchars(
                                $data['nama_lengkap'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>"
                            required>

                        <div class="form-text">
                            Ubah nama lengkap mahasiswa jika diperlukan.
                        </div>

                    </div>


                    <!-- PROGRAM STUDI -->
                    <div class="mb-4">

                        <label for="prodi_id"
                            class="form-label fw-semibold">

                            Program Studi

                        </label>

                        <select
                            name="prodi_id"
                            id="prodi_id"
                            class="form-select"
                            required>

                            <option value="">
                                Pilih Program Studi
                            </option>

                            <?php while ($row = mysqli_fetch_assoc($prodi)): ?>

                                <option
                                    value="<?= (int) $row['id']; ?>"
                                    <?= ((int) $row['id'] === (int) $data['prodi_id']) ? 'selected' : ''; ?>>

                                    <?= htmlspecialchars(
                                        $row['prodi'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                        <div class="form-text">
                            Pilih program studi yang sesuai.
                        </div>

                    </div>


                    <!-- ALAMAT -->
                    <div class="mb-4">

                        <label for="alamat"
                            class="form-label fw-semibold">

                            Alamat

                        </label>

                        <textarea
                            name="alamat"
                            id="alamat"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan alamat mahasiswa"
                            required><?= htmlspecialchars(
                                $data['alamat'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?></textarea>

                        <div class="form-text">
                            Perbarui alamat tempat tinggal mahasiswa.
                        </div>

                    </div>


                    <hr class="my-4">


                    <!-- TOMBOL AKSI -->
                    <div class="d-flex flex-column flex-sm-row gap-3">

                        <button
                            type="submit"
                            name="simpan"
                            class="btn btn-simpan">

                            ✓ Simpan Perubahan

                        </button>

                        <a
                            href="index.php?page=home"
                            class="btn btn-kembali">

                            ← Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    <?php endif; ?>

</div>