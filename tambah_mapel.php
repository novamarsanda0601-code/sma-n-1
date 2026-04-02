<?php
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO mata_pelajaran (kode, nama, kategori, deskripsi) VALUES (?, ?, ?, ?)");
        $stmt->execute([$kode, $nama, $kategori, $deskripsi]);
        
        set_message("Mata pelajaran <strong>$nama</strong> berhasil ditambahkan!", 'success');
        redirect('mapel.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Gagal menambahkan data: Kode mapel <strong>$kode</strong> sudah terdaftar!";
        } else {
            $error = "Gagal menambahkan data: " . $e->getMessage();
        }
    }
}
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Tambah Mata Pelajaran</h1>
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
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Mata Pelajaran</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode" class="form-label fw-semibold">Kode Mapel <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode" name="kode" placeholder="Contoh: MAT, BIN, FIS" required maxlength="10">
                                <div class="form-text">Kode unik mata pelajaran (maksimal 10 karakter)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama mata pelajaran" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Umum">Umum</option>
                                    <option value="IPA">IPA</option>
                                    <option value="IPS">IPS</option>
                                    <option value="Bahasa">Bahasa</option>
                                    <option value="Peminatan">Peminatan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang mata pelajaran"></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <button type="reset" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-clockwise"></i> Reset Form
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Mata Pelajaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-info-circle"></i> Panduan Kode Mapel</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Kode Standar:</h6>
                            <ul class="list-unstyled">
                                <li><strong>MAT</strong> - Matematika</li>
                                <li><strong>BIN</strong> - Bahasa Indonesia</li>
                                <li><strong>BIG</strong> - Bahasa Inggris</li>
                                <li><strong>FIS</strong> - Fisika</li>
                                <li><strong>KIM</strong> - Kimia</li>
                                <li><strong>BIO</strong> - Biologi</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Kode Lainnya:</h6>
                            <ul class="list-unstyled">
                                <li><strong>EKO</strong> - Ekonomi</li>
                                <li><strong>GEO</strong> - Geografi</li>
                                <li><strong>SEJ</strong> - Sejarah</li>
                                <li><strong>SEN</strong> - Seni Budaya</li>
                                <li><strong>PJOK</strong> - Penjaskes</li>
                                <li><strong>PKN</strong> - PPKn</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>