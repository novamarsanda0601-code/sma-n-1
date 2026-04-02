<?php
include 'header.php';

// Ambil data mata pelajaran
$stmt = $pdo->query("SELECT * FROM mata_pelajaran ORDER BY kategori, nama");
$mapel = $stmt->fetchAll();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Mata Pelajaran</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="tambah_mapel.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Mapel
                    </a>
                </div>
            </div>

            <?php echo get_message(); ?>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Kode</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($mapel) > 0): ?>
                                    <?php foreach ($mapel as $index => $row): ?>
                                        <tr>
                                            <td class="text-center"><?php echo $index + 1; ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($row['kode']); ?></span>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $row['kategori'] == 'Umum' ? 'bg-success' : 'bg-info'; ?>">
                                                    <?php echo htmlspecialchars($row['kategori']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['deskripsi'] ?? '-'); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="edit_mapel.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit Mapel">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="hapus_mapel.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Yakin ingin menghapus mata pelajaran <?php echo htmlspecialchars($row['nama']); ?>?')" data-bs-toggle="tooltip" title="Hapus Mapel">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="bi bi-journal-x display-1 text-muted d-block mb-3"></i>
                                            <h5 class="text-muted">Belum ada data mata pelajaran</h5>
                                            <p class="text-muted">Silakan tambah mata pelajaran terlebih dahulu.</p>
                                            <a href="tambah_mapel.php" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Tambah Mapel Pertama
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Statistik Mapel -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5>Total Mapel</h5>
                                    <h2><?php echo count($mapel); ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-journal-text fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5>Mapel Umum</h5>
                                    <h2>
                                        <?php 
                                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM mata_pelajaran WHERE kategori = 'Umum'");
                                        echo $stmt->fetch()['total'];
                                        ?>
                                    </h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-book fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5>Mapel Jurusan</h5>
                                    <h2>
                                        <?php 
                                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM mata_pelajaran WHERE kategori != 'Umum'");
                                        echo $stmt->fetch()['total'];
                                        ?>
                                    </h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-journals fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>