<?php
include 'header.php';

// Ambil data guru
$stmt = $pdo->query("SELECT * FROM guru ORDER BY created_at DESC");
$guru = $stmt->fetchAll();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Guru</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="tambah_guru.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Guru Baru
                    </a>
                </div>
            </div>

            <?php echo get_message(); ?>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Seluruh Guru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">#</th>
                                    <th>NIP</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Jabatan</th>
                                    <th>Telepon</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($guru) > 0): ?>
                                    <?php foreach ($guru as $index => $row): ?>
                                        <tr>
                                            <td class="text-center"><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($row['nip']); ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong>
                                                <?php if ($row['email']): ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $row['jenis_kelamin'] == 'L' ? 'bg-info' : 'bg-warning'; ?>">
                                                    <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['mata_pelajaran']); ?></td>
                                            <td>
                                                <span class="badge bg-success"><?php echo htmlspecialchars($row['jabatan']); ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="edit_guru.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit Guru">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="hapus_guru.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Yakin ingin menghapus guru <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')" data-bs-toggle="tooltip" title="Hapus Guru">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="bi bi-person-badge display-1 text-muted d-block mb-3"></i>
                                            <h5 class="text-muted">Belum ada data guru</h5>
                                            <p class="text-muted">Silakan tambah data guru terlebih dahulu.</p>
                                            <a href="tambah_guru.php" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Tambah Guru Pertama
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

<?php include 'footer.php'; ?>