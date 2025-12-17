<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
// ================= index.php =================
?>
<?php include 'koneksi.php'; ?>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-ARSIP</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  <style>
    body { background: #eef1f5; }

    /* SIDEBAR */
    .sidebar {
      width: 220px;
      background: #1f2d3d;
      color: white;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      padding-top: 20px;
    }
    .sidebar .menu-item {
      padding: 12px 20px;
      display: block;
      color: white;
      text-decoration: none;
    }
    .sidebar .menu-item:hover {
      background: #2c3e50;
    }

    /* CONTENT */
    .content {
      margin-left: 240px;
      padding: 25px;
    }
	.menu-item.active {
    background: #2c3e50 !important;
    font-weight: bold;
    border-left: 4px solid #1abc9c;
}

  </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

  <div class="text-center mb-4">
    <a class="navbar-brand d-block mb-2" href="#">
        <img src="logo.PNG" alt="Logo" height="90">
    </a>

    <h5 class="fw-bold mb-1">E-ARSIP</h5>

    <small class="text-light d-block">Bidang KSDA Wilayah III</small>
    <small class="text-light d-block mb-2">Padangsidimpuan</small>

    <hr class="border-secondary">
</div>


  <a href="index.php" class="menu-item"><i class="fa fa-home me-2"></i> Home</a>
  <a href="#" class="menu-item"><i class="fa fa-user me-2"></i> Profil</a>
  <a href="arsip.php" class="menu-item <?= ($currentPage == 'arsip.php') ? 'active' : '' ?>"><i class="fa-solid fa-box-archive me-2"></i> Kearsipan</a>
  <a href="logout.php" class="menu-item">
    <i class="fa fa-sign-out-alt me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">


  <!-- TABEL DATA -->
   <div class="card shadow-sm">
        <div class="card-header bg-black text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Laporan Kegiatan Konflik Satwa</h5>

            <!-- SEARCH BAR -->
            
        </div>

        <div class="card-body">
            <!-- FILTER -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <select class="form-select form-select-sm">
                        <option>Semua Kategori</option>
                        <option>Konflik Satwa</option>
                        <option>Patroli Tumbuhan dan Satwa Liar</option>
                        <option>Pengamanan Satwa</option>
                    </select>
                </div>
				<form action="" method="GET" class="d-flex" style="max-width:250px;">
                <input type="text" name="cari" class="form-control-sm me-2" 
                placeholder="Search..."
				value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
                <button class="btn btn-sm btn-primary"><i class="fa fa-search"></i></button>
            </form>
            </div>
</div>
    <div class="card-body">
	

      <table class="table table-bordered table-striped table-hover table-sm">
        <thead class="table-dark text-center">
          <tr>
		<th>No</th>
		<th>Judul Laporan</th>
		<th>Waktu Pelaksanaan</th>
		<th>Lokasi Kegiatan</th>
		<th>Jenis Satwa Konflik</th>
		<th>Koordinat N</th>
		<th>Koordinat E</th>
		<th class="text-center">Aksi</th>
		</tr>
        </thead>

       <tbody>
<?php
if (isset($_GET['cari']) && $_GET['cari'] != "") {
    $cari = $_GET['cari'];
    $data = mysqli_query($koneksi, "
        SELECT * FROM dokumen
        WHERE nama_dokumen LIKE '%$cari%'
        OR waktu LIKE '%$cari%'
        OR lokasi LIKE '%$cari%'
        OR satwa LIKE '%$cari%'
    ");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM dokumen");
}

while ($row = mysqli_fetch_array($data)) {
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nama_dokumen'] ?></td>
<td><?= date("d-m-Y", strtotime($row['waktu'])) ?></td>
<td><?= $row['lokasi'] ?></td>
<td><?= $row['satwa'] ?></td>
<td><?= $row['N'] ?></td>
<td><?= $row['E'] ?></td>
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
            <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" style="width:30px;">
        </a>';

    } else { 
        // FILE BIASA
        echo '<a href="uploads/'.$row['file'].'" target="_blank">Download</a>';
    }
    ?>
</a>
<a 
    href="https://www.google.com/maps?q=<?= $row['N'] ?>,<?= $row['E'] ?>" 
    target="_blank" 
    class="btn btn-outline-primary btn-sm">
    <img src="maps.png" width="15"> Maps
</a>
<a href="uploads/<?= $row['file'] ?>" 
    class="btn btn-sm btn-success" 
    download>
    <i class="fa fa-download"></i>
</a>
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

      <!-- BUTTON TAMBAH DATA -->
      <a href="tambah.php" class="btn btn-primary mt-3">
        <i class="fa fa-plus"></i> Dokumen
      </a>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
