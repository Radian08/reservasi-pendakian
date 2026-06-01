<?php
    require_once __DIR__ . "/layouts/header.php";
    if(!isset($_SESSION['logged_in'])){
        header("location: login.php");
        exit;
    }
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Riwayat Reservasi</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <div class="card">
            <div class="card-body">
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
                            <td>Tanggal Turun</td>
                            <td>Total Amount</td>
                            <td>Status</td>
                            <td>Aksi</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $where = "";
                            if(isset($_GET['search']) && $_GET['search'] !== ""){
                                $search = $_GET['search'];
                                $where = " and code like '%".$search."%'";
                            }


                            $query = mysqli_query($conn, "select r.*, s.start_date, s.end_date, ht.name from reservations r left join schedules s on r.schedule_id = s.id left join hiking_trails ht on s.hiking_trail_id = ht.id  where user_id = '$_SESSION[uid]' $where");
                            $no = 1;
                            if(mysqli_num_rows($query) > 0):
                                while($row = mysqli_fetch_array($query)):
                        ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['code'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['start_date'] ?></td>
                                    <td><?= $row['end_date'] ?></td>
                                    <td>Rp<?= number_format($row['total_amount'],0, ",", ".") ?></td>
                                    <td><?= $row['status'] ?></td>
                                    <td>
                                        <a href="detail-riwayat.php?id=<?= $row['id'] ?>" class="btn-primary">Detail</a>
                                    </td>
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

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    