<?php
// Laporan Nilai Akademik
$semester = $_GET['semester'] ?? '1';
$tahun = $_GET['tahun'] ?? date('Y');

$stmt = $pdo->prepare("
    SELECT 
        s.kelas,
        s.jurusan,
        mp.nama as mata_pelajaran,
        COUNT(n.id) as total_nilai,
        AVG((n.nilai_tugas * 0.3) + (n.nilai_uts * 0.3) + (n.nilai_uas * 0.4)) as rata_rata,
        SUM((n.nilai_tugas * 0.3) + (n.nilai_uts * 0.3) + (n.nilai_uas * 0.4) >= 75) as lulus,
        SUM((n.nilai_tugas * 0.3) + (n.nilai_uts * 0.3) + (n.nilai_uas * 0.4) < 75) as tidak_lulus
    FROM nilai n
    JOIN siswa s ON n.siswa_id = s.id
    JOIN mata_pelajaran mp ON n.mapel_id = mp.id
    WHERE n.semester = ?
    GROUP BY s.kelas, s.jurusan, mp.nama
    ORDER BY s.kelas, s.jurusan, mp.nama
");
$stmt->execute([$semester]);
$data_nilai = $stmt->fetchAll();

// Statistik umum
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_nilai,
        AVG((nilai_tugas * 0.3) + (nilai_uts * 0.3) + (nilai_uas * 0.4)) as rata_rata_umum,
        SUM((nilai_tugas * 0.3) + (nilai_uts * 0.3) + (nilai_uas * 0.4) >= 75) as total_lulus,
        SUM((nilai_tugas * 0.3) + (nilai_uts * 0.3) + (nilai_uas * 0.4) < 75) as total_tidak_lulus
    FROM nilai 
    WHERE semester = ?
");
$stmt->execute([$semester]);
$stat_nilai = $stmt->fetch();

$persentase_lulus = $stat_nilai['total_nilai'] > 0 ? 
    round(($stat_nilai['total_lulus'] / $stat_nilai['total_nilai']) * 100, 1) : 0;
?>

<!-- Statistik Cepat -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="bi bi-clipboard-data fs-1 mb-2"></i>
                <h5>Total Nilai</h5>
                <h2><?php echo $stat_nilai['total_nilai']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="bi bi-graph-up fs-1 mb-2"></i>
                <h5>Rata-rata Nilai</h5>
                <h2><?php echo number_format($stat_nilai['rata_rata_umum'], 2); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="bi bi-check-circle fs-1 mb-2"></i>
                <h5>Siswa Lulus</h5>
                <h2><?php echo $stat_nilai['total_lulus']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-circle fs-1 mb-2"></i>
                <h5>Ketuntasan</h5>
                <h2><?php echo $persentase_lulus; ?>%</h2>
            </div>
        </div>
    </div>
</div>

<!-- Data Nilai per Kelas dan Mata Pelajaran -->
<h5 class="border-bottom pb-2 mb-3"><i class="bi bi-journal-check"></i> REKAPITULASI NILAI PER KELAS & MATA PELAJARAN</h5>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Mata Pelajaran</th>
                <th>Total Nilai</th>
                <th>Rata-rata</th>
                <th>Lulus</th>
                <th>Tidak Lulus</th>
                <th>Ketuntasan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data_nilai as $data): 
                $ketuntasan = $data['total_nilai'] > 0 ? 
                    round(($data['lulus'] / $data['total_nilai']) * 100, 1) : 0;
            ?>
            <tr>
                <td><strong><?php echo $data['kelas']; ?></strong></td>
                <td><?php echo $data['jurusan']; ?></td>
                <td><?php echo $data['mata_pelajaran']; ?></td>
                <td class="text-center"><?php echo $data['total_nilai']; ?></td>
                <td class="text-center fw-bold"><?php echo number_format($data['rata_rata'], 2); ?></td>
                <td class="text-center text-success"><?php echo $data['lulus']; ?></td>
                <td class="text-center text-danger"><?php echo $data['tidak_lulus']; ?></td>
                <td class="text-center">
                    <span class="badge bg-<?php echo $ketuntasan >= 75 ? 'success' : ($ketuntasan >= 50 ? 'warning' : 'danger'); ?>">
                        <?php echo $ketuntasan; ?>%
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>