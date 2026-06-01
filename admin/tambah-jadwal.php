<?php
    include __DIR__ . "/layouts/header.php";

    $sql_select = "select * from hiking_trails";
    $exec_sql_select = mysqli_query($conn, $sql_select);

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $hiking_trail_id = $_POST['hiking_trail_id'];
        $start_date      = $_POST['start_date'];
        $end_date        = $_POST['end_date'];
        $ticket_price    = $_POST['ticket_price'];
        $quota           = $_POST['quota'];

        $sql = "insert into schedules (hiking_trail_id, start_date, end_date, ticket_price, quota) values ('$hiking_trail_id', '$start_date', '$end_date', '$ticket_price', '$quota')";
        $exec = mysqli_query($conn, $sql);

        if($exec){
            set_notif("success", "Data berhasil disimpan");
        } else {
            set_notif("error", "Data gagal disimpan");
        }
    }

?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Tambah Jadwal Pendakian</h1>
        </div>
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
                            <?php while($v = mysqli_fetch_array($exec_sql_select)): ?>
                                <option value="<?= $v['id'] ?>"><?= $v['name'] ?></option>
                            <?php endwhile ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="end_date" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Harga Tiket</label>
                        <input type="text" name="ticket_price" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota</label>
                        <input type="text" name="quota" required>
                    </div>
                    
                    <a href="jadwal-pendakian.php" class="btn-light">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
<?php include __DIR__ . "/layouts/footer.php" ?>