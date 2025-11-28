<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body text-center">

            <?php if (isset($_SESSION['user_id'])) : ?>

                <h3 class="mb-3">Selamat datang, <?= $_SESSION['nama']; ?>!</h3>

                <a href="logout.php" class="btn btn-danger">Logout</a>

            <?php else : ?>

                <h3 class="text-danger">Anda belum login</h3>
                <a href="login.php" class="btn btn-primary mt-3">Ke Halaman Login</a>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
