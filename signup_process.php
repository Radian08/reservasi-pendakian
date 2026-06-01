<?php
    session_start();
    include "config/config.php";
    include 'config/db.php';

    if(isset($_POST['signup'])){
        $name       = mysqli_real_escape_string($conn, strip_tags($_POST['name']));
        $email      = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
        $password   = password_hash(mysqli_real_escape_string($conn, strip_tags($_POST['password'])), PASSWORD_DEFAULT);

        $cek = mysqli_fetch_object(mysqli_query($conn, "select * from users where email = '$email'"));

        if($cek){
            set_notif("error", "Registrasi gagal, email sudah terdaftar");
            header("location: registrasi.php");
            exit;
        }

        $query      = mysqli_query($conn, "insert into users (name, email, password, role) values ('$name', '$email', '$password', 'pendaki')");

        if($query){
            set_notif("success", "Registrasi berhasil, silahkan login.");
            header("location: registrasi.php");
            exit;
        } else {
            set_notif("error", "Registrasi gagal, silahkan coba lagi.");
            header("location: registrasi.php");
            exit;
        }
    }
