<?php
// ================= koneksi.php =================
?>
<?php
$koneksi = mysqli_connect("localhost", "root", "", "crud_file");
if (!$koneksi) {
die("Koneksi gagal: " . mysqli_connect_error());
}
?>