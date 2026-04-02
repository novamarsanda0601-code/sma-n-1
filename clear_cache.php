<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

// Fungsi untuk membersihkan cache
function clearCache() {
    $cleared_items = array();
    $total_size = 0;
    
    // Cache folders yang akan dibersihkan
    $cache_folders = [
        'cache/' => 'System Cache',
        'temp/' => 'Temporary Files',
        'logs/' => 'Log Files'
    ];
    
    foreach ($cache_folders as $folder => $description) {
        if (is_dir($folder)) {
            $size = 0;
            $files = glob($folder . '*');
            
            foreach ($files as $file) {
                if (is_file($file)) {
                    $size += filesize($file);
                    if (unlink($file)) {
                        $cleared_items[] = array(
                            'name' => basename($file),
                            'type' => $description,
                            'size' => filesize($file)
                        );
                    }
                }
            }
            
            $total_size += $size;
        }
    }
    
    // Clear session data lama (kecuali session saat ini)
    $session_timeout = 24 * 60 * 60; // 24 jam
    $session_files = glob(session_save_path() . '/*');
    $session_cleared = 0;
    
    foreach ($session_files as $session_file) {
        if (is_file($session_file) && filemtime($session_file) < (time() - $session_timeout)) {
            if (unlink($session_file)) {
                $session_cleared++;
            }
        }
    }
    
    if ($session_cleared > 0) {
        $cleared_items[] = array(
            'name' => "$session_cleared session files",
            'type' => 'Expired Sessions',
            'size' => 0
        );
    }
    
    return array(
        'success' => true,
        'cleared_items' => $cleared_items,
        'total_size' => $total_size,
        'total_items' => count($cleared_items),
        'sessions_cleared' => $session_cleared
    );
}

// Proses clear cache jika diminta
if (isset($_POST['clear_cache'])) {
    $result = clearCache();
    
    if ($result['success']) {
        $size_mb = round($result['total_size'] / 1024 / 1024, 2);
        set_message("Cache berhasil dibersihkan! $result[total_items] item dihapus ($size_mb MB).", 'success');
        
        // Catat aktivitas
        $stmt = $pdo->prepare("INSERT INTO activity_logs (admin_id, activity) VALUES (?, ?)");
        $stmt->execute([$_SESSION['admin_id'], "Membersihkan cache system"]);
        
        $_SESSION['cache_result'] = $result;
    } else {
        set_message("Gagal membersihkan cache!", 'danger');
    }
    
    redirect('clear_cache.php');
}

include 'header.php';
include 'sidebar.php';

$cache_result = $_SESSION['cache_result'] ?? null;
unset($_SESSION['cache_result']);
?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Bersihkan Cache</h1>
                <a href="pengaturan.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Pengaturan
                </a>
            </div>

            <?php echo get_message(); ?>

            <!-- Statistik Cache -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-hourglass-split fs-1 mb-2"></i>
                            <h5>Cache Files</h5>
                            <?php
                            $cache_files = glob('cache/*');
                            $total_cache = count($cache_files);
                            ?>
                            <h2><?php echo $total_cache; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                            <h5>Temp Files</h5>
                            <?php
                            $temp_files = glob('temp/*');
                            $total_temp = count($temp_files);
                            ?>
                            <h2><?php echo $total_temp; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-journal-text fs-1 mb-2"></i>
                            <h5>Log Files</h5>
                            <?php
                            $log_files = glob('logs/*');
                            $total_logs = count($log_files);
                            ?>
                            <h2><?php echo $total_logs; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-cpu fs-1 mb-2"></i>
                            <h5>Memory Usage</h5>
                            <?php
                            $memory_usage = round(memory_get_usage(true) / 1024 / 1024, 2);
                            ?>
                            <h2><?php echo $memory_usage; ?> MB</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Clear Cache -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-trash"></i> Bersihkan Cache System</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Informasi:</strong> Membersihkan cache akan menghapus file temporary dan meningkatkan performa system.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Yang Akan Dihapus:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success"></i> File cache system</li>
                                <li><i class="bi bi-check-circle text-success"></i> Temporary files</li>
                                <li><i class="bi bi-check-circle text-success"></i> Log files lama</li>
                                <li><i class="bi bi-check-circle text-success"></i> Session expired</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Manfaat:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-lightning text-primary"></i> Meningkatkan performa</li>
                                <li><i class="bi bi-hdd text-primary"></i> Menghemat storage</li>
                                <li><i class="bi bi-shield-check text-primary"></i> Keamanan data</li>
                                <li><i class="bi bi-graph-up text-primary"></i> Optimasi memory</li>
                            </ul>
                        </div>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="submit" name="clear_cache" class="btn btn-danger btn-lg">
                                <i class="bi bi-arrow-clockwise"></i> Bersihkan Cache Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($cache_result): ?>
            <!-- Hasil Clear Cache -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-check-circle"></i> Hasil Pembersihan Cache</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="bi bi-trophy"></i> 
                        <strong>Pembersihan Berhasil!</strong> 
                        <?php echo $cache_result['total_items']; ?> item dihapus. 
                        Total space yang dibebaskan: <strong><?php echo round($cache_result['total_size'] / 1024 / 1024, 2); ?> MB</strong>
                    </div>
                    
                    <?php if (count($cache_result['cleared_items']) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nama File</th>
                                    <th>Tipe</th>
                                    <th>Ukuran</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cache_result['cleared_items'] as $item): ?>
                                <tr>
                                    <td><?php echo $item['name']; ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $item['type']; ?></span>
                                    </td>
                                    <td>
                                        <?php if ($item['size'] > 0): ?>
                                        <?php echo round($item['size'] / 1024, 2); ?> KB
                                        <?php else: ?>
                                        <small class="text-muted">-</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">Cleared</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Informasi Cache -->
            <div class="card shadow">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-lightbulb"></i> Informasi Cache Management</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-clock text-primary"></i> Rekomendasi:</h6>
                            <ul>
                                <li>Bersihkan cache 1x sehari untuk system aktif</li>
                                <li>Setelah update system atau plugin</li>
                                <li>Ketika performa system menurun</li>
                                <li>Sebelum backup database</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-shield-check text-success"></i> Keamanan:</h6>
                            <ul>
                                <li>Cache tidak mengandung data sensitif</li>
                                <li>Session user aktif tidak terpengaruh</li>
                                <li>Data database tetap aman</li>
                                <li>File upload tidak terhapus</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>