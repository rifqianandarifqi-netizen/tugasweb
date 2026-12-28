
<?php

/** @var mysqli $koneksi */

// Memastikan koneksi tersedia
if (!isset($koneksi)) {
    require_once __DIR__ . '/../koneksi.php';
}


// PROSES SIMPAN DATA
if (isset($_POST['simpan'])) {

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $prodi_id = (int) $_POST['prodi_id'];
    $alamat = trim($_POST['alamat']);

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO mahasiswa (nama_lengkap, prodi_id, alamat)
        VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sis",
        $nama_lengkap,
        $prodi_id,
        $alamat
    );

    $query = mysqli_stmt_execute($stmt);

    if ($query) {

        echo "<script>
            alert('Data mahasiswa berhasil ditambahkan.');
            window.location.href='index.php?page=home';
        </script>";

    } else {

        echo "<script>
            alert('Gagal menambahkan data mahasiswa.');
            window.location.href='index.php?page=home';
        </script>";

    }

    mysqli_stmt_close($stmt);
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

        <h2>Tambah Mahasiswa</h2>

        <p>
            Tambahkan data mahasiswa baru melalui formulir
            yang tersedia di bawah ini.
        </p>

    </div>


    <!-- FORM TAMBAH MAHASISWA -->
    <div class="card form-card border-0 shadow-sm">

        <div class="card-body p-4 p-md-5">

            <!-- JUDUL FORM -->
            <div class="mb-4">

                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="judul-icon"></div>

                    <h4 class="fw-bold mb-0">
                        Formulir Mahasiswa
                    </h4>

                </div>

                <p class="text-secondary mb-0">
                    Lengkapi informasi berikut dengan benar
                    sebelum menyimpan data.
                </p>

            </div>


            <hr class="mb-4">


            <!-- FORM INPUT -->
            <form action="" method="POST">

                <!-- NAMA LENGKAP -->
                <div class="mb-4">

                    <label for="nama_lengkap" class="form-label fw-semibold">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama_lengkap"
                        id="nama_lengkap"
                        class="form-control"
                        placeholder="Masukkan nama lengkap mahasiswa"
                        required>

                    <div class="form-text">
                        Masukkan nama lengkap sesuai identitas.
                    </div>

                </div>


                <!-- PROGRAM STUDI -->
                <div class="mb-4">

                    <label for="prodi_id" class="form-label fw-semibold">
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

                        <?php while ($data = mysqli_fetch_assoc($prodi)): ?>

                            <option value="<?= (int) $data['id']; ?>">
                                <?= htmlspecialchars(
                                    $data['prodi'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                    <div class="form-text">
                        Pilih program studi mahasiswa.
                    </div>

                </div>


                <!-- ALAMAT -->
                <div class="mb-4">

                    <label for="alamat" class="form-label fw-semibold">
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        id="alamat"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan alamat lengkap mahasiswa"
                        required></textarea>

                    <div class="form-text">
                        Masukkan alamat tempat tinggal mahasiswa.
                    </div>

                </div>


                <hr class="my-4">


                <!-- TOMBOL AKSI -->
                <div class="d-flex flex-column flex-sm-row gap-3">

                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-simpan">

                        ✓ Simpan Data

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

</div>
