<?php
    include __DIR__ . "/layouts/header.php";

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
                $sql = "insert into hiking_trails (name, description, photo) values ('$name', '$description', '$new_name')";
                $exec_sql = mysqli_query($conn, $sql);

                if($exec_sql){
                    set_notif("success", "Data berhasil disimpan");
                } else {
                    set_notif("error", "Data gagal disimpan");
                }
                
            } else {
                set_notif("error", "Data gagal disimpan");
            }

        } else {
            set_notif("error", "Harap pilih file");
        }
    }

?>
    <!-- bagian content -->
    <div class="content">
        <div class="content-header">
            <h1>Tambah Jalur Pendakian</h1>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="summernote"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto</label>
                        <input type="file" name="photo" required>
                    </div>
                    <a href="jalur-pendakian.php" class="btn-light">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan</button>
                </form>
            </div>
        </div>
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