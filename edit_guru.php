<?php
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    set_message('ID guru tidak valid!', 'danger');
    redirect('guru.php');
}

// Ambil data guru yang akan diedit
$stmt = $pdo->prepare("SELECT * FROM guru WHERE id = ?");
$stmt->execute([$id]);
$guru = $stmt->fetch();

if (!$guru) {
    set_message('Data guru tidak ditemukan!', 'danger');
    redirect('guru.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = $_POST['nip'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $jabatan = $_POST['jabatan'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    
    try {
        $stmt = $pdo->prepare("UPDATE guru SET nip=?, nama_lengkap=?, jenis_kelamin=?, tanggal_lahir=?, alamat=?, mata_pelajaran=?, jabatan=?, email=?, telepon=? WHERE id=?");
        $stmt->execute([$nip, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $alamat, $mata_pelajaran, $jabatan, $email, $telepon, $id]);
        
        set_message("Data guru <strong>$nama_lengkap</strong> berhasil diperbarui!", 'success');
        redirect('guru.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Gagal memperbarui data: NIP <strong>$nip</strong> sudah terdaftar!";
        } else {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Data Guru</h1>
                <a href="guru.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Data Guru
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Guru</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label fw-semibold">NIP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nip" name="nip" value="<?php echo htmlspecialchars($guru['nip']); ?>" required>
                                <div class="form-text">Nomor Induk Pegawai (harus unik)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($guru['nama_lengkap']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="L" <?php echo $guru['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?php echo $guru['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $guru['tanggal_lahir']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($guru['alamat']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mata_pelajaran" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="mata_pelajaran" name="mata_pelajaran" required>
                                    <option value="Matematika" <?php echo $guru['mata_pelajaran'] == 'Matematika' ? 'selected' : ''; ?>>Matematika</option>
                                    <option value="Bahasa Indonesia" <?php echo $guru['mata_pelajaran'] == 'Bahasa Indonesia' ? 'selected' : ''; ?>>Bahasa Indonesia</option>
                                    <option value="Bahasa Inggris" <?php echo $guru['mata_pelajaran'] == 'Bahasa Inggris' ? 'selected' : ''; ?>>Bahasa Inggris</option>
                                    <option value="Fisika" <?php echo $guru['mata_pelajaran'] == 'Fisika' ? 'selected' : ''; ?>>Fisika</option>
                                    <option value="Kimia" <?php echo $guru['mata_pelajaran'] == 'Kimia' ? 'selected' : ''; ?>>Kimia</option>
                                    <option value="Biologi" <?php echo $guru['mata_pelajaran'] == 'Biologi' ? 'selected' : ''; ?>>Biologi</option>
                                    <option value="Ekonomi" <?php echo $guru['mata_pelajaran'] == 'Ekonomi' ? 'selected' : ''; ?>>Ekonomi</option>
                                    <option value="Geografi" <?php echo $guru['mata_pelajaran'] == 'Geografi' ? 'selected' : ''; ?>>Geografi</option>
                                    <option value="Sejarah" <?php echo $guru['mata_pelajaran'] == 'Sejarah' ? 'selected' : ''; ?>>Sejarah</option>
                                    <option value="Seni Budaya" <?php echo $guru['mata_pelajaran'] == 'Seni Budaya' ? 'selected' : ''; ?>>Seni Budaya</option>
                                    <option value="Pendidikan Jasmani" <?php echo $guru['mata_pelajaran'] == 'Pendidikan Jasmani' ? 'selected' : ''; ?>>Pendidikan Jasmani</option>
                                    <option value="PKn" <?php echo $guru['mata_pelajaran'] == 'PKn' ? 'selected' : ''; ?>>Pendidikan Kewarganegaraan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jabatan" class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jabatan" name="jabatan" required>
                                    <option value="Kepala Sekolah" <?php echo $guru['jabatan'] == 'Kepala Sekolah' ? 'selected' : ''; ?>>Kepala Sekolah</option>
                                    <option value="Wakil Kepala Sekolah" <?php echo $guru['jabatan'] == 'Wakil Kepala Sekolah' ? 'selected' : ''; ?>>Wakil Kepala Sekolah</option>
                                    <option value="Guru Senior" <?php echo $guru['jabatan'] == 'Guru Senior' ? 'selected' : ''; ?>>Guru Senior</option>
                                    <option value="Guru" <?php echo $guru['jabatan'] == 'Guru' ? 'selected' : ''; ?>>Guru</option>
                                    <option value="Guru Wali Kelas" <?php echo $guru['jabatan'] == 'Guru Wali Kelas' ? 'selected' : ''; ?>>Guru Wali Kelas</option>
                                    <option value="Guru BK" <?php echo $guru['jabatan'] == 'Guru BK' ? 'selected' : ''; ?>>Guru Bimbingan Konseling</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($guru['email']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telepon" class="form-label fw-semibold">Nomor Telepon/HP</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" value="<?php echo htmlspecialchars($guru['telepon']); ?>">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <a href="guru.php" class="btn btn-secondary me-2">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Data Guru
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
                            <p><strong>Dibuat:</strong> <?php echo date('d F Y H:i', strtotime($guru['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Set max date for birth date (min 25 years old untuk guru)
const today = new Date();
const maxDate = new Date(today.getFullYear() - 25, today.getMonth(), today.getDate());
document.getElementById('tanggal_lahir').max = maxDate.toISOString().split('T')[0];
</script>

<?php include 'footer.php'; ?>