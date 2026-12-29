
<?php

/** @var mysqli $koneksi */

// Memanggil koneksi database
require_once __DIR__ . '/../koneksi.php';


// MENGAMBIL DAN MEMERIKSA ID
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);


// MEMERIKSA ID MAHASISWA
if ($id === false || $id === null || $id <= 0) {

    echo "<script>
        alert('ID mahasiswa tidak valid.');
        window.location.href='../index.php?page=home';
    </script>";

    exit;
}


// PROSES HAPUS DATA
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM mahasiswa WHERE id = ?"
);

if (!$stmt) {

    echo "<script>
        alert('Gagal menyiapkan proses penghapusan data.');
        window.location.href='../index.php?page=home';
    </script>";

    exit;
}


mysqli_stmt_bind_param($stmt, "i", $id);

$query = mysqli_stmt_execute($stmt);

$affected_rows = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);


// HASIL PENGHAPUSAN
if ($query && $affected_rows > 0) {

    echo "<script>
        alert('Data mahasiswa berhasil dihapus.');
        window.location.href='../index.php?page=home';
    </script>";

} elseif ($query) {

    echo "<script>
        alert('Data mahasiswa tidak ditemukan.');
        window.location.href='../index.php?page=home';
    </script>";

} else {

    echo "<script>
        alert('Gagal menghapus data mahasiswa.');
        window.location.href='../index.php?page=home';
    </script>";

}

exit;

?>