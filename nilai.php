<?php
include 'header.php';

// Ambil data nilai dengan join ke tabel siswa dan mata pelajaran
$stmt = $pdo->query("
    SELECT n.*, s.nama_lengkap as nama_siswa, s.kelas, mp.nama as nama_mapel 
    FROM nilai n 
    LEFT JOIN siswa s ON n.siswa_id = s.id 
    LEFT JOIN mata_pelajaran mp ON n.mapel_id = mp.id 
    ORDER BY n.semester DESC, s.kelas, s.nama_lengkap
");
$nilai = $stmt->fetchAll();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Nilai Siswa</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="tambah_nilai.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Input Nilai
                    </a>
                    <a href="cetak_raport.php" class="btn btn-success ms-2">
                        <i class="bi bi-printer"></i> Cetak Raport
                    </a>
                </div>
            </div>

            <?php echo get_message(); ?>

            <!-- Filter -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Nilai</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Kelas</label>
                                <select name="kelas" class="form-select">
                                    <option value="">Semua Kelas</option>
                                    <option value="X">X</option>
                                    <option value="XI">XI</option>
                                    <option value="XII">XII</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Semester</label>
                                <select name="semester" class="form-select">
                                    <option value="">Semua Semester</option>
                                    <option value="1">1 (Ganjil)</option>
                                    <option value="2">2 (Genap)</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Mata Pelajaran</label>
                                <select name="mapel" class="form-select">
                                    <option value="">Semua Mapel</option>
                                    <option value="1">Matematika</option>
                                    <option value="2">Bahasa Indonesia</option>
                                    <option value="3">Bahasa Inggris</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-filter"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Nilai Siswa</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Semester</th>
                                    <th>Nilai Tugas</th>
                                    <th>Nilai UTS</th>
                                    <th>Nilai UAS</th>
                                    <th>Nilai Akhir</th>
                                    <th>Grade</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($nilai) > 0): ?>
                                    <?php foreach ($nilai as $index => $row): 
                                        $nilai_akhir = ($row['nilai_tugas'] * 0.3) + ($row['nilai_uts'] * 0.3) + ($row['nilai_uas'] * 0.4);
                                        $grade = get_grade($nilai_akhir);
                                    ?>
                                        <tr>
                                            <td class="text-center"><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                                            <td>
                                                <span class="badge bg-secondary"><?php echo $row['semester']; ?></span>
                                            </td>
                                            <td class="text-center"><?php echo $row['nilai_tugas']; ?></td>
                                            <td class="text-center"><?php echo $row['nilai_uts']; ?></td>
                                            <td class="text-center"><?php echo $row['nilai_uas']; ?></td>
                                            <td class="text-center fw-bold"><?php echo number_format($nilai_akhir, 2); ?></td>
                                            <td class="text-center">
                                                <span class="badge <?php echo get_grade_color($grade); ?>"><?php echo $grade; ?></span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="edit_nilai.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit Nilai">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="hapus_nilai.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Yakin ingin menghapus nilai ini?')" data-bs-toggle="tooltip" title="Hapus Nilai">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <i class="bi bi-clipboard-x display-1 text-muted d-block mb-3"></i>
                                            <h5 class="text-muted">Belum ada data nilai</h5>
                                            <p class="text-muted">Silakan input nilai siswa terlebih dahulu.</p>
                                            <a href="tambah_nilai.php" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Input Nilai Pertama
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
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