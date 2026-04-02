<?php
include 'header.php';

// Ambil data guru dan mata pelajaran untuk dropdown
$guru_list = $pdo->query("SELECT id, nama_lengkap FROM guru ORDER BY nama_lengkap")->fetchAll();
$mapel_list = $pdo->query("SELECT id, nama FROM mata_pelajaran ORDER BY nama")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $mapel_id = $_POST['mapel_id'];
    $guru_id = $_POST['guru_id'];
    $kelas = $_POST['kelas'];
    $ruangan = $_POST['ruangan'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO jadwal (hari, jam_mulai, jam_selesai, mapel_id, guru_id, kelas, ruangan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$hari, $jam_mulai, $jam_selesai, $mapel_id, $guru_id, $kelas, $ruangan]);
        
        set_message("Jadwal pelajaran berhasil ditambahkan!", 'success');
        redirect('jadwal.php');
    } catch (PDOException $e) {
        $error = "Gagal menambahkan jadwal: " . $e->getMessage();
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Tambah Jadwal Pelajaran</h1>
                <a href="jadwal.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Jadwal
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Jadwal</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hari" class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                                <select class="form-select" id="hari" name="hari" required>
                                    <option value="">Pilih Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" id="kelas" name="kelas" required>
                                    <option value="">Pilih Kelas</option>
                                    <option value="X IPA">X IPA</option>
                                    <option value="X IPS">X IPS</option>
                                    <option value="XI IPA">XI IPA</option>
                                    <option value="XI IPS">XI IPS</option>
                                    <option value="XII IPA">XII IPA</option>
                                    <option value="XII IPS">XII IPS</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="mapel_id" name="mapel_id" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <?php foreach ($mapel_list as $mapel): ?>
                                        <option value="<?php echo $mapel['id']; ?>"><?php echo htmlspecialchars($mapel['nama']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="guru_id" class="form-label fw-semibold">Guru Pengajar <span class="text-danger">*</span></label>
                                <select class="form-select" id="guru_id" name="guru_id" required>
                                    <option value="">Pilih Guru</option>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <option value="<?php echo $guru['id']; ?>"><?php echo htmlspecialchars($guru['nama_lengkap']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="ruangan" class="form-label fw-semibold">Ruangan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ruangan" name="ruangan" placeholder="Contoh: LAB-01, R-201" required>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-clockwise"></i> Reset Form
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>