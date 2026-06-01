<?php

// konfigurasi database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'mountain_reservation';

$conn = mysqli_connect($host, $user, $pass, $db) or die ('Gagal terhubung ke database');