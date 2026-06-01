<?php
    ob_start();
    session_start();
    include __DIR__ . "/../../config/config.php";
    include __DIR__ . "/../../config/db.php";

    if(!isset($_SESSION['logged_in_admin'])){
        header("location: " . base_url('admin/login.php'));
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= base_url('assets/css/admin_page.css') ?>">
    <title>Admin Reservasi Pendakian Gunung Ciremai</title>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
</head>
<body>
    <!-- bagian navbar -->
    <div class="navbar">
        <button type="button" class="toggle-sidebar">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <a href="<?= base_url('admin/dashboard.php') ?>" class="navbar-brand">Admin Ciremai</a>
    </div>

    <!-- bagian sidebar -->
    <div class="sidebar">
        <ul>
            <li><a href="<?= base_url('admin/dashboard.php') ?>"><i class="fa-solid fa-house"></i> Dashboard</a></li>
            <li><a href="<?= base_url('admin/pengguna.php') ?>"><i class="fa-solid fa-users"></i> Pengguna</a></li>
            <li><a href="<?= base_url('admin/jalur-pendakian.php') ?>"><i class="fa-solid fa-location"></i> Jalur Pendakian</a></li>
            <li><a href="<?= base_url('admin/jadwal-pendakian.php') ?>"><i class="fa-solid fa-calendar"></i> Jadwal Pendakian</a></li>
            <li><a href="<?= base_url('admin/reservasi.php') ?>"><i class="fa-solid fa-shopping-cart"></i> Reservasi</a></li>
            <li class="dropdown">
                <a href="" class="toggle-menu">
                    <span><i class="fa-solid fa-line-chart"></i> Laporan</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="<?= base_url('admin/laporan-reservasi.php') ?>"><i class="fa-regular fa-circle"></i> Reservasi</a></li>
                </ul>
            </li>
            <li><a href="<?= base_url('admin/logout.php') ?>"><i class="fa-solid fa-power-off"></i> Keluar</a></li>
        </ul>
    </div>