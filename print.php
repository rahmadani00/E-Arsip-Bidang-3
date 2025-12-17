<?php
if (!isset($_GET['file'])) {
    die("File tidak ditemukan!");
}

$file = $_GET['file'];
$path = "uploads/" . $file;

// Validasi file ada
if (!file_exists($path)) {
    die("File tidak ditemukan di server.");
}

// Tampilkan file ke browser
header("Content-type: application/pdf");
header("Content-Disposition: inline; filename=$file");
readfile($path);
exit;
?>
