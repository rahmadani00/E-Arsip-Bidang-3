<?php
// ================= index.php =================
?>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>CRUD Upload File</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h2>Data Dokumen</h2>
<a href="tambah.php" class="btn btn-primary mb-3">
<i class="fa fa-plus"></i> Tambah Data
</a>


<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No</th>
<th>Judul Laporan</th>
<th>Waktu Pelaksanaan</th>
<th>Lokasi Kegiatan</th>
<th>Jenis Satwa Konflik</th>
<th>File</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$data = mysqli_query($koneksi, "SELECT * FROM dokumen");
while ($row = mysqli_fetch_array($data)) {
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nama_dokumen'] ?></td>
<td><?= $row['waktu'] ?></td>
<td><?= $row['lokasi'] ?></td>
<td><?= $row['satwa'] ?></td>
<td>
    <?php 
    $ext = strtolower(pathinfo($row['file'], PATHINFO_EXTENSION));

    if (in_array($ext, ['jpg','jpeg','png','gif'])) { 
        // PREVIEW GAMBAR
		
        echo '
		<a href="uploads/'.$row['file'].'" target="_blank">
		<img src="uploads/'.$row['file'].'" style="width:80px; height:auto; border-radius:5px;">;	
		</a>';
    } elseif ($ext == 'pdf') { 
        // PREVIEW PDF (IKON)
        echo '
        <a href="uploads/'.$row['file'].'" target="_blank">
            <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" style="width:60px;">
        </a>';

    } else { 
        // FILE BIASA
        echo '<a href="uploads/'.$row['file'].'" target="_blank">Download</a>';
    }
    ?>
</td>

<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
<i class="fa fa-edit"></i>
</a>
<a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
<i class="fa fa-trash"></i>
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</body>
</html>

