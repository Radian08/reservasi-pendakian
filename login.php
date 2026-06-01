<?php require_once __DIR__ . "/layouts/header.php" ?>

    <!-- page title -->
    <div class="page-title">
        <div class="page-title-content">
            <h1>Login</h1>
        </div>
    </div>

    <!-- content -->
     <div class="content">
        
        <div class="form-card">
            <div class="form-card-header">Login</div>
            <div class="form-card-body">
                <?php if($flashdata = get_notif()): ?>
                    <div class="alert alert-<?= $flashdata['type'] ?>">
                        <?= $flashdata['message'] ?>
                    </div>
                <?php endif ?>

                <form action="signin_process.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" name="signin" class="btn-primary">Login</button>
                </form>

                <small>Belum punya akun ? Registrasi <a href="registrasi.php">di sini</a></small>
            </div>
        </div>

     </div>

<?php require_once __DIR__ . "/layouts/footer.php" ?>
    