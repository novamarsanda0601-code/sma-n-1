<?php
include 'header.php';

// Ambil data untuk filter
$tahun_ajaran = date('Y'); // Tahun ajaran saat ini
$semester_list = ['1' => 'Ganjil', '2' => 'Genap'];
$jenis_laporan = [
    'siswa' => 'Data Siswa',
    'guru' => 'Data Guru', 
    'nilai' => 'Nilai Akademik',
    'keuangan' => 'Keuangan',
    'aktivitas' => 'Aktivitas Sistem'
];

// Proses filter
$selected_jenis = $_GET['jenis'] ?? 'siswa';
$selected_tahun = $_GET['tahun'] ?? $tahun_ajaran;
$selected_semester = $_GET['semester'] ?? '1';
$selected_bulan = $_GET['bulan'] ?? date('m');
$is_cetak = isset($_GET['cetak']) && $_GET['cetak'] == 'true';

// Data bulan
$bulan_list = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<?php if (!$is_cetak): ?>
<?php include 'sidebar.php'; ?>
<?php endif; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $is_cetak ? 'LAPORAN SISTEM' : 'Cetak Laporan'; ?></h1>
                <?php if (!$is_cetak): ?>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="laporan.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Laporan
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <?php if (!$is_cetak): ?>
            <!-- Form Filter Laporan -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-filter"></i> Filter Laporan</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="jenis" class="form-label fw-semibold">Jenis Laporan <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis" name="jenis" required onchange="updateFilterOptions()">
                                    <?php foreach ($jenis_laporan as $key => $value): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $selected_jenis == $key ? 'selected' : ''; ?>>
                                            <?php echo $value; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="tahun" class="form-label fw-semibold">Tahun Ajaran</label>
                                <select class="form-select" id="tahun" name="tahun">
                                    <?php for ($i = 2020; $i <= 2025; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $selected_tahun == $i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>/<?php echo $i+1; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3" id="semester-field">
                                <label for="semester" class="form-label fw-semibold">Semester</label>
                                <select class="form-select" id="semester" name="semester">
                                    <?php foreach ($semester_list as $key => $value): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $selected_semester == $key ? 'selected' : ''; ?>>
                                            Semester <?php echo $key; ?> (<?php echo $value; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row" id="bulan-field" style="display: none;">
                            <div class="col-md-4 mb-3">
                                <label for="bulan" class="form-label fw-semibold">Bulan</label>
                                <select class="form-select" id="bulan" name="bulan">
                                    <?php foreach ($bulan_list as $key => $value): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $selected_bulan == $key ? 'selected' : ''; ?>>
                                            <?php echo $value; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-eye"></i> Tampilkan Laporan
                            </button>
                            <button type="button" class="btn btn-success ms-2" onclick="cetakLaporan()">
                                <i class="bi bi-printer"></i> Cetak Laporan
                            </button>
                            <button type="button" class="btn btn-warning ms-2" onclick="exportPDF()">
                                <i class="bi bi-file-pdf"></i> Export PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Konten Laporan -->
            <div class="card shadow <?php echo $is_cetak ? 'border-dark' : ''; ?>" id="laporan-container">
                <div class="card-header <?php echo $is_cetak ? 'bg-dark text-white' : 'bg-primary text-white'; ?> py-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="m-0 font-weight-bold">
                                <i class="bi bi-journal-text"></i> 
                                LAPORAN <?php echo strtoupper($jenis_laporan[$selected_jenis]); ?>
                            </h4>
                            <h5 class="m-0">SMA NEGERI 1 MAJU JAYA</h5>
                            <small>Tahun Ajaran <?php echo $selected_tahun; ?>/<?php echo $selected_tahun + 1; ?></small>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="border border-white rounded p-2 d-inline-block">
                                <small class="d-block">Periode</small>
                                <strong>
                                    <?php 
                                    if ($selected_jenis == 'keuangan' || $selected_jenis == 'aktivitas') {
                                        echo $bulan_list[$selected_bulan] . ' ' . $selected_tahun;
                                    } else {
                                        echo 'Semester ' . $selected_semester;
                                    }
                                    ?>
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <?php
                    // Tampilkan laporan berdasarkan jenis
                    switch ($selected_jenis) {
                        case 'siswa':
                            include 'laporan_siswa.php';
                            break;
                        case 'guru':
                            include 'laporan_guru.php';
                            break;
                        case 'nilai':
                            include 'laporan_nilai.php';
                            break;
                        case 'keuangan':
                            include 'laporan_keuangan.php';
                            break;
                        case 'aktivitas':
                            include 'laporan_aktivitas.php';
                            break;
                        default:
                            echo '<div class="alert alert-warning">Jenis laporan tidak valid.</div>';
                    }
                    ?>
                </div>
                
                <div class="card-footer text-muted text-center">
                    <small>
                        Dicetak pada: <?php echo date('d F Y H:i'); ?> | 
                        SMA Negeri 1 Maju Jaya - Jl. Pendidikan No. 123, Kota Maju Jaya |
                        Oleh: <?php echo $_SESSION['admin_name']; ?>
                    </small>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <?php if (!$is_cetak): ?>
            <div class="d-grid gap-2 d-md-flex justify-content-center mt-4">
                <button type="button" class="btn btn-success btn-lg" onclick="cetakLaporan()">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>
                <button type="button" class="btn btn-primary btn-lg ms-2" onclick="exportPDF()">
                    <i class="bi bi-file-pdf"></i> Export PDF
                </button>
                <button type="button" class="btn btn-warning btn-lg ms-2" onclick="exportExcel()">
                    <i class="bi bi-file-excel"></i> Export Excel
                </button>
            </div>
            <?php else: ?>
            <div class="text-center mt-4">
                <button type="button" class="btn btn-success" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak Sekarang
                </button>
                <a href="cetak_laporan.php" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
function updateFilterOptions() {
    const jenis = document.getElementById('jenis').value;
    const semesterField = document.getElementById('semester-field');
    const bulanField = document.getElementById('bulan-field');
    
    if (jenis === 'keuangan' || jenis === 'aktivitas') {
        semesterField.style.display = 'none';
        bulanField.style.display = 'block';
    } else {
        semesterField.style.display = 'block';
        bulanField.style.display = 'none';
    }
}

function cetakLaporan() {
    const jenis = document.getElementById('jenis')?.value || '<?php echo $selected_jenis; ?>';
    const tahun = document.getElementById('tahun')?.value || '<?php echo $selected_tahun; ?>';
    const semester = document.getElementById('semester')?.value || '<?php echo $selected_semester; ?>';
    const bulan = document.getElementById('bulan')?.value || '<?php echo $selected_bulan; ?>';
    
    window.open(`cetak_laporan.php?jenis=${jenis}&tahun=${tahun}&semester=${semester}&bulan=${bulan}&cetak=true`, '_blank');
}

function exportPDF() {
    // Simulasi export PDF
    const toast = document.createElement('div');
    toast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="bi bi-info-circle"></i> <strong>Export PDF Sedang Diproses...</strong>
        <br>Laporan akan segera diunduh.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
        
        const successToast = document.createElement('div');
        successToast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        successToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        successToast.innerHTML = `
            <i class="bi bi-check-circle"></i> <strong>Export Berhasil!</strong>
            <br>File laporan PDF telah berhasil diunduh.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(successToast);
        
        setTimeout(() => {
            successToast.remove();
        }, 5000);
        
    }, 2000);
}

function exportExcel() {
    // Simulasi export Excel
    const toast = document.createElement('div');
    toast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="bi bi-info-circle"></i> <strong>Export Excel Sedang Diproses...</strong>
        <br>Laporan akan segera diunduh.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
        
        const successToast = document.createElement('div');
        successToast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        successToast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        successToast.innerHTML = `
            <i class="bi bi-check-circle"></i> <strong>Export Berhasil!</strong>
            <br>File laporan Excel telah berhasil diunduh.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(successToast);
        
        setTimeout(() => {
            successToast.remove();
        }, 5000);
        
    }, 2000);
}

// Initialize filter options on page load
document.addEventListener('DOMContentLoaded', function() {
    updateFilterOptions();
});

// Auto print jika dalam mode cetak
<?php if ($is_cetak): ?>
window.onload = function() {
    setTimeout(() => {
        window.print();
    }, 1000);
};
<?php endif; ?>
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #laporan-container, #laporan-container * {
        visibility: visible;
    }
    #laporan-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none !important;
        box-shadow: none !important;
    }
    .btn, .d-print-none {
        display: none !important;
    }
    .table {
        font-size: 11px;
    }
    .card-header {
        background: #000 !important;
        color: #fff !important;
    }
}
</style>

<?php if (!$is_cetak): ?>
<?php include 'footer.php'; ?>
<?php endif; ?>