<?php
    if(!isset($_GET['id'])){
        header("location: reservasi.php");
        exit;
    }
    include __DIR__ . "/layouts/header.php";

    $id = $_GET['id'];

    $sql_select = "select r.*, s.start_date, s.end_date, ht.name from reservations r left join schedules s on r.schedule_id = s.id left join hiking_trails ht on s.hiking_trail_id = ht.id  where r.id = '$id'";
    $exec_sql_select = mysqli_query($conn, $sql_select);
    $result = mysqli_fetch_object($exec_sql_select);

    $list_pendaki = mysqli_query($conn, "select * from reservation_details where reservation_id = '$result->id'");

    if(isset($_GET['confirm'])){
        $confirm = $_GET['confirm'];
        //proses batalkan
        if($confirm === 'cancelled'){
            $reason = $_GET['reason'];
            $query_update = mysqli_query($conn, "update reservations set status = '$confirm', notes = '$reason' where id = '$id'");
            if($query_update){
                set_notif("success", "Reservasi berhasil dibatalkan");
                header("location: detail-reservasi.php?id=$id");
                exit;
            } else {
                set_notif("error", "Reservasi gagal dibatalkan");
                header("location: detail-reservasi.php?id=$id");
                exit;
            }
        }
        //proses approve
        elseif($confirm === 'approve'){
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($conn);
            try {
                $total_pendaki = mysqli_num_rows($list_pendaki);

                //cek kuota
                $cek_kuota = mysqli_fetch_object(mysqli_query($conn, "select * from schedules where id = $result->schedule_id"));

                $sisa_kuota = $cek_kuota->quota;

                if($total_pendaki > $sisa_kuota){
                    throw new Exception("Kuota tidak cukup");
                }

                mysqli_query($conn, "update reservations set status = 'verified' where id = '$id'");
                mysqli_query($conn, "update schedules set quota = quota - $total_pendaki where id = $result->schedule_id");

                mysqli_commit($conn);
                set_notif("success", "Reservasi berhasil disetujui");
                header("location: detail-reservasi.php?id=$id");
                exit;
            } catch (\Throwable $th) {
                mysqli_rollback($conn);
                set_notif("error", "Reservasi gagal disetujui. Error : " . $th->getMessage());
                header("location: detail-reservasi.php?id=$id");
                exit;
            }
        }

        //proses checkin
        elseif($confirm === 'checkin'){
            $query_update = mysqli_query($conn, "update reservations set status = 'checked in' where id = '$id'");
            if($query_update){
                set_notif("success", "Pendaki berhasil check in");
                header("location: detail-reservasi.php?id=$id");
                exit;
            } else {
                set_notif("error", "Pendaki gagal check in");
                header("location: detail-reservasi.php?id=$id");
                exit;
            }
        }

        //proses completed
        elseif($confirm === 'completed'){
            $query_update = mysqli_query($conn, "update reservations set status = 'completed' where id = '$id'");
            if($query_update){
                set_notif("success", "Pendakian berhasil diselesaikan");
                header("location: detail-reservasi.php?id=$id");
                exit;
            } else {
                set_notif("error", "Pendakian gagal diselesaikan");
                header("location: detail-reservasi.php?id=$id");
                exit;
            }
        }

        //proses reject
        elseif($confirm === 'reject'){
            $query_update = mysqli_query($conn, "update reservations set status = 'rejected' where id = '$id'");
            if($query_update){
                set_notif("success", "Reservasi berhasil ditolak");
                header("location: detail-reservasi.php?id=$id");
                exit;
            } else {
                set_notif("error", "Reservasi gagal ditolak");
                header("location: detail-reservasi.php?id=$id");
                exit;
            }
        }
        
    }
?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Detail Reservasi</h1>
        </div>
        <?php if($result): ?>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>
                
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
                    <table>
                        <tr>
                            <td>Catatan</td>
                            <td width="8">:</td>
                            <td><?= $result->notes ?></td>
                        </tr>
                        <tr>
                            <td>Bukti Transfer</td>
                            <td>:</td>
                            <td>
                                <?php if($result->payment_image): ?>
                                    <a href="<?= base_url('uploads/bukti/' . $result->payment_image) ?>" target="_blank">Lihat bukti</a>
                                <?php else: ?>
                                    Belum upload bukti transfer
                                <?php endif ?>
                            </td>
                        </tr>
                    </table>
                </div>

                <a href="reservasi.php" class="btn-light">Kembali</a>

                <?php if($result->status == 'pending payment'): ?>
                    <button type="button" class="btn-red" onclick="batalkan('<?= $id ?>')">Batalkan</button>
                <?php endif ?>

                <a href="?id=<?= $id ?>&confirm=approve" onclick="return confirm('Yakin ingin setujui reservasi ini ?')" class="btn-green">Approve</a>

                <a href="?id=<?= $id ?>&confirm=checkin" onclick="return confirm('Yakin ingin check in ?')" class="btn-primary">Check In</a>

                <a href="?id=<?= $id ?>&confirm=completed" onclick="return confirm('Yakin ingin selesaikan pendakian ini ?')" class="btn-primary">Completed</a>

                <a href="?id=<?= $id ?>&confirm=reject" onclick="return confirm('Yakin ingin tolak reservasi ini ?')" class="btn-red">Reject</a>

            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-error">Data tidak ditemukan.</div>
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
<?php include __DIR__ . "/layouts/footer.php" ?>