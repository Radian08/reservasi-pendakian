<?php
    // cek ada id atau tidak di url
    if(!isset($_GET['idjalur'])){
        header("location: index.php");
        exit;
    }
    require_once __DIR__ . "/layouts/header.php";
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Jadwal Pendakian</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <!-- cek data jalur pendakian -->
        <?php
            $id     = mysqli_real_escape_string($conn, $_GET['idjalur']);
            $query  = mysqli_query($conn, "select * from hiking_trails where id = '$id'");
            $result = mysqli_fetch_object($query);
            
            // jika datanya ada, maka tampilkan datanya
            if($result):
                //get jadwal pendakian
                $current_date = date("Y-m-d");
                $query_jadwal = mysqli_query($conn, "select * from schedules where hiking_trail_id = '$id' and start_date >= '$current_date'");
        ?>

            <div class="detail-card">
                <div class="detail-card-body">
                    <p>Berikut adalah list jadwal pendakian yang tersedia untuk jalur <b><?= $result->name ?></b></p>

                    <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <td>Tanggal</td>
                                <td>Harga Tiket</td>
                                <td>Kuota</td>
                                <td>Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($query_jadwal) > 0): ?>
                                <?php while($row = mysqli_fetch_array($query_jadwal)): ?>
                                    <tr>
                                        <td><?= $row['start_date'] ?></td>
                                        <td>Rp<?= number_format($row['ticket_price'], 0, ",", ".") ?>/Orang</td>
                                        <td><?= $row['quota'] ?></td>
                                        <td><a href="data-pendaki.php?idjadwal=<?= $row['id'] ?>" class="btn-primary">Pilih</a></td>
                                    </tr>
                                <?php endwhile ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4">Jadwal belum tersedia</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                    </div>

                    <a href="detail-jalur.php?id=<?= $id ?>" class="btn-light">Kembali</a>
                </div>
            </div>

        <?php else: ?>
            <div class="alert-error">Data Jalur Pendakian Tidak Ada</div>
        <?php endif ?>
    </div>

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    