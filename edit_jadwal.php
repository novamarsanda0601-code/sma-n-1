<?php
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    set_message('ID jadwal tidak valid!', 'danger');
    redirect('jadwal.php');
}

// Ambil data jadwal yang akan diedit
$stmt = $pdo->prepare("SELECT * FROM jadwal WHERE id = ?");
$stmt->execute([$id]);
$jadwal = $stmt->fetch();

if (!$jadwal) {
    set_message('Data jadwal tidak ditemukan!', 'danger');
    redirect('jadwal.php');
}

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
        $stmt = $pdo->prepare("UPDATE jadwal SET hari=?, jam_mulai=?, jam_selesai=?, mapel_id=?, guru_id=?, kelas=?, ruangan=? WHERE id=?");
        $stmt->execute([$hari, $jam_mulai, $jam_selesai, $mapel_id, $guru_id, $kelas, $ruangan, $id]);
        
        set_message("Jadwal pelajaran berhasil diperbarui!", 'success');
        redirect('jadwal.php');
    } catch (PDOException $e) {
        $error = "Gagal memperbarui jadwal: " . $e->getMessage();
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Jadwal Pelajaran</h1>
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Jadwal</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hari" class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                                <select class="form-select" id="hari" name="hari" required>
                                    <option value="Senin" <?php echo $jadwal['hari'] == 'Senin' ? 'selected' : ''; ?>>Senin</option>
                                    <option value="Selasa" <?php echo $jadwal['hari'] == 'Selasa' ? 'selected' : ''; ?>>Selasa</option>
                                    <option value="Rabu" <?php echo $jadwal['hari'] == 'Rabu' ? 'selected' : ''; ?>>Rabu</option>
                                    <option value="Kamis" <?php echo $jadwal['hari'] == 'Kamis' ? 'selected' : ''; ?>>Kamis</option>
                                    <option value="Jumat" <?php echo $jadwal['hari'] == 'Jumat' ? 'selected' : ''; ?>>Jumat</option>
                                    <option value="Sabtu" <?php echo $jadwal['hari'] == 'Sabtu' ? 'selected' : ''; ?>>Sabtu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" id="kelas" name="kelas" required>
                                    <option value="X IPA" <?php echo $jadwal['kelas'] == 'X IPA' ? 'selected' : ''; ?>>X IPA</option>
                                    <option value="X IPS" <?php echo $jadwal['kelas'] == 'X IPS' ? 'selected' : ''; ?>>X IPS</option>
                                    <option value="XI IPA" <?php echo $jadwal['kelas'] == 'XI IPA' ? 'selected' : ''; ?>>XI IPA</option>
                                    <option value="XI IPS" <?php echo $jadwal['kelas'] == 'XI IPS' ? 'selected' : ''; ?>>XI IPS</option>
                                    <option value="XII IPA" <?php echo $jadwal['kelas'] == 'XII IPA' ? 'selected' : ''; ?>>XII IPA</option>
                                    <option value="XII IPS" <?php echo $jadwal['kelas'] == 'XII IPS' ? 'selected' : ''; ?>>XII IPS</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="<?php echo date('H:i', strtotime($jadwal['jam_mulai'])); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="<?php echo date('H:i', strtotime($jadwal['jam_selesai'])); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="mapel_id" name="mapel_id" required>
                                    <?php foreach ($mapel_list as $mapel): ?>
                                        <option value="<?php echo $mapel['id']; ?>" <?php echo $jadwal['mapel_id'] == $mapel['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($mapel['nama']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="guru_id" class="form-label fw-semibold">Guru Pengajar <span class="text-danger">*</span></label>
                                <select class="form-select" id="guru_id" name="guru_id" required>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <option value="<?php echo $guru['id']; ?>" <?php echo $jadwal['guru_id'] == $guru['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($guru['nama_lengkap']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="ruangan" class="form-label fw-semibold">Ruangan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ruangan" name="ruangan" value="<?php echo htmlspecialchars($jadwal['ruangan']); ?>" required>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <a href="jadwal.php" class="btn btn-secondary me-2">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>