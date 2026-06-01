<?php
    session_start();
    include "../config/config.php";
    include "../config/db.php";

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email  = mysqli_real_escape_string($conn, $_POST['email']);
        $pass   = mysqli_real_escape_string($conn, $_POST['password']);

        $sql = "select id, name, email, password, role from users where email = '$email' and role = 'admin'";
        $exec = mysqli_query($conn, $sql);
        $result = mysqli_fetch_object($exec);

        if($result){
            if(password_verify($pass, $result->password)){
                $_SESSION['logged_in_admin']    = true;
                $_SESSION['admin_name']         = $result->name;
                $_SESSION['admin_id']           = $result->id;
                header("location: " . base_url("admin/dashboard.php"));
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url("assets/css/styles.css") ?>">
    <title>Login Admin Reservasi Pendakian Gunung Ciremai</title>
    <style>
        .login-container {
            display: flex;
            height: 100vh;
        }
        .login-container .form-area {
            width: 400px;
            display: flex;
            align-items: center;
        }
        .login-container .image-area {
            flex: 1;
            background-color: blue;
            background-image: url("../assets/image/banner.jpg");
            background-position: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="form-area">
            <div class="form-card">
                <div class="form-card-header">Login</div>
                <div class="form-card-body">
                    <?php if($flashdata = get_notif()): ?>
                        <div class="alert alert-<?= $flashdata['type'] ?>">
                            <?= $flashdata['message'] ?>
                        </div>
                    <?php endif ?>

                    <form action="" method="POST">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="text" name="email" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" required>
                        </div>
                        <button type="submit" class="btn-primary">Login</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="image-area"></div>
    </div>
</body>
</html>