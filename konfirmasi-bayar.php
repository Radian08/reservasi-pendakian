<?php
    require_once __DIR__ . "/layouts/header.php";
    if(!isset($_SESSION['logged_in'])){
        header("location: login.php");
        exit;
    }
    $id = $_GET['code'];
    $query = mysqli_fetch_object(mysqli_query($conn, "select * from reservations where code = '$id'"));
    if(!$query){
        header("location: " . base_url());
        exit;
    }

    if(isset($_POST['submit'])){
        $code = $_POST['code'];

        // print_r($_FILES);

        if($_FILES['file']['error'] <> 4){
            
            $upload_dir = __DIR__ . "/uploads/bukti/";
            $file_name = basename($_FILES['file']['name']);
            $tmp_name = $_FILES['file']['tmp_name'];

            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_name = $code . '_' . time() . '.' . $ext;
            $destination = $upload_dir . $new_name;

            if(move_uploaded_file($tmp_name, $destination)){
                $current_date = date("Y-m-d");

                $query_update = mysqli_query($conn, "update reservations set status = 'pending verification', payment_image = '$new_name', payment_date = '$current_date' where code = '$code' ");

                if($query_update){
                    header("location: konfirmasi-bayar.php?code=$code&status=success");
                } else {
                    header("location: konfirmasi-bayar.php?code=$code&status=error");
                }
            }

        } else {
            header("location: konfirmasi-bayar.php?code=$code&status=error");
        }
    }
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Konfirmasi Bayar</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <div class="form-card">
            <div class="form-card-header">Upload Bukti Transfer</div>
            <div class="form-card-body">
                <?php if(isset($_GET['status']) && $_GET['status'] === 'success'): ?>
                    <div class="alert-success">Bukti transfer berhasil dikirim</div>
                <?php elseif(isset($_GET['status']) && $_GET['status'] === 'error'): ?>
                    <div class="alert-error">Bukti transfer gagal dikirim</div>
                <?php endif ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Kode Reservasi</label>
                        <input type="text" name="code" value="<?= $id ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bukti Transfer</label>
                        <input type="file" name="file" required>
                    </div>
                    <button type="submit" name="submit" class="btn-primary">Kirim</button>
                </form>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    