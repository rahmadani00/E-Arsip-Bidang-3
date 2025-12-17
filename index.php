<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<title>E-ARSIP</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
a[href="logout.php"] {
    color: white !important;
    font-weight: bold;
    transition: 0.3s;}
a[href="logout.php"]:hover {
    color: #1abc9c !important;
    text-decoration: underline;}
a[href="arsip.php"]:hover {
    color: #1abc9c !important;}
a[href="#"]:hover {
    color: #1abc9c !important;}
  body { font-family: Arial, sans-serif; }
  .top-bar { background: #009933; padding: 6px 20px; font-size: 14px; }
  .logout-text {
    color: white !important;}
  .navbar { background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
  .navbar-nav .nav-link { font-weight: bold; margin-right: 18px; }
  .nav-link.active { color: #009933 !important; }
  .hero-img { width: 100%; height: 480px; object-fit: cover; }
  .welcome-box { background: #009933; color: white; padding: 25px 20px; }
  .btn-grey { background: grey; color: white; padding: 8px 18px; border-radius: 6px; }
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar d-flex justify-content-end gap-3">
  	<a href="logout.php" class="logout-text">
    <i class="fa fa-sign-out-alt me-2"></i>Logout
</a>

</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
  <a class="navbar-brand">
    <img src="logo.PNG" alt="Logo" height="60">
	<class="text-black">Bidang KSDA Wilayah III Padangsidimpuan
  </a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="nav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link active" href="index.php">HOME</a></li>
      <li class="nav-item"><a class="nav-link" href="#">PROFIL</a></li>
      <li class="nav-item"><a class="nav-link" href="arsip.php">KEARSIPAN</a></li>
    </ul>
  </div>
</nav>

<!-- HERO IMAGE -->
<img src="HS.jpg" class="hero-img" alt="Banner Besar">

<!-- WELCOME SECTION -->
<div class="welcome-box text-center">
  <h5>Selamat Datang Di Website Resmi</h5>
  <p>Balai Besar KSDA Sumatera Utara Bidang KSDA Wilayah III Padangsidimpuan</p>
  <button class="btn-grey">Hubungi Kami</button>
</div>
</body>
</html>