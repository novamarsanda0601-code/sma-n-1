<?php
// Laporan Data Siswa
$stmt = $pdo->query("
    SELECT 
        kelas,
        jurusan,
        COUNT(*) as total,
        SUM(jenis_kelamin = 'L') as laki,
        SUM(jenis_kelamin = 'P') as perempuan
    FROM siswa 
    GROUP BY kelas, jurusan 
    ORDER BY kelas, jurusan
");
$data_siswa = $stmt->fetchAll();

// Statistik umum
$total_siswa = $pdo->query("SELECT COUNT(*) as total FROM siswa")->fetch()['total'];
$total_laki = $pdo->query("SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin = 'L'")->fetch()['total'];
$total_perempuan = $pdo->query("SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin = 'P'")->fetch()['total'];
?>

<!-- Statistik Cepat -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="bi bi-people fs-1 mb-2"></i>
                <h5>Total Siswa</h5>
                <h2><?php echo $total_siswa; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="bi bi-gender-male fs-1 mb-2"></i>
                <h5>Siswa Laki-laki</h5>
                <h2><?php echo $total_laki; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="bi bi-gender-female fs-1 mb-2"></i>
                <h5>Siswa Perempuan</h5>
                <h2><?php echo $total_perempuan; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="bi bi-building fs-1 mb-2"></i>
                <h5>Rata-rata per Kelas</h5>
                <h2><?php echo $total_siswa > 0 ? round($total_siswa / 6, 1) : 0; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Distribusi per Kelas dan Jurusan -->
<h5 class="border-bottom pb-2 mb-3"><i class="bi bi-bar-chart"></i> DISTRIBUSI SISWA PER KELAS & JURUSAN</h5>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Laki-laki</th>
                <th>Perempuan</th>
                <th>Total</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data_siswa as $data): ?>
            <tr>
                <td><strong><?php echo $data['kelas']; ?></strong></td>
                <td><?php echo $data['jurusan']; ?></td>
                <td class="text-center"><?php echo $data['laki']; ?></td>
                <td class="text-center"><?php echo $data['perempuan']; ?></td>
                <td class="text-center fw-bold"><?php echo $data['total']; ?></td>
                <td class="text-center">
                    <?php echo $total_siswa > 0 ? round(($data['total'] / $total_siswa) * 100, 1) : 0; ?>%
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-secondary fw-bold">
            <tr>
                <td colspan="2">TOTAL</td>
                <td class="text-center"><?php echo $total_laki; ?></td>
                <td class="text-center"><?php echo $total_perempuan; ?></td>
                <td class="text-center"><?php echo $total_siswa; ?></td>
                <td class="text-center">100%</td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Grafik Distribusi -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold"><i class="bi bi-pie-chart"></i> Distribusi Jenis Kelamin</h6>
            </div>
            <div class="card-body">
                <canvas id="chartGender" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold"><i class="bi bi-bar-chart-line"></i> Distribusi per Kelas</h6>
            </div>
            <div class="card-body">
                <canvas id="chartKelas" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart Jenis Kelamin
    const ctxGender = document.getElementById('chartGender').getContext('2d');
    new Chart(ctxGender, {
        type: 'pie',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [<?php echo $total_laki; ?>, <?php echo $total_perempuan; ?>],
                backgroundColor: ['#0dcaf0', '#ffc107'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Chart per Kelas
    const kelasData = <?php echo json_encode($data_siswa); ?>;
    const kelasLabels = [];
    const kelasTotals = [];
    
    kelasData.forEach(item => {
        kelasLabels.push(item['kelas'] + ' ' + item['jurusan']);
        kelasTotals.push(item['total']);
    });

    const ctxKelas = document.getElementById('chartKelas').getContext('2d');
    new Chart(ctxKelas, {
        type: 'bar',
        data: {
            labels: kelasLabels,
            datasets: [{
                label: 'Jumlah Siswa',
                data: kelasTotals,
                backgroundColor: 'rgba(13, 110, 253, 0.8)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>