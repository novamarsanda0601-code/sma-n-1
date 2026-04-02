<?php
include 'header.php';

// Ambil data siswa
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY created_at DESC");
$siswa = $stmt->fetchAll();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Siswa</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="tambah_siswa.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Siswa Baru
                    </a>
                </div>
            </div>

            <?php echo get_message(); ?>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Seluruh Siswa</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">#</th>
                                    <th>NIS</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Telepon</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($siswa) > 0): ?>
                                    <?php foreach ($siswa as $index => $row): ?>
                                        <tr>
                                            <td class="text-center"><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($row['nis']); ?></td>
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
                                            <td>
                                                <span class="badge bg-secondary"><?php echo htmlspecialchars($row['kelas']); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $row['jurusan'] == 'IPA' ? 'bg-primary' : ($row['jurusan'] == 'IPS' ? 'bg-success' : 'bg-info'); ?>">
                                                    <?php echo htmlspecialchars($row['jurusan']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="edit_siswa.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit Siswa">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="hapus_siswa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Yakin ingin menghapus siswa <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')" data-bs-toggle="tooltip" title="Hapus Siswa">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="bi bi-people display-1 text-muted d-block mb-3"></i>
                                            <h5 class="text-muted">Belum ada data siswa</h5>
                                            <p class="text-muted">Silakan tambah data siswa terlebih dahulu.</p>
                                            <a href="tambah_siswa.php" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Tambah Siswa Pertama
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (count($siswa) > 0): ?>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p class="text-muted">Menampilkan <strong><?php echo count($siswa); ?></strong> data siswa</p>
                        </div>
                        <div class="col-md-6">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-end">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>