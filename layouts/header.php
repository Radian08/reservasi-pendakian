<?php
    ob_start();
    session_start();
    require_once __DIR__ . "/../config/config.php";
    require_once __DIR__ . "/../config/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Reservasi Pendakian Gunung Ciremai</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>
<body>
    
    <!-- navbar -->
    <div class="navbar">
        <a href="<?= base_url() ?>" class="navbar-brand">Gunung Ciremai</a>

        <!-- tombom toggle menu -->
         <button type="button" class="toggle-menu">
            <span></span>
            <span></span>
            <span></span>
         </button>

        <ul class="navbar-menu">
            <li><a href="<?= base_url() ?>">Home</a></li>
            <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                <li class="dropdown">
                    <a href="#"><?= htmlspecialchars($_SESSION['uname']) ?></a>
                    <ul class="dropdown-menu">
                        <li><a href="riwayat-reservasi.php">Riwayat Reservasi</a></li>
                        <li><a href="logout_process.php">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="registrasi.php">Registrasi</a></li>
            <?php endif ?>
            
        </ul>
    </div>