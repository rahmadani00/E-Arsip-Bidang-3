<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
// ================= tambah.php =================
?>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Dokumen</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>Tambah Dokumen</h3>


<form action="tambah_proses.php" method="POST" enctype="multipart/form-data" class="w-50">
<label>Judul Laporan</label>
<input type="text" name="nama_dokumen" class="form-control mb-3" required>

<label class="form-label">Tanggal</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="fa fa-calendar"></i>
        </span>
        <input type="date" name="waktu" class="form-control" required>
</div>

<label>Lokasi Kegiatan</label>
<input type="text" name="lokasi" class="form-control mb-3" required>

<label>Jenis Satwa Konflik</label>
<input type="text" name="satwa" class="form-control mb-3" required>

<label>Koordinat N</label>
<input type="text" name="N" class="form-control mb-3" required>

<label>Koordinat E</label>
<input type="text" name="E" class="form-control mb-3" required>

<label>Pilih File</label>
<input type="file" name="lampiran" class="form-control mb-3" required>


<button class="btn btn-success">Simpan</button>
<a href="arsip.php" class="btn btn-secondary">Kembali</a>
<script>
// Preview file
function previewFile(event) {
const file = event.target.files[0];
const preview = document.getElementById('filePreview');
if (file) {
preview.innerHTML = `Selected File: <strong>${file.name}</strong>`;
}
}
</script>
</form>
</body>
</html>