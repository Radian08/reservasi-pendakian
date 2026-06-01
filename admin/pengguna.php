<?php 
    include __DIR__ . "/layouts/header.php";
    $sql = "select * from users order by id desc";
    $exec = mysqli_query($conn, $sql);

    if(isset($_GET['action'])){
        if($_GET['action'] === 'delete'){
            $id = $_GET['id'];
            $sql_delete = "delete from users where id = $id";
            $exec_sql_delete = mysqli_query($conn, $sql_delete);

            if($exec_sql_delete){
                header("location: pengguna.php");
            } else {
                set_notif("error", "Data gagal dihapus");
            }
        }
    }
?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Pengguna</h1>
            <a href="tambah-pengguna.php" class="btn-green">Tambah Data</a>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Nama</td>
                                <td>Email</td>
                                <td>Role</td>
                                <td>Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($exec) > 0): ?>
                                <?php $no=1; while($v = mysqli_fetch_array($exec)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $v['name'] ?></td>
                                        <td><?= $v['email'] ?></td>
                                        <td><?= $v['role'] ?></td>
                                        <td>
                                            <a href="edit-pengguna.php?id=<?= $v['id'] ?>" class="btn-orange">Edit</a>
                                            <a href="?action=delete&id=<?= $v['id'] ?>" onclick="return confirm('Yakin ingin hapus ?')" class="btn-red">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php include __DIR__ . "/layouts/footer.php" ?>