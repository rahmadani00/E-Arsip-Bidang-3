<?php
// ================= delete.php =================
?>
<?php
include 'koneksi.php';


$id = $_GET['id'];
$lama = mysqli_query($koneksi, "SELECT file FROM dokumen WHERE id=$id");
$row = mysqli_fetch_assoc($lama);

// reindex ID
mysqli_query($koneksi, "SET @row = 0");
mysqli_query($koneksi, "UPDATE dokumen SET id = (@row := @row + 1) ORDER BY id");

// reset auto increment
mysqli_query($koneksi, "ALTER TABLE dokumen AUTO_INCREMENT = 1");


// hapus file
if (file_exists("uploads/" . $row['file'])) {
unlink("uploads/" . $row['file']);
}


mysqli_query($koneksi, "DELETE FROM dokumen WHERE id=$id");


header("Location: arsip.php");
?>