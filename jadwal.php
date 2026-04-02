<?php
include 'header.php';

// Ambil data jadwal dengan join ke tabel guru dan mata pelajaran
$stmt = $pdo->query("
    SELECT j.*, g.nama_lengkap as nama_guru, mp.nama as nama_mapel 
    FROM jadwal j 
    LEFT JOIN guru g ON j.guru_id = g.id 
    LEFT JOIN mata_pelajaran mp ON j.mapel_id = mp.id 
    ORDER BY j.hari, j.jam_mulai
");
$jadwal = $stmt->fetchAll();
?>

<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Jadwal Pelajaran</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="tambah_jadwal.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Jadwal
                    </a>
                </div>
            </div>

            <?php echo get_message(); ?>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Pelajaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Hari</th>
                                    <th>Kelas</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru</th>
                                    <th>Jam</th>
                                    <th>Ruangan</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($jadwal) > 0): ?>
                                    <?php foreach ($jadwal as $index => $row): ?>
                                        <tr>
                                            <td class="text-center"><?php echo $index + 1; ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo $row['hari']; ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_guru']); ?></td>
                                            <td>
                                                <small><?php echo date('H:i', strtotime($row['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($row['jam_selesai'])); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['ruangan']); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="edit_jadwal.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" data-bs-toggle="tooltip" title="Edit Jadwal">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="hapus_jadwal.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Yakin ingin menghapus jadwal ini?')" data-bs-toggle="tooltip" title="Hapus Jadwal">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="bi bi-calendar-x display-1 text-muted d-block mb-3"></i>
                                            <h5 class="text-muted">Belum ada jadwal pelajaran</h5>
                                            <p class="text-muted">Silakan tambah jadwal pelajaran terlebih dahulu.</p>
                                            <a href="tambah_jadwal.php" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Tambah Jadwal Pertama
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Jadwal per Hari -->
            <div class="row">
                <?php
                $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                foreach ($hari_list as $hari):
                    $stmt = $pdo->prepare("
                        SELECT j.*, g.nama_lengkap as nama_guru, mp.nama as nama_mapel 
                        FROM jadwal j 
                        LEFT JOIN guru g ON j.guru_id = g.id 
                        LEFT JOIN mata_pelajaran mp ON j.mapel_id = mp.id 
                        WHERE j.hari = ? 
                        ORDER BY j.jam_mulai
                    ");
                    $stmt->execute([$hari]);
                    $jadwal_hari = $stmt->fetchAll();
                ?>
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h6 class="m-0 font-weight-bold"><?php echo $hari; ?></h6>
                        </div>
                        <div class="card-body">
                            <?php if (count($jadwal_hari) > 0): ?>
                                <?php foreach ($jadwal_hari as $jadwal): ?>
                                    <div class="border-start border-primary border-4 ps-3 mb-3">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($jadwal['nama_mapel']); ?></h6>
                                        <small class="text-muted d-block">
                                            <?php echo date('H:i', strtotime($jadwal['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($jadwal['jam_selesai'])); ?>
                                        </small>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($jadwal['kelas']); ?> • <?php echo htmlspecialchars($jadwal['nama_guru']); ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted text-center mb-0">Tidak ada jadwal</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<?php include 'footer.php'; ?>