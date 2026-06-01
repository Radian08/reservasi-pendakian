<?php
    require_once __DIR__ . "/layouts/header.php";
    if(!isset($_SESSION['logged_in'])){
        header("location: login.php");
        exit;
    }
    if(!isset($_SESSION['data-pendaki'])){
        header("location: " . base_url());
        exit;
    }

    if(isset($_POST['submit'])){
        //proses checkout
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        mysqli_begin_transaction($conn);

        try {
            //kode reservasi
            $code = date("YmdHis") . rand(1000, 9999);

            //insert ke table reservations
            $query_insert = mysqli_query($conn, "insert into reservations (user_id, schedule_id, code, status, total_amount, payment_method) values ('$_SESSION[uid]', '$_SESSION[schedule_id]', '$code', 'pending payment', $_SESSION[total_amount], '$_POST[payment_method]')");
            $reservation_id = mysqli_insert_id($conn);

            //insert ke table reservation_details
            foreach($_SESSION['data-pendaki'] as $v){
                mysqli_query($conn, "insert into reservation_details (reservation_id, nik, name, phone, status) values ('$reservation_id', '$v[nik]', '$v[name]', '$v[phone]', '$v[status]')");
            }

            mysqli_commit($conn);
            //hapus session data reservasi dan data pendaki
            unset($_SESSION['schedule_id']);
            unset($_SESSION['start_date']);
            unset($_SESSION['end_date']);
            unset($_SESSION['ticket_price']);
            unset($_SESSION['trail_name']);
            unset($_SESSION['total_amount']);
            unset($_SESSION['data-pendaki']);

            echo "<script>alert('Checkout berhasil');window.location.href='reservasi-berhasil.php?code=".$code."'</script>";
        } catch (\Throwable $th) {
            mysqli_rollback($conn);
            echo "Error : " . $th->getMessage();
            echo "<script>alert('Checkout gagal')</script>";
        }
        
    }
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Checkout</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <form action="" method="POST">
            <div class="checkout-card">
                <div class="checkout-card-left">
                    <!-- data reservasi -->
                    <div class="card">
                        <div class="card-header">Data Reservasi</div>
                        <div class="card-body">
                            <table style="width:100%">
                                <tr>
                                    <td>Jalur Pendakian</td>
                                    <td align="right" style="font-weight: 600;"><?= $_SESSION['trail_name'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Naik</td>
                                    <td align="right" style="font-weight: 600;"><?= $_SESSION['start_date'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Turun</td>
                                    <td align="right" style="font-weight: 600;"><?= $_SESSION['end_date'] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- data pendaki -->
                    <div class="card">
                        <div class="card-header">Data Pendaki</div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <td>NIK</td>
                                        <td>Nama</td>
                                        <td>No Hp</td>
                                        <td>Status</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($_SESSION['data-pendaki'] as $v): ?>
                                    <tr>
                                        <td><?= $v['nik'] ?></td>
                                        <td><?= $v['name'] ?></td>
                                        <td><?= $v['phone'] ?></td>
                                        <td><?= $v['status'] ?></td>
                                    </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="checkout-card-right">
                    <!-- rincian biaya -->
                     <div class="card">
                        <div class="card-header">Rincian Biaya</div>
                        <div class="card-body">
                            <table style="width: 100%;">
                                <tr>
                                    <td>Tiket (<?= count($_SESSION['data-pendaki']) ?> item)</td>
                                    <td align="right">Rp<?= number_format($_SESSION['ticket_price'],0, ",", ".") ?></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Total Biaya</td>
                                    <td align="right" style="font-weight: 600;">Rp<?= number_format($_SESSION['total_amount'],0, ",", ".") ?></td>
                                </tr>
                            </table>
                        </div>
                     </div>

                     <!-- metode pembayaran -->
                     <div class="card">
                        <div class="card-header">Pilih Metode Pembayaran</div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_method">
                                    <option value="Transfer Manual">Transfer Manual</option>
                                </select>
                            </div>
                            <p style="font-size: 13px;">Info: Verifikasi pembayaran dilakukan 1x24 jam setelah melakukan konfirmasi bayar.</p>
                        </div>
                     </div>

                     <div style="text-align: right;">
                        <a href="data-pendaki.php?idjadwal=<?= $_SESSION['schedule_id'] ?>" class="btn-light">Kembali</a>
                        <button type="submit" name="submit" class="btn-primary">Bayar Sekarang</button>
                     </div>
                </div>
            </div>
        </form>
    </div>
<?php require_once __DIR__ . "/layouts/footer.php" ?>
    