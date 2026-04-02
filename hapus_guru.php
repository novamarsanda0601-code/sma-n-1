<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Ambil data guru sebelum dihapus untuk pesan konfirmasi
        $stmt = $pdo->prepare("SELECT nama_lengkap FROM guru WHERE id = ?");
        $stmt->execute([$id]);
        $guru = $stmt->fetch();
        
        if ($guru) {
            $nama_guru = $guru['nama_lengkap'];
            $stmt = $pdo->prepare("DELETE FROM guru WHERE id = ?");
            $stmt->execute([$id]);
            set_message("Data guru <strong>$nama_guru</strong> berhasil dihapus!", 'success');
        } else {
            set_message("Data guru tidak ditemukan!", 'warning');
        }
    } catch (PDOException $e) {
        set_message("Gagal menghapus data: " . $e->getMessage(), 'danger');
    }
} else {
    set_message("ID guru tidak valid!", 'danger');
}

redirect('guru.php');
?>