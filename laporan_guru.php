<?php
// Laporan Data Guru
$stmt = $pdo->query("
    SELECT 
        jabatan,
        mata_pelajaran,
        COUNT(*) as total,
        SUM(jenis_kelamin = 'L') as laki,
        SUM(jenis_kelamin = 'P') as perempuan
    FROM guru 
    GROUP BY jabatan, mata_pelajaran 
    ORDER BY jabatan, mata_pelajaran
");
$data_guru = $stmt->fetchAll();

// Statistik umum
$total_guru = $pdo->query("SELECT COUNT(*) as total FROM guru")->fetch()['total'];
$total_guru_laki = $pdo->query("SELECT COUNT(*) as total FROM guru WHERE jenis_kelamin = 'L'")->fetch()['total'];
$total_guru_perempuan = $pdo->query("SELECT COUNT(*) as total FROM guru WHERE jenis_kelamin = 'P'")->fetch()['total'];
?>

<!-- Statistik Cepat -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="bi bi-person-badge fs-1 mb-2"></i>
                <h5>Total Guru</h5>
                <h2><?php echo $total_guru; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="bi bi-gender-male fs-1 mb-2"></i>
                <h5>Guru Laki-laki</h5>
                <h2><?php echo $total_guru_laki; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="bi bi-gender-female fs-1 mb-2"></i>
                <h5>Guru Perempuan</h5>
                <h2><?php echo $total_guru_perempuan; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="bi bi-book fs-1 mb-2"></i>
                <h5>Mata Pelajaran</h5>
                <h2><?php echo count(array_unique(array_column($data_guru, 'mata_pelajaran'))); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Data Guru per Jabatan dan Mata Pelajaran -->
<h5 class="border-bottom pb-2 mb-3"><i class="bi bi-list-check"></i> DATA GURU PER JABATAN & MATA PELAJARAN</h5>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Jabatan</th>
                <th>Mata Pelajaran</th>
                <th>Laki-laki</th>
                <th>Perempuan</th>
                <th>Total</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data_guru as $data): ?>
            <tr>
                <td><strong><?php echo $data['jabatan']; ?></strong></td>
                <td><?php echo $data['mata_pelajaran']; ?></td>
                <td class="text-center"><?php echo $data['laki']; ?></td>
                <td class="text-center"><?php echo $data['perempuan']; ?></td>
                <td class="text-center fw-bold"><?php echo $data['total']; ?></td>
                <td class="text-center">
                    <?php echo $total_guru > 0 ? round(($data['total'] / $total_guru) * 100, 1) : 0; ?>%
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-secondary fw-bold">
            <tr>
                <td colspan="2">TOTAL</td>
                <td class="text-center"><?php echo $total_guru_laki; ?></td>
                <td class="text-center"><?php echo $total_guru_perempuan; ?></td>
                <td class="text-center"><?php echo $total_guru; ?></td>
                <td class="text-center">100%</td>
            </tr>
        </tfoot>
    </table>
</div>