<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

// Fungsi untuk optimasi database
function optimizeDatabase($pdo) {
    try {
        $tables = array();
        $result = $pdo->query("SHOW TABLES");
        while ($row = $result->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        $optimized_tables = array();
        $total_savings = 0;
        
        foreach ($tables as $table) {
            // Dapatkan info tabel sebelum optimasi
            $before = $pdo->query("SHOW TABLE STATUS LIKE '$table'")->fetch(PDO::FETCH_ASSOC);
            $before_size = $before['Data_length'] + $before['Index_length'];
            
            // Optimasi tabel
            $pdo->exec("OPTIMIZE TABLE `$table`");
            
            // Dapatkan info tabel setelah optimasi
            $after = $pdo->query("SHOW TABLE STATUS LIKE '$table'")->fetch(PDO::FETCH_ASSOC);
            $after_size = $after['Data_length'] + $after['Index_length'];
            
            $savings = $before_size - $after_size;
            $total_savings += $savings;
            
            $optimized_tables[] = array(
                'table' => $table,
                'before' => $before_size,
                'after' => $after_size,
                'savings' => $savings
            );
        }
        
        return array(
            'success' => true,
            'tables' => $optimized_tables,
            'total_savings' => $total_savings,
            'total_tables' => count($tables)
        );
        
    } catch (Exception $e) {
        return array(
            'success' => false,
            'error' => $e->getMessage()
        );
    }
}

// Proses optimasi jika diminta
if (isset($_POST['optimize'])) {
    $result = optimizeDatabase($pdo);
    
    if ($result['success']) {
        $savings_mb = round($result['total_savings'] / 1024 / 1024, 2);
        set_message("Optimasi database berhasil! Menghemat $savings_mb MB space.", 'success');
        
        // Catat aktivitas
        $stmt = $pdo->prepare("INSERT INTO activity_logs (admin_id, activity) VALUES (?, ?)");
        $stmt->execute([$_SESSION['admin_id'], "Melakukan optimasi database"]);
        
        $_SESSION['optimize_result'] = $result;
    } else {
        set_message("Optimasi gagal: " . $result['error'], 'danger');
    }
    
    redirect('optimize_database.php');
}

include 'header.php';
include 'sidebar.php';

$optimize_result = $_SESSION['optimize_result'] ?? null;
unset($_SESSION['optimize_result']);
?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Optimasi Database</h1>
                <a href="pengaturan.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Pengaturan
                </a>
            </div>

            <?php echo get_message(); ?>

            <!-- Statistik Database -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-database fs-1 mb-2"></i>
                            <h5>Total Tabel</h5>
                            <?php
                            $stmt = $pdo->query("SELECT COUNT(*) as total FROM information_schema.tables WHERE table_schema = '$database'");
                            $total_tables = $stmt->fetch()['total'];
                            ?>
                            <h2><?php echo $total_tables; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-hdd fs-1 mb-2"></i>
                            <h5>Ukuran DB</h5>
                            <?php
                            $stmt = $pdo->query("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size FROM information_schema.tables WHERE table_schema = '$database'");
                            $db_size = $stmt->fetch()['size'];
                            ?>
                            <h2><?php echo $db_size; ?> MB</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-speedometer2 fs-1 mb-2"></i>
                            <h5>Fragmentasi</h5>
                            <?php
                            $stmt = $pdo->query("
                                SELECT ROUND(SUM(data_free) / 1024 / 1024, 2) as fragmentation 
                                FROM information_schema.tables 
                                WHERE table_schema = '$database' AND engine = 'InnoDB'
                            ");
                            $fragmentation = $stmt->fetch()['fragmentation'];
                            ?>
                            <h2><?php echo $fragmentation; ?> MB</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Optimasi -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-warning">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-tools"></i> Optimasi Database</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <strong>Perhatian:</strong> Proses optimasi mungkin memakan waktu beberapa menit tergantung ukuran database. 
                        Selama proses optimasi, performa database mungkin sedikit menurun.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Manfaat Optimasi:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check text-success"></i> Mengurangi fragmentasi data</li>
                                <li><i class="bi bi-check text-success"></i> Meningkatkan performa query</li>
                                <li><i class="bi bi-check text-success"></i> Menghemat space storage</li>
                                <li><i class="bi bi-check text-success"></i> Memperbaiki struktur index</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Yang Akan Dilakukan:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-gear text-primary"></i> OPTIMIZE TABLE pada semua tabel</li>
                                <li><i class="bi bi-gear text-primary"></i> Defragmentasi data dan index</li>
                                <li><i class="bi bi-gear text-primary"></i> Perbaikan statistik tabel</li>
                                <li><i class="bi bi-gear text-primary"></i> Pembersihan space yang tidak terpakai</li>
                            </ul>
                        </div>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="submit" name="optimize" class="btn btn-warning btn-lg">
                                <i class="bi bi-lightning-charge"></i> Jalankan Optimasi Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($optimize_result): ?>
            <!-- Hasil Optimasi -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-check-circle"></i> Hasil Optimasi</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="bi bi-trophy"></i> 
                        <strong>Optimasi Berhasil!</strong> 
                        <?php echo $optimize_result['total_tables']; ?> tabel telah dioptimasi. 
                        Total penghematan: <strong><?php echo round($optimize_result['total_savings'] / 1024 / 1024, 2); ?> MB</strong>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tabel</th>
                                    <th>Sebelum</th>
                                    <th>Sesudah</th>
                                    <th>Penghematan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($optimize_result['tables'] as $table): ?>
                                <tr>
                                    <td><?php echo $table['table']; ?></td>
                                    <td><?php echo round($table['before'] / 1024 / 1024, 2); ?> MB</td>
                                    <td><?php echo round($table['after'] / 1024 / 1024, 2); ?> MB</td>
                                    <td>
                                        <span class="badge bg-<?php echo $table['savings'] > 0 ? 'success' : 'secondary'; ?>">
                                            <?php echo round($table['savings'] / 1024 / 1024, 2); ?> MB
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($table['savings'] > 0): ?>
                                        <span class="badge bg-success">Optimized</span>
                                        <?php else: ?>
                                        <span class="badge bg-secondary">No Change</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tips Optimasi -->
            <div class="card shadow">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-lightbulb"></i> Tips Optimasi Database</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-clock text-primary"></i> Jadwal Optimal:</h6>
                            <ul>
                                <li>Lakukan optimasi 1x seminggu untuk database aktif</li>
                                <li>Waktu terbaik: malam hari atau weekend</li>
                                <li>Setelah import data besar</li>
                                <li>Setelah penghapusan data massal</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-graph-up text-success"></i> Manfaat:</h6>
                            <ul>
                                <li>Query lebih cepat 10-30%</li>
                                <li>Penggunaan RAM lebih efisien</li>
                                <li>Storage space lebih optimal</li>
                                <li>Backup lebih cepat</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>