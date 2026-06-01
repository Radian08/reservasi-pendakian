<?php
    if(!isset($_GET['id'])){
        header("location: pengguna.php");
        exit;
    }
    include __DIR__ . "/layouts/header.php";

    $id = $_GET['id'];
    $sql_select = "select * from users where id = $id";
    $exec_sql_select = mysqli_query($conn, $sql_select);
    $result = mysqli_fetch_object($exec_sql_select);

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $name       = $_POST['name'];
        $email      = $_POST['email'];
        $role       = $_POST['role'];

       if(!empty($_POST['password'])){
            $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql_update = "update users set name = '$name', email = '$email', password = '$password', role = '$role' where id = $id";
       } else {
            $sql_update = "update users set name = '$name', email = '$email', role = '$role' where id = $id";
       }

       $exec_sql_update = mysqli_query($conn, $sql_update);

        if($exec_sql_update){
            set_notif("success", "Data berhasil disimpan");
            header("location: edit-pengguna.php?id=$id");
            exit;
        } else {
            set_notif("error", "Data gagal disimpan");
        }
    }

?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Edit Pengguna</h1>
        </div>
        <?php if($result): ?>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>
                <form action="" method="POST">
                    <div class="form-group">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="<?= $result->name ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="<?= $result->email ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select name="role">
                            <option value="">Pilih</option>
                            <option value="admin" <?= $result->role == 'admin' ? 'selected':'' ?>>Admin</option>
                            <option value="pendaki" <?= $result->role == 'pendaki' ? 'selected':'' ?>>Pendaki</option>
                        </select>
                    </div>
                    <a href="pengguna.php" class="btn-light">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-error">Data tidak ditemukan.</div>
        <?php endif ?>
    </div>
<?php include __DIR__ . "/layouts/footer.php" ?>