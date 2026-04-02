<?php
include 'header.php';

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
        $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama_lengkap, jenis_kelamin, tanggal_lahir, alamat, kelas, jurusan, email, telepon) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nis, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $alamat, $kelas, $jurusan, $email, $telepon]);
        
        set_message("Data siswa <strong>$nama_lengkap</strong> berhasil ditambahkan!", 'success');
        redirect('siswa.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Gagal menambahkan data: NIS <strong>$nis</strong> sudah terdaftar!";
        } else {
            $error = "Gagal menambahkan data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Tambah Data Siswa Baru</h1>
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Siswa</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nis" class="form-label fw-semibold">NIS <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nis" name="nis" placeholder="Masukkan NIS siswa" required>
                                <div class="form-text">Nomor Induk Siswa (harus unik)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap siswa" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap siswa" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" id="kelas" name="kelas" required>
                                    <option value="">Pilih Kelas</option>
                                    <option value="X">X (Sepuluh)</option>
                                    <option value="XI">XI (Sebelas)</option>
                                    <option value="XII">XII (Dua Belas)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jurusan" class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jurusan" name="jurusan" required>
                                    <option value="">Pilih Jurusan</option>
                                    <option value="IPA">Ilmu Pengetahuan Alam (IPA)</option>
                                    <option value="IPS">Ilmu Pengetahuan Sosial (IPS)</option>
                                    <option value="Bahasa">Bahasa dan Budaya</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telepon" class="form-label fw-semibold">Nomor Telepon/HP</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-clockwise"></i> Reset Form
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Format NIS:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check text-success"></i> Tahun + Nomor Urut</li>
                                <li><i class="bi bi-check text-success"></i> Contoh: 2023001, 2023002</li>
                                <li><i class="bi bi-check text-success"></i> Harus unik (tidak boleh duplikat)</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Ketentuan:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-asterisk text-danger small"></i> Field bertanda (*) wajib diisi</li>
                                <li><i class="bi bi-check text-success"></i> Data akan tersimpan secara permanen</li>
                                <li><i class="bi bi-check text-success"></i> Dapat diedit kapan saja</li>
                            </ul>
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