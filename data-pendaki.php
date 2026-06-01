<?php
    // cek ada id atau tidak di url
    if(!isset($_GET['idjadwal'])){
        header("location: index.php");
        exit;
    }
    require_once __DIR__ . "/layouts/header.php";
?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Data Pendaki</h1>
        </div>
    </div>

    <!-- content -->
    <div class="content">
        <!-- cek data jadwal pendakian -->
        <?php
            $id     = mysqli_real_escape_string($conn, $_GET['idjadwal']);
            $query  = mysqli_query($conn, "select s.*, ht.name from schedules s left join hiking_trails ht on s.hiking_trail_id = ht.id where s.id = '$id'");
            $result = mysqli_fetch_object($query);

            //proses simpan data pendaki ke dalam session
            if(isset($_POST['submit'])){
                $niks       = $_POST['niks'];
                $names      = $_POST['names'];
                $phones     = $_POST['phones'];
                $status     = $_POST['status'];

                $cek_kuota = mysqli_fetch_object(mysqli_query($conn, "select * from schedules where id = $id"));
                $sisa_kuota = $cek_kuota->quota;

                $total_pendakai = count($niks);

                if($total_pendakai > $sisa_kuota){
                    set_notif("error", "Kuota tidak cukup");
                    header("location: data-pendaki.php?idjadwal=$id");
                    exit;
                }

                $_SESSION['schedule_id'] = $result->id;
                $_SESSION['start_date'] = $result->start_date;
                $_SESSION['end_date'] = $result->end_date;
                $_SESSION['ticket_price'] = $result->ticket_price;
                $_SESSION['trail_name'] = $result->name;
                $_SESSION['total_amount'] = count($niks) * $result->ticket_price;
                $_SESSION['data-pendaki'] = [];

                foreach($niks as $i => $nik){
                    $_SESSION['data-pendaki'][] = [
                        "nik" => $nik,
                        "name" => $names[$i],
                        "phone" => $phones[$i],
                        "status" => $status[$i]
                    ];
                }

                header("location: checkout.php");
                exit;
            }
            
            // jika datanya ada, maka tampilkan form input data pendaki
            if($result):
        ?>

                <div class="form-pendaki">
                    <?php if($flashdata = get_notif()): ?>
                        <div class="alert alert-<?= $flashdata['type'] ?>">
                            <?= $flashdata['message'] ?>
                        </div>
                    <?php endif ?>
                    <form action="" method="POST">
                        <div id="data-pendaki">
                            <!-- jika user sudah isi data pendaki -->
                            <?php if(isset($_SESSION['data-pendaki'])): ?>
                                <?php foreach($_SESSION['data-pendaki'] as $v): ?>
                                    <div class="card">
                                        <div class="card-header">
                                            Data <?= ucfirst($v['status']) ?>
                                            <?php if($v['status'] != 'ketua'): ?>
                                                <button type="button" onclick="this.parentElement.parentElement.remove()">Hapus</button>
                                            <?php endif ?>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label class="form-label">NIK</label>
                                                <input type="text" name="niks[]" value="<?= $v['nik'] ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Nama</label>
                                                <input type="text" name="names[]" value="<?= $v['name'] ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">No. Hp</label>
                                                <input type="text" name="phones[]" value="<?= $v['phone'] ?>" required>
                                            </div>
                                            <input type="hidden" name="status[]" value="<?= $v['status'] ?>">

                                            <div style="text-align:right;">
                                                <button type="button" class="btn-green" onclick="addRow()">Tambah Anggota</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            <?php else: ?>
                            <!-- jika user belum isi data pendaki -->
                            <div class="card">
                                <div class="card-header">Data Ketua</div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="form-label">NIK</label>
                                        <input type="text" name="niks[]" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nama</label>
                                        <input type="text" name="names[]" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">No. Hp</label>
                                        <input type="text" name="phones[]" required>
                                    </div>
                                    <input type="hidden" name="status[]" value="ketua">

                                    <div style="text-align:right;">
                                        <button type="button" class="btn-green" onclick="addRow()">Tambah Anggota</button>
                                    </div>
                                </div>
                            </div>
                            <?php endif ?>
                        </div>

                        <button type="submit" name="submit" class="btn-primary">Simpan dan Lanjut</button>
                    </form>

                </div>

        <?php else: ?>
            <div class="alert-error">Jadwal belum tersedia</div>
        <?php endif ?>
    </div>

    <script>
        function addRow(){
            const dataPendaki = document.getElementById("data-pendaki")
            const html = `
                <div class="card">
                    <div class="card-header">Data Anggota <button type="button" onclick="this.parentElement.parentElement.remove()">Hapus</button></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" name="niks[]" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama</label>
                            <input type="text" name="names[]" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. Hp</label>
                            <input type="text" name="phones[]" required>
                        </div>
                        <input type="hidden" name="status[]" value="anggota">
                    </div>
                </div>
            `
            dataPendaki.insertAdjacentHTML("beforeend", html)
        }
    </script>
<?php require_once __DIR__ . "/layouts/footer.php" ?>
    