<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
// ================= edit.php =================
?>
<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM dokumen WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Dokumen</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>Edit Dokumen</h3>


<form action="edit_proses.php" method="POST" enctype="multipart/form-data" class="w-50">
<input type="hidden" name="id" value="<?= $row['id'] ?>">


<label>Judul Laporan</label>
<input type="text" name="nama_dokumen" value="<?= $row['nama_dokumen'] ?>" class="form-control mb-3" required>
<label class="form-label">Tanggal</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="fa fa-calendar"></i>
        </span>
        <input type="date" name="waktu" value="<?= $row['waktu'] ?>" class="form-control" required>
    </div>
<label>Lokasi Kegiatan</label>
<input type="text" name="lokasi" value="<?= $row['lokasi'] ?>" class="form-control mb-3" required>
<label>Jenis Satwa Konflik</label>
<input type="text" name="satwa" value="<?= $row['satwa'] ?>" class="form-control mb-3" required>
<label>Koordinat N</label>
<input type="text" name="N" value="<?= $row['N'] ?>" class="form-control mb-3" required>
<label>Koordinat E</label>
<input type="text" name="E" value="<?= $row['E'] ?>" class="form-control mb-3" required>

<label>File Lama</label><br>
<a href="uploads/<?= $row['file'] ?>" target="_blank" class="btn btn-info btn-sm mb-3">Lihat File</a>


<label>Ganti File (opsional)</label>
<input type="file" name="lampiran" class="form-control mb-3">


<button class="btn btn-primary">Update</button>
<a href="arsip.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>