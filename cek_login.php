<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$data  = mysqli_fetch_assoc($query);

// Jika username ditemukan
if ($password == $data['password']) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    header("Location: index.php");
    exit;
}


header("Location: login.php?pesan=gagal");
exit;
?>
