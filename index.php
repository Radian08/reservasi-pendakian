<?php
    require_once __DIR__ . "/layouts/header.php";
    $list_jalur = mysqli_query($conn, "select * from hiking_trails");
?>

    <!-- banner -->
    <div class="banner">
        <div class="banner-content">
            <h1>Reservasi Online<br />Pendakian Gunung Ciremai</h1>

            <a href="#content" class="btn-reservasi">Mulai Reservasi</a>
        </div>
    </div>

    <!-- content -->
     <div class="content" id="content">
        <h2>Jalur Pendakian</h2>

        <!-- cek data ada atau tidak -->
        <?php if(mysqli_num_rows($list_jalur) > 0): ?>
            <div class="trail-list">
                <!-- looping data jalur pendakian -->
                <?php while($row = mysqli_fetch_array($list_jalur)): ?>
                    <a href="detail-jalur.php?id=<?= $row['id'] ?>" class="trail-item">
                        <img src="<?= base_url('uploads/trails/' . $row['photo']) ?>" alt="<?= $row['name'] ?>">
                        <div class="trail-name">
                            <?= $row['name'] ?>
                        </div>
                    </a>
                <?php endwhile ?>
            </div>
        <?php else: ?>
            <div class="alert-error">Belum ada jalur pendakian</div>
        <?php endif ?>
     </div>

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    