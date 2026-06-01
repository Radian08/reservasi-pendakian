<?php
    // cek ada id atau tidak di url
    if(!isset($_GET['id'])){
        header("location: index.php");
        exit;
    }
    require_once __DIR__ . "/layouts/header.php";
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Detail Jalur Pendakian</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <!-- cek data jalur pendakian -->
        <?php
            $id     = mysqli_real_escape_string($conn, $_GET['id']);
            $query  = mysqli_query($conn, "select * from hiking_trails where id = '$id'");
            $result = mysqli_fetch_object($query);
            
            // jika datanya ada, maka tampilkan datanya
            if($result):
        ?>

            <div class="detail-card">
                <img src="<?= base_url('uploads/trails/' . $result->photo) ?>" alt="<?= $result->name ?>">

                <div class="detail-card-body">
                    <h2><?= $result->name ?></h2>

                    <div class="detail-card-body-description">
                        <?= $result->description ?>
                    </div>

                    <a href="<?= base_url() ?>" class="btn-light">Kembali</a>
                    <a href="jadwal-pendakian.php?idjalur=<?= $result->id ?>" class="btn-primary">Cek Jadwal</a>
                </div>
            </div>

        <?php else: ?>
            <div class="alert-error">Data Jalur Pendakian Tidak Ada</div>
        <?php endif ?>
    </div>

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    