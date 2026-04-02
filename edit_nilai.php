<?php
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    set_message('ID nilai tidak valid!', 'danger');
    redirect('nilai.php');
}

// Ambil data nilai yang akan diedit
$stmt = $pdo->prepare("
    SELECT n.*, s.nama_lengkap as nama_siswa, s.kelas, mp.nama as nama_mapel 
    FROM nilai n 
    LEFT JOIN siswa s ON n.siswa_id = s.id 
    LEFT JOIN mata_pelajaran mp ON n.mapel_id = mp.id 
    WHERE n.id = ?
");
$stmt->execute([$id]);
$nilai = $stmt->fetch();

if (!$nilai) {
    set_message('Data nilai tidak ditemukan!', 'danger');
    redirect('nilai.php');
}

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
        $stmt = $pdo->prepare("UPDATE nilai SET siswa_id=?, mapel_id=?, semester=?, nilai_tugas=?, nilai_uts=?, nilai_uas=? WHERE id=?");
        $stmt->execute([$siswa_id, $mapel_id, $semester, $nilai_tugas, $nilai_uts, $nilai_uas, $id]);
        
        set_message("Nilai berhasil diperbarui!", 'success');
        redirect('nilai.php');
    } catch (PDOException $e) {
        $error = "Gagal memperbarui nilai: " . $e->getMessage();
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Nilai Siswa</h1>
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Nilai</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="siswa_id" class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
                                <select class="form-select" id="siswa_id" name="siswa_id" required>
                                    <?php foreach ($siswa_list as $siswa): ?>
                                        <option value="<?php echo $siswa['id']; ?>" <?php echo $nilai['siswa_id'] == $siswa['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($siswa['nama_lengkap']); ?> (NIS: <?php echo htmlspecialchars($siswa['nis']); ?> - <?php echo htmlspecialchars($siswa['kelas']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="mapel_id" name="mapel_id" required>
                                    <?php foreach ($mapel_list as $mapel): ?>
                                        <option value="<?php echo $mapel['id']; ?>" <?php echo $nilai['mapel_id'] == $mapel['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($mapel['nama']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="semester" class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                                <select class="form-select" id="semester" name="semester" required>
                                    <option value="1" <?php echo $nilai['semester'] == '1' ? 'selected' : ''; ?>>1 (Ganjil)</option>
                                    <option value="2" <?php echo $nilai['semester'] == '2' ? 'selected' : ''; ?>>2 (Genap)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="nilai_tugas" class="form-label fw-semibold">Nilai Tugas <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_tugas" name="nilai_tugas" value="<?php echo $nilai['nilai_tugas']; ?>" min="0" max="100" step="0.1" required>
                                <div class="form-text">Bobot: 30%</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="nilai_uts" class="form-label fw-semibold">Nilai UTS <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_uts" name="nilai_uts" value="<?php echo $nilai['nilai_uts']; ?>" min="0" max="100" step="0.1" required>
                                <div class="form-text">Bobot: 30%</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="nilai_uas" class="form-label fw-semibold">Nilai UAS <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_uas" name="nilai_uas" value="<?php echo $nilai['nilai_uas']; ?>" min="0" max="100" step="0.1" required>
                                <div class="form-text">Bobot: 40%</div>
                            </div>
                        </div>
                        
                        <!-- Preview Nilai Akhir -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Preview Nilai Akhir:</h6>
                                <?php
                                $nilai_akhir = ($nilai['nilai_tugas'] * 0.3) + ($nilai['nilai_uts'] * 0.3) + ($nilai['nilai_uas'] * 0.4);
                                $grade = get_grade($nilai_akhir);
                                $grade_color = get_grade_color($grade);
                                ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Nilai Akhir:</strong> <span class="fw-bold"><?php echo number_format($nilai_akhir, 2); ?></span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Grade:</strong> <span class="badge <?php echo $grade_color; ?>"><?php echo $grade; ?></span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Status:</strong> 
                                        <span class="<?php echo $nilai_akhir >= 75 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $nilai_akhir >= 75 ? 'Lulus' : 'Tidak Lulus'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <a href="nilai.php" class="btn btn-secondary me-2">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Nilai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php 
// Fungsi untuk menentukan grade
function get_grade($nilai) {
    if ($nilai >= 85) return 'A';
    if ($nilai >= 75) return 'B';
    if ($nilai >= 65) return 'C';
    if ($nilai >= 55) return 'D';
    return 'E';
}

// Fungsi untuk menentukan warna grade
function get_grade_color($grade) {
    switch ($grade) {
        case 'A': return 'bg-success';
        case 'B': return 'bg-primary';
        case 'C': return 'bg-info';
        case 'D': return 'bg-warning';
        case 'E': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>

<?php include 'footer.php'; ?>