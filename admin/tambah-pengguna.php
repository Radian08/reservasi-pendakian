<?php
    include __DIR__ . "/layouts/header.php";

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $name       = $_POST['name'];
        $email      = $_POST['email'];
        $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role       = $_POST['role'];

        $sql = "insert into users (name, email, password, role) values ('$name', '$email', '$password', '$role')";
        $exec = mysqli_query($conn, $sql);

        if($exec){
            set_notif("success", "Data berhasil disimpan");
        } else {
            set_notif("error", "Data gagal disimpan");
        }
    }

?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Tambah Pengguna</h1>
        </div>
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
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select name="role">
                            <option value="">Pilih</option>
                            <option value="admin">Admin</option>
                            <option value="pendaki">Pendaki</option>
                        </select>
                    </div>
                    <a href="pengguna.php" class="btn-light">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
<?php include __DIR__ . "/layouts/footer.php" ?>