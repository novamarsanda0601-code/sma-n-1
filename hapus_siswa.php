<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Ambil data siswa sebelum dihapus untuk pesan konfirmasi
        $stmt = $pdo->prepare("SELECT nama_lengkap FROM siswa WHERE id = ?");
        $stmt->execute([$id]);
        $siswa = $stmt->fetch();
        
        if ($siswa) {
            $nama_siswa = $siswa['nama_lengkap'];
            $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
            $stmt->execute([$id]);
            set_message("Data siswa <strong>$nama_siswa</strong> berhasil dihapus!", 'success');
        } else {
            set_message("Data siswa tidak ditemukan!", 'warning');
        }
    } catch (PDOException $e) {
        set_message("Gagal menghapus data: " . $e->getMessage(), 'danger');
    }
} else {
    set_message("ID siswa tidak valid!", 'danger');
}

redirect('siswa.php');
?>