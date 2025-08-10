<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>SIBA - Sistem Informasi Bencana Alam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/siba/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand text-blue fw-bold" href="/siba/home/index.php">SIBA</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-orange" href="/siba/home/index.php">Beranda</a>
                </li>
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-orange" href="/siba/admin/index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orange" href="/siba/admin/print_bencana.php">Cetak Data</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orange" href="/siba/admin/data_bencana.php">Data Bencana</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orange" href="/siba/admin/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-orange" href="/siba/admin/login.php">Login Admin</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
