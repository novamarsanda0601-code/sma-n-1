<?php
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama_lengkap = $_POST['nama_lengkap'];
        $email = $_POST['email'];
        
        try {
            $stmt = $pdo->prepare("UPDATE admin SET nama_lengkap = ?, email = ? WHERE id = ?");
            $stmt->execute([$nama_lengkap, $email, $_SESSION['admin_id']]);
            $_SESSION['admin_name'] = $nama_lengkap;
            set_message("Profil berhasil diperbarui!", 'success');
        } catch (PDOException $e) {
            set_message("Gagal memperbarui profil: " . $e->getMessage(), 'danger');
        }
    }
    
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($new_password !== $confirm_password) {
            set_message("Password baru tidak cocok!", 'danger');
        } else {
            $stmt = $pdo->prepare("SELECT password FROM admin WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();
            
            if (password_verify($current_password, $admin['password'])) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['admin_id']]);
                set_message("Password berhasil diubah!", 'success');
            } else {
                set_message("Password saat ini salah!", 'danger');
            }
        }
    }
}

// Ambil data admin
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Pengaturan Sistem</h1>
            </div>

            <?php echo get_message(); ?>

            <div class="row">
                <div class="col-lg-6">
                    <!-- Profil Settings -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-person-gear"></i> Pengaturan Profil</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($admin['username']); ?>" readonly>
                                    <div class="form-text">Username tidak dapat diubah</div>
                                </div>
                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($admin['nama_lengkap']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>">
                                </div>
                                <button type="submit" name="update_profile" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Profil
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Password Settings -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-shield-lock"></i> Ubah Password</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                                    <div class="form-text">Minimal 8 karakter</div>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                                <button type="submit" name="change_password" class="btn btn-primary">
                                    <i class="bi bi-key"></i> Ubah Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <!-- System Settings -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-gear"></i> Pengaturan Sistem</h6>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Nama Sekolah</label>
                                    <input type="text" class="form-control" value="SMA Negeri 1 Maju Jaya">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat Sekolah</label>
                                    <textarea class="form-control" rows="3">Jl. Pendidikan No. 123, Kota Maju Jaya</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telepon</label>
                                    <input type="text" class="form-control" value="(021) 1234567">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Sekolah</label>
                                    <input type="email" class="form-control" value="info@sman1majujaya.sch.id">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Simpan Pengaturan
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Backup & Maintenance -->
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-database"></i> Backup & Pemeliharaan</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="backup_database.php" class="btn btn-success">
                                    <i class="bi bi-download"></i> Backup Database
                                </a>
                                <a href="optimize_database.php" class="btn btn-warning">
                                    <i class="bi bi-tools"></i> Optimasi Database
                                </a>
                                <a href="clear_cache.php" class="btn btn-info">
                                    <i class="bi bi-arrow-clockwise"></i> Bersihkan Cache
                                </a>
                            </div>
                            
                            <hr>
                            
                            <div class="system-info">
                                <h6>Informasi Sistem:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>PHP Version:</strong> <?php echo phpversion(); ?></li>
                                    <li><strong>Database:</strong> MySQL</li>
                                    <li><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></li>
                                    <li><strong>Last Backup:</strong> <?php echo date('d M Y H:i'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card shadow border-danger mt-4">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-exclamation-triangle"></i> Zona Berbahaya</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Tindakan berikut dapat menyebabkan kehilangan data permanen. Harap berhati-hati!</p>
                    <div class="d-grid gap-2 d-md-flex">
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#resetModal">
                            <i class="bi bi-arrow-repeat"></i> Reset Data Uji Coba
                        </button>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#clearModal">
                            <i class="bi bi-trash"></i> Hapus Semua Data
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Reset Modal -->
<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Data Uji Coba</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mereset semua data uji coba? Tindakan ini tidak dapat dibatalkan.</p>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> Data yang direset: Siswa, Guru, Nilai, dan Jadwal.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="reset_data.php" class="btn btn-danger">Reset Data</a>
            </div>
        </div>
    </div>
</div>

<!-- Clear Modal -->
<div class="modal fade" id="clearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Semua Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-danger"><strong>PERINGATAN!</strong> Tindakan ini akan menghapus SEMUA data termasuk data master. Tindakan ini TIDAK DAPAT DIBATALKAN!</p>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i> Semua data akan dihapus permanen!
                </div>
                <div class="mb-3">
                    <label class="form-label">Ketik "HAPUS SEMUA" untuk konfirmasi:</label>
                    <input type="text" class="form-control" id="confirmDelete">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmClearBtn" disabled>Hapus Semua Data</button>
            </div>
        </div>
    </div>
</div>

<script>
// Konfirmasi hapus semua data
document.getElementById('confirmDelete').addEventListener('input', function() {
    const confirmBtn = document.getElementById('confirmClearBtn');
    confirmBtn.disabled = this.value !== 'HAPUS SEMUA';
});

document.getElementById('confirmClearBtn').addEventListener('click', function() {
    window.location.href = 'clear_all_data.php';
});
</script>

<?php include 'footer.php'; ?>