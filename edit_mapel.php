<?php
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    set_message('ID mata pelajaran tidak valid!', 'danger');
    redirect('mapel.php');
}

// Ambil data mata pelajaran yang akan diedit
$stmt = $pdo->prepare("SELECT * FROM mata_pelajaran WHERE id = ?");
$stmt->execute([$id]);
$mapel = $stmt->fetch();

if (!$mapel) {
    set_message('Data mata pelajaran tidak ditemukan!', 'danger');
    redirect('mapel.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    
    try {
        $stmt = $pdo->prepare("UPDATE mata_pelajaran SET kode=?, nama=?, kategori=?, deskripsi=? WHERE id=?");
        $stmt->execute([$kode, $nama, $kategori, $deskripsi, $id]);
        
        set_message("Mata pelajaran <strong>$nama</strong> berhasil diperbarui!", 'success');
        redirect('mapel.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Gagal memperbarui data: Kode mapel <strong>$kode</strong> sudah terdaftar!";
        } else {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Mata Pelajaran</h1>
                <a href="mapel.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Mata Pelajaran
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Mata Pelajaran</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode" class="form-label fw-semibold">Kode Mapel <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode" name="kode" value="<?php echo htmlspecialchars($mapel['kode']); ?>" required maxlength="10">
                                <div class="form-text">Kode unik mata pelajaran (maksimal 10 karakter)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($mapel['nama']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="Umum" <?php echo $mapel['kategori'] == 'Umum' ? 'selected' : ''; ?>>Umum</option>
                                    <option value="IPA" <?php echo $mapel['kategori'] == 'IPA' ? 'selected' : ''; ?>>IPA</option>
                                    <option value="IPS" <?php echo $mapel['kategori'] == 'IPS' ? 'selected' : ''; ?>>IPS</option>
                                    <option value="Bahasa" <?php echo $mapel['kategori'] == 'Bahasa' ? 'selected' : ''; ?>>Bahasa</option>
                                    <option value="Peminatan" <?php echo $mapel['kategori'] == 'Peminatan' ? 'selected' : ''; ?>>Peminatan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($mapel['deskripsi']); ?></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <a href="mapel.php" class="btn btn-secondary me-2">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Mata Pelajaran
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
                            <p><strong>Dibuat:</strong> <?php echo date('d F Y H:i', strtotime($mapel['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>