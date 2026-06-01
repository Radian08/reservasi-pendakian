<?php
    if(!isset($_GET['id'])){
        header("location: jadwal-pendakian.php");
        exit;
    }
    include __DIR__ . "/layouts/header.php";

    $list_jalur = "select * from hiking_trails";
    $exec_list_jalur = mysqli_query($conn, $list_jalur);

    $id = $_GET['id'];
    $sql_select = "select * from schedules where id = $id";
    $exec_sql_select = mysqli_query($conn, $sql_select);
    $result = mysqli_fetch_object($exec_sql_select);

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $hiking_trail_id = $_POST['hiking_trail_id'];
        $start_date      = $_POST['start_date'];
        $end_date        = $_POST['end_date'];
        $ticket_price    = $_POST['ticket_price'];
        $quota           = $_POST['quota'];

        $sql_update = "update schedules set hiking_trail_id = '$hiking_trail_id', start_date = '$start_date', end_date = '$end_date', ticket_price = '$ticket_price', quota = '$quota' where id = $id";

        $exec_sql_update = mysqli_query($conn, $sql_update);

        if($exec_sql_update){
            set_notif("success", "Data berhasil disimpan");
            header("location: edit-jadwal.php?id=$id");
            exit;
        } else {
            set_notif("error", "Data gagal disimpan");
        }
    }

?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Edit Jadwal Pendakian</h1>
        </div>
        <?php if($result): ?>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>
                <form action="" method="POST">
                    <div class="form-group">
                        <label class="form-label">Jalur Pendakian</label>
                        <select name="hiking_trail_id">
                            <option value="">Pilih</option>
                            <?php while($v = mysqli_fetch_array($exec_list_jalur)): ?>
                                <option value="<?= $v['id'] ?>" <?= $result->hiking_trail_id == $v['id'] ? 'selected':'' ?>><?= $v['name'] ?></option>
                            <?php endwhile ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="<?= $result->start_date ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="<?= $result->end_date ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Harga Tiket</label>
                        <input type="text" name="ticket_price" value="<?= $result->ticket_price ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota</label>
                        <input type="text" name="quota" value="<?= $result->quota ?>" required>
                    </div>
                    
                    <a href="jadwal-pendakian.php" class="btn-light">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-error">Data tidak ditemukan.</div>
        <?php endif ?>
    </div>
<?php include __DIR__ . "/layouts/footer.php" ?>