<?php
include 'header.php';

// Ambil data siswa dan mata pelajaran untuk dropdown
$siswa_list = $pdo->query("SELECT id, nis, nama_lengkap, kelas FROM siswa ORDER BY nama_lengkap")->fetchAll();
$mapel_list = $pdo->query("SELECT id, nama FROM mata_pelajaran ORDER BY nama")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $siswa_id = $_POST['siswa_id'];
    $mapel_id = $_POST['mapel_id'];
    $semester = $_POST['semester'];
    $nilai_tugas = $_POST['nilai_tugas'];
    $nilai_uts = $_POST['nilai_uts'];
    $nilai_uas = $_POST['nilai_uas'];
    
    try {
        // Cek apakah nilai sudah ada
        $stmt = $pdo->prepare("SELECT id FROM nilai WHERE siswa_id = ? AND mapel_id = ? AND semester = ?");
        $stmt->execute([$siswa_id, $mapel_id, $semester]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $error = "Nilai untuk siswa dan mata pelajaran ini pada semester yang sama sudah ada!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO nilai (siswa_id, mapel_id, semester, nilai_tugas, nilai_uts, nilai_uas) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$siswa_id, $mapel_id, $semester, $nilai_tugas, $nilai_uts, $nilai_uas]);
            
            set_message("Nilai berhasil ditambahkan!", 'success');
            redirect('nilai.php');
        }
    } catch (PDOException $e) {
        $error = "Gagal menambahkan nilai: " . $e->getMessage();
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Input Nilai Siswa</h1>
                <a href="nilai.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Nilai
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Input Nilai</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="siswa_id" class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
                                <select class="form-select" id="siswa_id" name="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php foreach ($siswa_list as $siswa): ?>
                                        <option value="<?php echo $siswa['id']; ?>">
                                            <?php echo htmlspecialchars($siswa['nama_lengkap']); ?> (NIS: <?php echo htmlspecialchars($siswa['nis']); ?> - <?php echo htmlspecialchars($siswa['kelas']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="mapel_id" name="mapel_id" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <?php foreach ($mapel_list as $mapel): ?>
                                        <option value="<?php echo $mapel['id']; ?>"><?php echo htmlspecialchars($mapel['nama']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="semester" class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                                <select class="form-select" id="semester" name="semester" required>
                                    <option value="">Pilih Semester</option>
                                    <option value="1">1 (Ganjil)</option>
                                    <option value="2">2 (Genap)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="nilai_tugas" class="form-label fw-semibold">Nilai Tugas <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_tugas" name="nilai_tugas" min="0" max="100" step="0.1" placeholder="0-100" required>
                                <div class="form-text">Bobot: 30%</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="nilai_uts" class="form-label fw-semibold">Nilai UTS <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_uts" name="nilai_uts" min="0" max="100" step="0.1" placeholder="0-100" required>
                                <div class="form-text">Bobot: 30%</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="nilai_uas" class="form-label fw-semibold">Nilai UAS <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_uas" name="nilai_uas" min="0" max="100" step="0.1" placeholder="0-100" required>
                                <div class="form-text">Bobot: 40%</div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-clockwise"></i> Reset Form
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Nilai
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-info-circle"></i> Informasi Penilaian</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Bobot Penilaian:</h6>
                            <ul class="list-unstyled">
                                <li><strong>Nilai Tugas:</strong> 30%</li>
                                <li><strong>Nilai UTS:</strong> 30%</li>
                                <li><strong>Nilai UAS:</strong> 40%</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Kriteria Kelulusan:</h6>
                            <ul class="list-unstyled">
                                <li><span class="badge bg-success">A</span> 85 - 100 (Sangat Baik)</li>
                                <li><span class="badge bg-primary">B</span> 75 - 84 (Baik)</li>
                                <li><span class="badge bg-info">C</span> 65 - 74 (Cukup)</li>
                                <li><span class="badge bg-warning">D</span> 55 - 64 (Kurang)</li>
                                <li><span class="badge bg-danger">E</span> 0 - 54 (Sangat Kurang)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>