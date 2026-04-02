<?php
include 'header.php';

// Ambil data siswa untuk filter
$siswa_list = $pdo->query("SELECT id, nis, nama_lengkap, kelas FROM siswa ORDER BY nama_lengkap")->fetchAll();

// Proses filter
$selected_siswa = $_GET['siswa_id'] ?? '';
$selected_semester = $_GET['semester'] ?? '1';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cetak'])) {
    $siswa_id = $_POST['siswa_id'];
    $semester = $_POST['semester'];
    
    // Redirect ke halaman cetak dengan parameter
    header("Location: cetak_raport.php?siswa_id=$siswa_id&semester=$semester&cetak=true");
    exit;
}

// Jika parameter cetak=true, tampilkan versi cetak
$is_cetak = isset($_GET['cetak']) && $_GET['cetak'] == 'true';
?>

<?php if (!$is_cetak): ?>
<?php include 'sidebar.php'; ?>
<?php endif; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $is_cetak ? 'RAPORT SISWA' : 'Cetak Raport'; ?></h1>
                <?php if (!$is_cetak): ?>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="nilai.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Nilai
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <?php if (!$is_cetak): ?>
            <!-- Form Filter untuk Cetak Raport -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-printer"></i> Pilih Data untuk Cetak Raport</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="siswa_id" class="form-label fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                                <select class="form-select" id="siswa_id" name="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php foreach ($siswa_list as $siswa): ?>
                                        <option value="<?php echo $siswa['id']; ?>" <?php echo $selected_siswa == $siswa['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($siswa['nama_lengkap']); ?> (NIS: <?php echo htmlspecialchars($siswa['nis']); ?> - <?php echo htmlspecialchars($siswa['kelas']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="semester" class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                                <select class="form-select" id="semester" name="semester" required>
                                    <option value="1" <?php echo $selected_semester == '1' ? 'selected' : ''; ?>>1 (Ganjil)</option>
                                    <option value="2" <?php echo $selected_semester == '2' ? 'selected' : ''; ?>>2 (Genap)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <button type="submit" name="cetak" class="btn btn-success">
                                <i class="bi bi-printer"></i> Tampilkan Raport
                            </button>
                            <button type="button" class="btn btn-primary ms-2" onclick="printRaport()">
                                <i class="bi bi-file-pdf"></i> Export PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($selected_siswa && ($is_cetak || $_GET)): ?>
            <?php
            // Ambil data siswa
            $stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
            $stmt->execute([$selected_siswa]);
            $siswa = $stmt->fetch();

            if ($siswa):
            // Ambil data nilai siswa
            $stmt = $pdo->prepare("
                SELECT n.*, mp.nama as nama_mapel, mp.kategori 
                FROM nilai n 
                LEFT JOIN mata_pelajaran mp ON n.mapel_id = mp.id 
                WHERE n.siswa_id = ? AND n.semester = ?
                ORDER BY mp.kategori, mp.nama
            ");
            $stmt->execute([$selected_siswa, $selected_semester]);
            $nilai_siswa = $stmt->fetchAll();

            // Hitung statistik
            $total_mapel = count($nilai_siswa);
            $total_nilai = 0;
            $mapel_tuntas = 0;

            foreach ($nilai_siswa as $nilai) {
                $nilai_akhir = ($nilai['nilai_tugas'] * 0.3) + ($nilai['nilai_uts'] * 0.3) + ($nilai['nilai_uas'] * 0.4);
                $total_nilai += $nilai_akhir;
                if ($nilai_akhir >= 75) {
                    $mapel_tuntas++;
                }
            }

            $rata_rata = $total_mapel > 0 ? $total_nilai / $total_mapel : 0;
            $persentase_tuntas = $total_mapel > 0 ? ($mapel_tuntas / $total_mapel) * 100 : 0;
            ?>
            
            <!-- Tampilan Raport -->
            <div class="card shadow <?php echo $is_cetak ? 'border-dark' : ''; ?>" id="raport-container">
                <div class="card-header <?php echo $is_cetak ? 'bg-dark text-white' : 'bg-primary text-white'; ?> py-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="m-0 font-weight-bold"><i class="bi bi-award"></i> RAPORT SISWA</h4>
                            <h5 class="m-0">SMA NEGERI 1 MAJU JAYA</h5>
                            <small>Terakreditasi A - Tahun Pelajaran 2024/2025</small>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="border border-white rounded p-2 d-inline-block">
                                <small class="d-block">Semester</small>
                                <strong class="fs-4"><?php echo $selected_semester; ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Data Siswa -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">NIS</th>
                                    <td><?php echo htmlspecialchars($siswa['nis']); ?></td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td><strong><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td><?php echo htmlspecialchars($siswa['kelas']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Jurusan</th>
                                    <td><?php echo htmlspecialchars($siswa['jurusan']); ?></td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td><?php echo $siswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td><?php echo date('d F Y', strtotime($siswa['tanggal_lahir'])); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Nilai Mata Pelajaran -->
                    <h5 class="border-bottom pb-2 mb-3"><i class="bi bi-journal-text"></i> NILAI MATA PELAJARAN</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="35%">Mata Pelajaran</th>
                                    <th width="15%">Nilai Tugas</th>
                                    <th width="15%">Nilai UTS</th>
                                    <th width="15%">Nilai UAS</th>
                                    <th width="15%">Nilai Akhir</th>
                                    <th width="10%">Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $kategori_sekarang = '';
                                foreach ($nilai_siswa as $nilai): 
                                    $nilai_akhir = ($nilai['nilai_tugas'] * 0.3) + ($nilai['nilai_uts'] * 0.3) + ($nilai['nilai_uas'] * 0.4);
                                    $grade = get_grade($nilai_akhir);
                                    $grade_color = get_grade_color($grade);
                                    
                                    // Tampilkan header kategori jika berubah
                                    if ($kategori_sekarang != $nilai['kategori']) {
                                        $kategori_sekarang = $nilai['kategori'];
                                        echo '<tr class="table-info">';
                                        echo '<td colspan="7"><strong>' . strtoupper($nilai['kategori']) . '</strong></td>';
                                        echo '</tr>';
                                    }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($nilai['nama_mapel']); ?></td>
                                    <td class="text-center"><?php echo $nilai['nilai_tugas']; ?></td>
                                    <td class="text-center"><?php echo $nilai['nilai_uts']; ?></td>
                                    <td class="text-center"><?php echo $nilai['nilai_uas']; ?></td>
                                    <td class="text-center fw-bold"><?php echo number_format($nilai_akhir, 2); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?php echo $grade_color; ?>"><?php echo $grade; ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Ringkasan Nilai -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h6>Rata-rata Nilai</h6>
                                    <h2><?php echo number_format($rata_rata, 2); ?></h2>
                                    <small>Grade: <?php echo get_grade($rata_rata); ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h6>Mata Pelajaran</h6>
                                    <h2><?php echo $total_mapel; ?></h2>
                                    <small>Total Mapel</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h6>Ketuntasan</h6>
                                    <h2><?php echo number_format($persentase_tuntas, 1); ?>%</h2>
                                    <small><?php echo $mapel_tuntas; ?> dari <?php echo $total_mapel; ?> mapel tuntas</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Wali Kelas -->
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <div class="card border-warning">
                                <div class="card-header bg-warning">
                                    <h6 class="m-0 font-weight-bold"><i class="bi bi-pencil"></i> CATATAN WALI KELAS</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2"><?php echo get_catatan_wali_kelas($rata_rata, $persentase_tuntas); ?></p>
                                    <div class="mt-4 pt-3 border-top">
                                        <div class="text-center">
                                            <div class="mb-3" style="border-bottom: 1px solid #ccc; width: 200px; display: inline-block;"></div>
                                            <p class="mb-0"><strong>Wali Kelas</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="m-0 font-weight-bold"><i class="bi bi-check-circle"></i> LEGENDA NILAI</h6>
                                </div>
                                <div class="card-body">
                                    <small class="d-block mb-1"><span class="badge bg-success">A</span> 85-100 (Sangat Baik)</small>
                                    <small class="d-block mb-1"><span class="badge bg-primary">B</span> 75-84 (Baik)</small>
                                    <small class="d-block mb-1"><span class="badge bg-info">C</span> 65-74 (Cukup)</small>
                                    <small class="d-block mb-1"><span class="badge bg-warning">D</span> 55-64 (Kurang)</small>
                                    <small class="d-block"><span class="badge bg-danger">E</span> 0-54 (Sangat Kurang)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tanda Tangan -->
                    <div class="row mt-5">
                        <div class="col-md-4 text-center">
                            <div class="mb-3" style="border-bottom: 1px solid #ccc; width: 200px; display: inline-block;"></div>
                            <p class="mb-0"><strong>Orang Tua/Wali</strong></p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="mb-3" style="border-bottom: 1px solid #ccc; width: 200px; display: inline-block;"></div>
                            <p class="mb-0"><strong>Wali Kelas</strong></p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="mb-3" style="border-bottom: 1px solid #ccc; width: 200px; display: inline-block;"></div>
                            <p class="mb-0"><strong>Kepala Sekolah</strong></p>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer text-muted text-center">
                    <small>Dicetak pada: <?php echo date('d F Y H:i'); ?> | SMA Negeri 1 Maju Jaya - Jl. Pendidikan No. 123, Kota Maju Jaya</small>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <?php if (!$is_cetak): ?>
            <div class="d-grid gap-2 d-md-flex justify-content-center mt-4">
                <button type="button" class="btn btn-success btn-lg" onclick="printRaport()">
                    <i class="bi bi-printer"></i> Cetak Raport
                </button>
                <button type="button" class="btn btn-primary btn-lg ms-2" onclick="exportPDF()">
                    <i class="bi bi-file-pdf"></i> Export PDF
                </button>
                <a href="cetak_raport.php" class="btn btn-secondary btn-lg ms-2">
                    <i class="bi bi-arrow-repeat"></i> Pilih Siswa Lain
                </a>
            </div>
            <?php else: ?>
            <div class="text-center mt-4">
                <button type="button" class="btn btn-success" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak Sekarang
                </button>
                <a href="cetak_raport.php" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <?php endif; ?>

            <?php else: ?>
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle"></i> Data siswa tidak ditemukan.
                </div>
            <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
function printRaport() {
    // Redirect ke versi cetak
    const siswa_id = document.getElementById('siswa_id')?.value || '<?php echo $selected_siswa; ?>';
    const semester = document.getElementById('semester')?.value || '<?php echo $selected_semester; ?>';
    
    if (!siswa_id) {
        alert('Pilih siswa terlebih dahulu!');
        return;
    }
    
    window.open(`cetak_raport.php?siswa_id=${siswa_id}&semester=${semester}&cetak=true`, '_blank');
}

function exportPDF() {
    // Simulasi export PDF
    const toast = document.createElement('div');
    toast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="bi bi-info-circle"></i> <strong>Export PDF Sedang Diproses...</strong>
        <br>Raport akan segera diunduh.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
        
        const successToast = document.createElement('div');
        successToast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        successToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        successToast.innerHTML = `
            <i class="bi bi-check-circle"></i> <strong>Export Berhasil!</strong>
            <br>File raport telah berhasil diunduh.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(successToast);
        
        setTimeout(() => {
            successToast.remove();
        }, 5000);
        
    }, 2000);
}

// Auto print jika dalam mode cetak
<?php if ($is_cetak): ?>
window.onload = function() {
    setTimeout(() => {
        window.print();
    }, 1000);
};
<?php endif; ?>
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #raport-container, #raport-container * {
        visibility: visible;
    }
    #raport-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none !important;
        box-shadow: none !important;
    }
    .btn, .d-print-none {
        display: none !important;
    }
}
</style>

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

// Fungsi untuk catatan wali kelas
function get_catatan_wali_kelas($rata_rata, $persentase_tuntas) {
    if ($rata_rata >= 85 && $persentase_tuntas >= 90) {
        return "Ananda menunjukkan prestasi yang sangat baik. Pertahankan semangat belajar dan terus berinovasi dalam mengembangkan potensi diri. Sangat membanggakan!";
    } elseif ($rata_rata >= 75 && $persentase_tuntas >= 80) {
        return "Ananda memiliki prestasi yang baik. Tingkatkan lagi kedisiplinan dan konsistensi dalam belajar untuk mencapai hasil yang lebih optimal.";
    } elseif ($rata_rata >= 65 && $persentase_tuntas >= 70) {
        return "Perlu peningkatan dalam beberapa mata pelajaran. Manfaatkan waktu belajar dengan lebih efektif dan jangan ragu bertanya kepada guru.";
    } else {
        return "Perlu perhatian khusus dan bimbingan lebih intensif. Orang tua diharapkan dapat bekerjasama dengan sekolah untuk meningkatkan prestasi belajar.";
    }
}
?>

<?php if (!$is_cetak): ?>
<?php include 'footer.php'; ?>
<?php endif; ?>