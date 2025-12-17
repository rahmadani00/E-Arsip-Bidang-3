<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama_dokumen'];
$waktu  = $_POST['waktu'];
$lokasi = $_POST['lokasi'];
$satwa  = $_POST['satwa'];
$N = $_POST['N'];
$E = $_POST['E'];

// ambil data lama
$lama = mysqli_query($koneksi, "SELECT file FROM dokumen WHERE id=$id");
$old  = mysqli_fetch_assoc($lama)['file'];

// cek apakah ada file baru
if ($_FILES['lampiran']['name'] != "") {

    $file_baru = $_FILES['lampiran']['name'];
    $tmp = $_FILES['lampiran']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $file_baru);

    // hapus file lama
    if (file_exists("uploads/$old")) {
        unlink("uploads/$old");
    }

} else {
    $file_baru = $old; // tidak ganti file
}

// UPDATE DATA
mysqli_query($koneksi, "
    UPDATE dokumen 
    SET 
        nama_dokumen='$nama',
        waktu='$waktu',
        lokasi='$lokasi',
        satwa='$satwa',
        file='$file_baru',
		N='$N',
		E='$E'
    WHERE id=$id
");

header("Location: arsip.php");
?>
