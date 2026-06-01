<?php
    require_once __DIR__ . "/layouts/header.php";
    if(!isset($_SESSION['logged_in'])){
        header("location: login.php");
        exit;
    }

    if(!isset($_GET['id'])){
        header("location: riwayat-reservasi.php");
        exit;
    }

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    if(isset($_GET['confirm'])){
        $reason = mysqli_real_escape_string($conn, $_GET['reason']);
        $confirm = mysqli_real_escape_string($conn, $_GET['confirm']);

        $query_update = mysqli_query($conn, "update reservations set status = '$confirm', notes = '$reason' where id = '$id'");
        echo "<script>alert('Reservasi berhasil dibatalkan');window.location.href='riwayat-reservasi.php'</script>";
    }

    $query = mysqli_query($conn, "select r.*, s.start_date, s.end_date, ht.name from reservations r left join schedules s on r.schedule_id = s.id left join hiking_trails ht on s.hiking_trail_id = ht.id  where r.id = '$id'");
    $result = mysqli_fetch_object($query);
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Detail Riwayat Reservasi</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <?php if($result): ?>
        <div class="card">
            <div class="card-body">
                <table style="margin-bottom:1.5rem">
                    <tr>
                        <td width="150px">Kode Reservasi</td>
                        <td width="10px">:</td>
                        <td><?= $result->code ?></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td><?= $result->status ?></td>
                    </tr>
                    <tr>
                        <td>Jalur Pendakian</td>
                        <td>:</td>
                        <td><?= $result->name ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Naik</td>
                        <td>:</td>
                        <td><?= $result->start_date ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Turun</td>
                        <td>:</td>
                        <td><?= $result->end_date ?></td>
                    </tr>
                    <tr>
                        <td>Total Amount</td>
                        <td>:</td>
                        <td>Rp<?= number_format($result->total_amount, 0, ",", ".") ?></td>
                    </tr>
                </table>

                <h3>List Pendaki</h3>
                <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <td>No</td>
                            <td>NIK</td>
                            <td>Nama</td>
                            <td>No Hp</td>
                            <td>Status</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $list_pendaki = mysqli_query($conn, "select * from reservation_details where reservation_id = '$result->id'");
                            $no = 1;
                            if(mysqli_num_rows($list_pendaki) > 0):
                                while($row = mysqli_fetch_array($list_pendaki)):
                        ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['nik'] ?></td>
                                        <td><?= $row['name'] ?></td>
                                        <td><?= $row['phone'] ?></td>
                                        <td><?= $row['status'] ?></td>
                                    </tr>
                                <?php endwhile ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">Data tidak ada</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
                </div>

                <div style="margin-bottom:1.5rem">
                    Catatan: <?= $result->notes ?>
                </div>

                <a href="riwayat-reservasi.php" class="btn-light">Kembali</a>
                <a href="konfirmasi-bayar.php?code=<?= $result->code ?>" class="btn-primary">Konfirmasi Bayar</a>

                <?php if($result->status == 'pending payment'): ?>
                <button type="button" class="btn-red" onclick="batalkan('<?= $id ?>')">Batalkan</button>
                <?php endif ?>

                <?php if($result->status == 'verified'): ?>
                <a href="cetak-bukti-reservasi.php?id=<?= $id ?>" class="btn-primary" target="_blank">Cetak Bukti Reservasi</a>
                <?php endif ?>
            </div>
        </div>
        <?php else: ?>
            <div class="alert-error">Data tidak ada</div>
        <?php endif ?>
    </div>

    <script>
        function batalkan(id){
            const confirm = prompt("Yakin ingin batalkan ? \nSilahkan tulis alasan Anda :")

            if(confirm){
                window.location.href=`?id=${id}&confirm=cancelled&reason=${encodeURIComponent(confirm)}`
                return false;
            }
        }
    </script>
<?php require_once __DIR__ . "/layouts/footer.php" ?>
    