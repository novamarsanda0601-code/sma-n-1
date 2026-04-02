<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportDashboard()">
                            <i class="bi bi-download"></i> Export
                        </button>
                    </div>
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-calendar"></i> 
                            <span id="period">Minggu ini</span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="changePeriod('Hari ini')">Hari ini</a></li>
                            <li><a class="dropdown-item" href="#" onclick="changePeriod('Minggu ini')">Minggu ini</a></li>
                            <li><a class="dropdown-item" href="#" onclick="changePeriod('Bulan ini')">Bulan ini</a></li>
                            <li><a class="dropdown-item" href="#" onclick="changePeriod('Tahun ini')">Tahun ini</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#dateRangeModal">Rentang Tanggal</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <?php echo get_message(); ?>

            <!-- Statistik -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Siswa</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_siswa']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-people fs-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Guru</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_guru']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-person-badge fs-1 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Siswa Laki-laki</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['siswa_laki']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-gender-male fs-1 text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Siswa Perempuan</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['siswa_perempuan']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-gender-female fs-1 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik dan Tabel -->
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Statistik Siswa per Kelas</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-bar">
                                <canvas id="siswaChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-5">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Distribusi Jurusan</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-pie">
                                <canvas id="jurusanChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Aktivitas Terbaru -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Siswa Terbaru</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Kelas</th>
                                            <th>Jurusan</th>
                                            <th>Tanggal Daftar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->query("SELECT * FROM siswa ORDER BY created_at DESC LIMIT 5");
                                        $siswa_terbaru = $stmt->fetchAll();
                                        ?>
                                        <?php foreach ($siswa_terbaru as $index => $siswa): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($siswa['kelas']); ?></td>
                                            <td><?php echo htmlspecialchars($siswa['jurusan']); ?></td>
                                            <td><?php echo date('d M Y', strtotime($siswa['created_at'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Aktivitas Sistem</h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Data siswa diperbarui</h6>
                                        <small class="text-muted">5 menit yang lalu</small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">Siswa</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Laporan bulanan dibuat</h6>
                                        <small class="text-muted">1 jam yang lalu</small>
                                    </div>
                                    <span class="badge bg-success rounded-pill">Laporan</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Siswa baru ditambahkan</h6>
                                        <small class="text-muted">2 jam yang lalu</small>
                                    </div>
                                    <span class="badge bg-warning rounded-pill">Baru</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Backup database</h6>
                                        <small class="text-muted">Hari ini, 08:00</small>
                                    </div>
                                    <span class="badge bg-info rounded-pill">System</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Rentang Tanggal -->
            <div class="modal fade" id="dateRangeModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Pilih Rentang Tanggal</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="dateRangeForm">
                                <div class="mb-3">
                                    <label for="startDate" class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="startDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="endDate" class="form-label">Tanggal Selesai</label>
                                    <input type="date" class="form-control" id="endDate" required>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-primary" onclick="applyDateRange()">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Fungsi untuk export dashboard
function exportDashboard() {
    // Simulasi proses export
    const toast = document.createElement('div');
    toast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="bi bi-info-circle"></i> <strong>Export Sedang Diproses...</strong>
        <br>Data dashboard akan diunduh dalam format PDF.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(toast);
    
    // Simulasi delay export
    setTimeout(() => {
        toast.remove();
        
        const successToast = document.createElement('div');
        successToast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        successToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        successToast.innerHTML = `
            <i class="bi bi-check-circle"></i> <strong>Export Berhasil!</strong>
            <br>Laporan dashboard telah berhasil diunduh.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(successToast);
        
        // Auto remove success message after 5 seconds
        setTimeout(() => {
            successToast.remove();
        }, 5000);
        
        // Simulasi download file (dalam real implementation, ini akan redirect ke export script)
        console.log('Exporting dashboard data...');
        
    }, 2000);
}

// Fungsi untuk mengubah periode
function changePeriod(period) {
    document.getElementById('period').textContent = period;
    
    // Simulasi loading data berdasarkan periode
    const loadingToast = document.createElement('div');
    loadingToast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    loadingToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    loadingToast.innerHTML = `
        <i class="bi bi-arrow-clockwise"></i> <strong>Memuat Data...</strong>
        <br>Menampilkan data untuk periode: ${period}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(loadingToast);
    
    // Simulasi proses loading data
    setTimeout(() => {
        loadingToast.remove();
        
        const successToast = document.createElement('div');
        successToast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        successToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        successToast.innerHTML = `
            <i class="bi bi-check-circle"></i> <strong>Data Diperbarui!</strong>
            <br>Data untuk periode ${period} berhasil dimuat.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(successToast);
        
        // Update chart data berdasarkan periode (simulasi)
        updateCharts(period);
        
        // Auto remove success message after 3 seconds
        setTimeout(() => {
            successToast.remove();
        }, 3000);
        
    }, 1500);
}

// Fungsi untuk menerapkan rentang tanggal kustom
function applyDateRange() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    if (!startDate || !endDate) {
        alert('Harap pilih kedua tanggal!');
        return;
    }
    
    const start = new Date(startDate).toLocaleDateString('id-ID');
    const end = new Date(endDate).toLocaleDateString('id-ID');
    
    document.getElementById('period').textContent = `${start} - ${end}`;
    
    // Tutup modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('dateRangeModal'));
    modal.hide();
    
    // Simulasi loading data
    const loadingToast = document.createElement('div');
    loadingToast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    loadingToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    loadingToast.innerHTML = `
        <i class="bi bi-arrow-clockwise"></i> <strong>Memuat Data...</strong>
        <br>Menampilkan data dari ${start} hingga ${end}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(loadingToast);
    
    setTimeout(() => {
        loadingToast.remove();
        
        const successToast = document.createElement('div');
        successToast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        successToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        successToast.innerHTML = `
            <i class="bi bi-check-circle"></i> <strong>Data Diperbarui!</strong>
            <br>Data untuk rentang tanggal yang dipilih berhasil dimuat.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(successToast);
        
        // Update chart data
        updateCharts('custom');
        
        setTimeout(() => {
            successToast.remove();
        }, 3000);
        
    }, 1500);
}

// Fungsi untuk update chart berdasarkan periode (simulasi)
function updateCharts(period) {
    // Dalam implementasi nyata, ini akan mengupdate data chart berdasarkan periode
    console.log(`Updating charts for period: ${period}`);
    
    // Simulasi perubahan data chart
    const ctxBar = document.getElementById('siswaChart').getContext('2d');
    const ctxPie = document.getElementById('jurusanChart').getContext('2d');
    
    // Data simulasi berdasarkan periode
    let barData, pieData;
    
    switch(period) {
        case 'Hari ini':
            barData = [15, 12, 18, 14, 16, 13];
            pieData = [80, 65, 25];
            break;
        case 'Minggu ini':
            barData = [45, 38, 52, 41, 48, 43];
            pieData = [145, 122, 33];
            break;
        case 'Bulan ini':
            barData = [180, 155, 195, 165, 185, 170];
            pieData = [580, 490, 130];
            break;
        case 'Tahun ini':
            barData = [2200, 1850, 2350, 2000, 2250, 2050];
            pieData = [7000, 5900, 1600];
            break;
        default:
            barData = [45, 38, 52, 41, 48, 43];
            pieData = [145, 122, 33];
    }
    
    // Update bar chart
    if (window.barChart) {
        window.barChart.destroy();
    }
    window.barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['X IPA', 'X IPS', 'XI IPA', 'XI IPS', 'XII IPA', 'XII IPS'],
            datasets: [{
                label: 'Jumlah Siswa',
                data: barData,
                backgroundColor: [
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(102, 16, 242, 0.8)',
                    'rgba(32, 201, 151, 0.8)',
                    'rgba(253, 126, 20, 0.8)',
                    'rgba(220, 53, 69, 0.8)',
                    'rgba(13, 202, 240, 0.8)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(102, 16, 242, 1)',
                    'rgba(32, 201, 151, 1)',
                    'rgba(253, 126, 20, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(13, 202, 240, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Update pie chart
    if (window.pieChart) {
        window.pieChart.destroy();
    }
    window.pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['IPA', 'IPS', 'Bahasa'],
            datasets: [{
                data: pieData,
                backgroundColor: [
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(32, 201, 151, 0.8)',
                    'rgba(253, 126, 20, 0.8)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(32, 201, 151, 1)',
                    'rgba(253, 126, 20, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// Set default dates for date range picker
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const oneWeekAgo = new Date();
    oneWeekAgo.setDate(today.getDate() - 7);
    
    document.getElementById('startDate').valueAsDate = oneWeekAgo;
    document.getElementById('endDate').valueAsDate = today;

    // Initialize charts
    const ctxBar = document.getElementById('siswaChart').getContext('2d');
    window.barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['X IPA', 'X IPS', 'XI IPA', 'XI IPS', 'XII IPA', 'XII IPS'],
            datasets: [{
                label: 'Jumlah Siswa',
                data: [45, 38, 52, 41, 48, 43],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(102, 16, 242, 0.8)',
                    'rgba(32, 201, 151, 0.8)',
                    'rgba(253, 126, 20, 0.8)',
                    'rgba(220, 53, 69, 0.8)',
                    'rgba(13, 202, 240, 0.8)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(102, 16, 242, 1)',
                    'rgba(32, 201, 151, 1)',
                    'rgba(253, 126, 20, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(13, 202, 240, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    const ctxPie = document.getElementById('jurusanChart').getContext('2d');
    window.pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['IPA', 'IPS', 'Bahasa'],
            datasets: [{
                data: [145, 122, 33],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(32, 201, 151, 0.8)',
                    'rgba(253, 126, 20, 0.8)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(32, 201, 151, 1)',
                    'rgba(253, 126, 20, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>