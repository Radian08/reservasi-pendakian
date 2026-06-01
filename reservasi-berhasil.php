<?php
    require_once __DIR__ . "/layouts/header.php";
    if(!isset($_SESSION['logged_in'])){
        header("location: login.php");
        exit;
    }
    $id = mysqli_real_escape_string($conn, $_GET['code']);
    $query = mysqli_fetch_object(mysqli_query($conn, "select * from reservations where code = '$id'"));
    if(!$query){
        header("location: " . base_url());
        exit;
    }
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Reservasi Berhasil</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <div class="reservasi-berhasil">
            <div class="card">
                <div class="card-header"><?= $_GET['code'] ?></div>
                <div class="card-body">
                    <table style="width:100%;margin-bottom: 1.5rem">
                        <tr>
                            <td>Status Reservasi</td>
                            <td align="right" style="font-weight: 600;"><?= $query->status ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Pesan</td>
                            <td align="right" style="font-weight: 600;"><?= $query->created_at ?></td>
                        </tr>
                        <tr>
                            <td>Total Amount</td>
                            <td align="right" style="font-weight: 600;">Rp<?= number_format($query->total_amount,0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td>Transfer Ke</td>
                            <td align="right" style="font-weight: 600;">
                                Bank APA, 123131321, a.n. Reservasi Online
                            </td>
                        </tr>
                    </table>

                    <a href="konfirmasi-bayar.php?code=<?= $id ?>" class="btn-primary">Konfirmasi Bayar</a>
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    