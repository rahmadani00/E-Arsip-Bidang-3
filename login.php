<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - E-ARSIP</title>
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body style="background:#eef1f5">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">

        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4>Login E-ARSIP</h4>
				<a class="navbar-brand d-block mb-2" href="#">
        <img src="logo.PNG" alt="Logo" height="90">
    </a>
	    <small class="text-light d-block">Bidang KSDA Wilayah III</small>
    <small class="text-light d-block mb-2">Padangsidimpuan</small>
            </div>

            <div class="card-body">
                <?php 
                if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') {
                    echo "<div class='alert alert-danger'>Username atau password salah!</div>";
                }
                ?>

                <form method="POST" action="cek_login.php">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>
