<?php
    session_start();
    include "config/config.php";
    include "config/db.php";

    if(isset($_POST['signin'])){
        $email      = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
        $password   = mysqli_real_escape_string($conn, strip_tags($_POST['password']));

        $query      = mysqli_query($conn, "select * from users where email = '$email' and role = 'pendaki'");
        $result     = mysqli_fetch_object($query);

        if($result){
            
            if(password_verify($password, $result->password)){
                $_SESSION['logged_in'] = true;
                $_SESSION['uid'] = $result->id;
                $_SESSION['uname'] = $result->name;

                header("location: " . base_url());
            } else {
                set_notif("error", "Email atau password salah");
                header("location: login.php");
                exit;
            }

        } else {
            set_notif("error", "Email atau password salah");
            header("location: login.php");
            exit;
        }
    }