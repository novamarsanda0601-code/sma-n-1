<!-- Sidebar & Main Content -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="sidebar-sticky pt-3">
                <div class="text-center mb-4">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-book-half text-primary fs-2"></i>
                    </div>
                    <h6 class="text-white mt-2 mb-0">SMA NEGERI 1</h6>
                    <small class="text-white-50">MAJU JAYA</small>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['siswa.php', 'tambah_siswa.php', 'edit_siswa.php']) ? 'active' : ''; ?>" href="siswa.php">
                            <i class="bi bi-people me-2"></i> Data Siswa
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['guru.php', 'tambah_guru.php', 'edit_guru.php']) ? 'active' : ''; ?>" href="guru.php">
                            <i class="bi bi-person-badge me-2"></i> Data Guru
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="mapel.php">
                            <i class="bi bi-journal-text me-2"></i> Mata Pelajaran
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="jadwal.php">
                            <i class="bi bi-calendar-event me-2"></i> Jadwal Pelajaran
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="nilai.php">
                            <i class="bi bi-clipboard-data me-2"></i> Nilai Siswa
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="laporan.php">
                            <i class="bi bi-graph-up me-2"></i> Laporan
                        </a>
                    </li>
                    
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="pengaturan.php">
                            <i class="bi bi-gear me-2"></i> Pengaturan
                        </a>
                    </li>
                </ul>

                <div class="mt-4 p-3 bg-dark bg-opacity-25 rounded">
                    <small class="text-white-50 d-block">Login Terakhir</small>
                    <small class="text-white"><?php echo date('d M Y H:i'); ?></small>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">