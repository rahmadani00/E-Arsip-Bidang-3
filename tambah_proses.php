<?php
// ================= tambah_proses.php =================
?>
<?php
include 'koneksi.php';


$nama = $_POST['nama_dokumen'];
$waktu = $_POST['waktu'];
$lokasi = $_POST['lokasi'];
$satwa = $_POST['satwa'];
$N = $_POST['N'];
$E = $_POST['E'];
$file = $_FILES['lampiran']['name'];
$tmp = $_FILES['lampiran']['tmp_name'];


// Validasi ukuran file (max 2MB)
if ($file_size > 2 * 1024 * 1024) {
echo "File terlalu besar. Maksimal 2MB.";
exit;
}


move_uploaded_file($tmp, "uploads/" . $file);


mysqli_query($koneksi, "INSERT INTO dokumen (nama_dokumen, waktu, lokasi, satwa, N, E, file) VALUES ('$nama', '$waktu', '$lokasi', '$satwa','$N', '$E', '$file')");


header("Location: arsip.php");
?>