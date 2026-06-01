<?php 
    include __DIR__ . "/layouts/header.php";
    $sql = "select s.*, ht.name from schedules s left join hiking_trails ht on s.hiking_trail_id = ht.id order by s.id desc";
    $exec = mysqli_query($conn, $sql);

    if(isset($_GET['action'])){
        if($_GET['action'] === 'delete'){
            $id = $_GET['id'];
            $sql_delete = "delete from schedules where id = $id";
            $exec_sql_delete = mysqli_query($conn, $sql_delete);

            if($exec_sql_delete){
                header("location: jadwal-pendakian.php");
            } else {
                set_notif("error", "Data gagal dihapus");
            }
        }
    }
?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Jadwal Pendakian</h1>
            <a href="tambah-jadwal.php" class="btn-green">Tambah Data</a>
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
                                <td>Jalur Pendakian</td>
                                <td>Tanggal Mulai</td>
                                <td>Tanggal Selesai</td>
                                <td>Harga Tiket</td>
                                <td>Kuota</td>
                                <td>Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($exec) > 0): ?>
                                <?php $no=1; while($v = mysqli_fetch_array($exec)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $v['name'] ?></td>
                                        <td><?= $v['start_date'] ?></td>
                                        <td><?= $v['end_date'] ?></td>
                                        <td>Rp<?= number_format($v['ticket_price'],0,",",".") ?></td>
                                        <td><?= $v['quota'] ?></td>
                                        <td>
                                            <a href="edit-jadwal.php?id=<?= $v['id'] ?>" class="btn-orange">Edit</a>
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