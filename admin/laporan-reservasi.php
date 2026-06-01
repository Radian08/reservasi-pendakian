<?php 
    include __DIR__ . "/layouts/header.php";
?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Laporan Reservasi</h1>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>

                <form action="" class="form-inline">
                    <div class="form-group">
                        <input type="text" name="search" value="<?= $_GET['search'] ?? "" ?>" placeholder="Search">
                    </div>
                    <button type="submit" name="submit" class="btn-primary">Cari</button>
                </form>

                <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <td>No</td>
                            <td>Kode Reservasi</td>
                            <td>Jalur Pendakian</td>
                            <td>Tanggal Naik</td>
                            <td>NIK</td>
                            <td>Nama Pendaki</td>
                            <td>No Hp</td>
                            <td>Status</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $where = "";
                            if(isset($_GET['search']) && $_GET['search'] !== ""){
                                $search = $_GET['search'];
                                $where = "where code like '%".$search."%' or rd.name like '%".$search."%' or ht.name like '%".$search."%'";
                            }


                            $query = mysqli_query($conn, "select r.code, ht.name jalur, s.start_date, rd.nik, rd.name, rd.phone, r.status from reservation_details rd left join reservations r on rd.reservation_id = r.id left join schedules s on r.schedule_id = s.id left join hiking_trails ht on s.hiking_trail_id = ht.id $where");
                            $no = 1;
                            if(mysqli_num_rows($query) > 0):
                                while($row = mysqli_fetch_array($query)):
                        ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['code'] ?></td>
                                    <td><?= $row['jalur'] ?></td>
                                    <td><?= $row['start_date'] ?></td>
                                    <td><?= $row['nik'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['phone'] ?></td>
                                    <td><?= $row['status'] ?></td>
                                </tr>
                                <?php endwhile ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">Data tidak ada</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
<?php include __DIR__ . "/layouts/footer.php" ?>