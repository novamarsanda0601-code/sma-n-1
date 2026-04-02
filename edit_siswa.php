<?php
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    set_message('ID siswa tidak valid!', 'danger');
    redirect('siswa.php');
}

// Ambil data siswa yang akan diedit
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    set_message('Data siswa tidak ditemukan!', 'danger');
    redirect('siswa.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    
    try {
        $stmt = $pdo->prepare("UPDATE siswa SET nis=?, nama_lengkap=?, jenis_kelamin=?, tanggal_lahir=?, alamat=?, kelas=?, jurusan=?, email=?, telepon=? WHERE id=?");
        $stmt->execute([$nis, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $alamat, $kelas, $jurusan, $email, $telepon, $id]);
        
        set_message("Data siswa <strong>$nama_lengkap</strong> berhasil diperbarui!", 'success');
        redirect('siswa.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Gagal memperbarui data: NIS <strong>$nis</strong> sudah terdaftar!";
        } else {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Data Siswa</h1>
                <a href="siswa.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Data Siswa
                </a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Siswa</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nis" class="form-label fw-semibold">NIS <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nis" name="nis" value="<?php echo htmlspecialchars($siswa['nis']); ?>" required>
                                <div class="form-text">Nomor Induk Siswa (harus unik)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="L" <?php echo $siswa['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?php echo $siswa['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $siswa['tanggal_lahir']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" id="kelas" name="kelas" required>
                                    <option value="X" <?php echo $siswa['kelas'] == 'X' ? 'selected' : ''; ?>>X (Sepuluh)</option>
                                    <option value="XI" <?php echo $siswa['kelas'] == 'XI' ? 'selected' : ''; ?>>XI (Sebelas)</option>
                                    <option value="XII" <?php echo $siswa['kelas'] == 'XII' ? 'selected' : ''; ?>>XII (Dua Belas)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jurusan" class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jurusan" name="jurusan" required>
                                    <option value="IPA" <?php echo $siswa['jurusan'] == 'IPA' ? 'selected' : ''; ?>>Ilmu Pengetahuan Alam (IPA)</option>
                                    <option value="IPS" <?php echo $siswa['jurusan'] == 'IPS' ? 'selected' : ''; ?>>Ilmu Pengetahuan Sosial (IPS)</option>
                                    <option value="Bahasa" <?php echo $siswa['jurusan'] == 'Bahasa' ? 'selected' : ''; ?>>Bahasa dan Budaya</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($siswa['email']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telepon" class="form-label fw-semibold">Nomor Telepon/HP</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" value="<?php echo htmlspecialchars($siswa['telepon']); ?>">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <a href="siswa.php" class="btn btn-secondary me-2">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-header py-3 bg-warning">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="bi bi-clock-history"></i> Informasi Update</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Dibuat:</strong> <?php echo date('d F Y H:i', strtotime($siswa['created_at'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Terakhir Update:</strong> <?php echo date('d F Y H:i', strtotime($siswa['updated_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Set max date for birth date (min 13 years old)
const today = new Date();
const maxDate = new Date(today.getFullYear() - 13, today.getMonth(), today.getDate());
document.getElementById('tanggal_lahir').max = maxDate.toISOString().split('T')[0];
</script>

<?php include 'footer.php'; ?>