<?php
    if(!isset($_GET['id'])){
        header("location: jalur-pendakian.php");
        exit;
    }
    include __DIR__ . "/layouts/header.php";

    $id = $_GET['id'];
    $sql_select = "select * from hiking_trails where id = $id";
    $exec_sql_select = mysqli_query($conn, $sql_select);
    $result = mysqli_fetch_object($exec_sql_select);

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $name           = $_POST['name'];
        $description    = $_POST['description'];

        if($_FILES['photo']['error'] <> 4){
            
            $upload_dir = __DIR__ . "/../uploads/trails/";
            $file_name = basename($_FILES['photo']['name']);
            $tmp_name = $_FILES['photo']['tmp_name'];

            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_name = 'Jalur_' . time() . '.' . $ext;
            $destination = $upload_dir . $new_name;

            if(move_uploaded_file($tmp_name, $destination)){
                $sql = "update hiking_trails set name = '$name', description = '$description', photo = '$new_name' where id = $id";
                $exec_sql = mysqli_query($conn, $sql);

                if($exec_sql){

                    if(file_exists(__DIR__ . "/../uploads/trails/" . $_POST['current_photo'])){
                        unlink(__DIR__ . "/../uploads/trails/" . $_POST['current_photo']);
                    }
                    set_notif("success", "Data berhasil diubah");
                    header("location: edit-jalur.php?id=$id");
                    exit;
                } else {
                    set_notif("error", "Data gagal diubah");
                }
                
            } else {
                set_notif("error", "Data gagal diubah");
            }

        } else {
            $sql = "update hiking_trails set name = '$name', description = '$description' where id = $id";
            $exec_sql = mysqli_query($conn, $sql);

            if($exec_sql){
                set_notif("success", "Data berhasil diubah");
                header("location: edit-jalur.php?id=$id");
                exit;
            } else {
                set_notif("error", "Data gagal diubah");
            }
        }
    }

?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Edit Jalur Pendakian</h1>
        </div>
        <?php if($result): ?>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="current_photo" value="<?= $result->photo ?>">
                    <div class="form-group">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="<?= $result->name ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="summernote"><?= $result->description ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto</label>
                        <div>
                            <img src="<?= base_url('uploads/trails/' . $result->photo) ?>" width="200" />
                        </div>
                        <input type="file" name="photo">
                    </div>
                    <a href="jalur-pendakian.php" class="btn-light">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-error">Data tidak ditemukan.</div>
        <?php endif ?>
    </div>

    <script>
      $('#summernote').summernote({
        placeholder: 'Tulis deskripsi di sini',
        tabsize: 2,
        height: 120,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
      });
    </script>
<?php include __DIR__ . "/layouts/footer.php" ?>