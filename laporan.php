<?php
include 'header.php';

// Statistik untuk laporan
$total_siswa = $pdo->query("SELECT COUNT(*) as total FROM siswa")->fetch()['total'];
$total_guru = $pdo->query("SELECT COUNT(*) as total FROM guru")->fetch()['total'];
$total_nilai = $pdo->query("SELECT COUNT(*) as total FROM nilai")->fetch()['total'];
$rata_nilai = $pdo->query("SELECT AVG((nilai_tugas * 0.3) + (nilai_uts * 0.3) + (nilai_uas * 0.4)) as rata_rata FROM nilai")->fetch()['rata_rata'];
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Laporan & Analisis</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="cetak_laporan.php" class="btn btn-success">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </a>
                </div>
            </div>

            <?php echo get_message(); ?>

            <!-- Statistik Cepat -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Siswa</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_siswa; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-people fs-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Guru</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_guru; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-person-badge fs-1 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Data Nilai</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_nilai; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-clipboard-data fs-1 text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Rata-rata Nilai</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($rata_nilai, 2); ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-graph-up fs-1 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Laporan -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Distribusi Nilai per Kelas</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-bar">
                                <canvas id="nilaiChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Persentase Jurusan</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-pie">
                                <canvas id="jurusanChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Laporan Detail -->
            <div class="row">
                <div class="col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">10 Nilai Tertinggi</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->query("
                                            SELECT s.nama_lengkap, s.kelas, mp.nama as mapel, 
                                                   ((n.nilai_tugas * 0.3) + (n.nilai_uts * 0.3) + (n.nilai_uas * 0.4)) as nilai_akhir
                                            FROM nilai n
                                            LEFT JOIN siswa s ON n.siswa_id = s.id
                                            LEFT JOIN mata_pelajaran mp ON n.mapel_id = mp.id
                                            ORDER BY nilai_akhir DESC
                                            LIMIT 10
                                        ");
                                        $nilai_tertinggi = $stmt->fetchAll();
                                        ?>
                                        <?php foreach ($nilai_tertinggi as $index => $nilai): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($nilai['nama_lengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($nilai['kelas']); ?></td>
                                            <td><?php echo htmlspecialchars($nilai['mapel']); ?></td>
                                            <td class="fw-bold text-success"><?php echo number_format($nilai['nilai_akhir'], 2); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Statistik per Jurusan</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Jurusan</th>
                                            <th>Jumlah Siswa</th>
                                            <th>Rata-rata Nilai</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->query("
                                            SELECT s.jurusan, 
                                                   COUNT(*) as jumlah_siswa,
                                                   AVG((n.nilai_tugas * 0.3) + (n.nilai_uts * 0.3) + (n.nilai_uas * 0.4)) as rata_nilai
                                            FROM siswa s
                                            LEFT JOIN nilai n ON s.id = n.siswa_id
                                            GROUP BY s.jurusan
                                        ");
                                        $stat_jurusan = $stmt->fetchAll();
                                        ?>
                                        <?php foreach ($stat_jurusan as $jurusan): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($jurusan['jurusan']); ?></td>
                                            <td><?php echo $jurusan['jumlah_siswa']; ?></td>
                                            <td><?php echo number_format($jurusan['rata_nilai'], 2); ?></td>
                                            <td>
                                                <span class="badge <?php echo $jurusan['rata_nilai'] >= 75 ? 'bg-success' : 'bg-warning'; ?>">
                                                    <?php echo $jurusan['rata_nilai'] >= 75 ? 'Baik' : 'Perlu Perbaikan'; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ekspor Laporan -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ekspor Laporan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-pdf fs-1 mb-3"></i>
                                    <h5>Laporan PDF</h5>
                                    <p>Ekspor laporan lengkap dalam format PDF</p>
                                    <a href="export_pdf.php" class="btn btn-light">Ekspor PDF</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-excel fs-1 mb-3"></i>
                                    <h5>Laporan Excel</h5>
                                    <p>Ekspor data dalam format Excel</p>
                                    <a href="export_excel.php" class="btn btn-light">Ekspor Excel</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="bi bi-graph-up fs-1 mb-3"></i>
                                    <h5>Analisis Data</h5>
                                    <p>Analisis statistik dan tren data</p>
                                    <a href="analisis.php" class="btn btn-light">Lihat Analisis</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart Distribusi Nilai
    const ctxBar = document.getElementById('nilaiChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['X IPA', 'X IPS', 'XI IPA', 'XI IPS', 'XII IPA', 'XII IPS'],
            datasets: [{
                label: 'Rata-rata Nilai',
                data: [78.5, 75.2, 82.1, 76.8, 85.3, 79.6],
                backgroundColor: 'rgba(78, 115, 223, 0.8)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: false,
                    min: 50,
                    max: 100
                }
            }
        }
    });

    // Chart Persentase Jurusan
    const ctxPie = document.getElementById('jurusanChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['IPA', 'IPS', 'Bahasa'],
            datasets: [{
                data: [45, 40, 15],
                backgroundColor: [
                    'rgba(78, 115, 223, 0.8)',
                    'rgba(28, 200, 138, 0.8)',
                    'rgba(246, 194, 62, 0.8)'
                ],
                borderColor: [
                    'rgba(78, 115, 223, 1)',
                    'rgba(28, 200, 138, 1)',
                    'rgba(246, 194, 62, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>