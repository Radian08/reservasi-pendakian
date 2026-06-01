<?php
    session_start();
    include "config/db.php";
    if(!isset($_SESSION['logged_in'])){
        header("location: login.php");
        exit;
    }

    if(!isset($_GET['id'])){
        header("location: riwayat-reservasi.php");
        exit;
    }

    $id = $_GET['id'];
    $query = mysqli_query($conn, "select r.*, s.start_date, s.end_date, ht.name from reservations r left join schedules s on r.schedule_id = s.id left join hiking_trails ht on s.hiking_trail_id = ht.id  where r.id = '$id'");
    $result = mysqli_fetch_object($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Reservasi Pendakian Online</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script>
        window.print()
    </script>
</head>
<body>
    <h1 style="margin:1.5rem 0; text-align:center;">Bukti Reservasi Pendakian Online</h1><hr style="margin-bottom:1.5rem" />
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

    <div style="margin-bottom:1.5rem">
        Catatan: <?= $result->notes ?>
    </div>
</body>
</html>