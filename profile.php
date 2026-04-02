<?php
include 'header.php';

$admin_id = $_SESSION['admin_id'];
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Profil Saya</h1>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>

            <?php echo get_message(); ?>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="bi bi-person-fill text-white fs-1"></i>
                            </div>
                            <h4 class="card-title"><?php echo htmlspecialchars($admin['nama_lengkap']); ?></h4>
                            <p class="card-text text-muted">Administrator</p>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit Profil
                                </button>
                                <button class="btn btn-outline-secondary">
                                    <i class="bi bi-key"></i> Ganti Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><i class="bi bi-info-circle"></i> Informasi Profil</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-3 fw-semibold">Username:</div>
                                <div class="col-sm-9"><?php echo htmlspecialchars($admin['username']); ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3 fw-semibold">Nama Lengkap:</div>
                                <div class="col-sm-9"><?php echo htmlspecialchars($admin['nama_lengkap']); ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3 fw-semibold">Status:</div>
                                <div class="col-sm-9">
                                    <span class="badge bg-success">Aktif</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3 fw-semibold">Bergabung:</div>
                                <div class="col-sm-9"><?php echo date('d F Y', strtotime($admin['created_at'])); ?></div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3 fw-semibold">Terakhir Login:</div>
                                <div class="col-sm-9"><?php echo date('d F Y H:i'); ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><i class="bi bi-shield-check"></i> Keamanan Akun</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                <strong>Peringatan Keamanan:</strong> Pastikan password Anda kuat dan tidak dibagikan kepada siapapun.
                            </div>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success"></i> Gunakan kombinasi huruf, angka, dan simbol</li>
                                <li><i class="bi bi-check-circle text-success"></i> Minimal 8 karakter</li>
                                <li><i class="bi bi-check-circle text-success"></i> Ganti password secara berkala</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>