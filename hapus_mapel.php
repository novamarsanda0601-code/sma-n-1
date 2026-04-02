<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Ambil data mapel sebelum dihapus untuk pesan konfirmasi
        $stmt = $pdo->prepare("SELECT nama FROM mata_pelajaran WHERE id = ?");
        $stmt->execute([$id]);
        $mapel = $stmt->fetch();
        
        if ($mapel) {
            $nama_mapel = $mapel['nama'];
            $stmt = $pdo->prepare("DELETE FROM mata_pelajaran WHERE id = ?");
            $stmt->execute([$id]);
            set_message("Mata pelajaran <strong>$nama_mapel</strong> berhasil dihapus!", 'success');
        } else {
            set_message("Data mata pelajaran tidak ditemukan!", 'warning');
        }
    } catch (PDOException $e) {
        set_message("Gagal menghapus data: " . $e->getMessage(), 'danger');
    }
} else {
    set_message("ID mata pelajaran tidak valid!", 'danger');
}

redirect('mapel.php');
?>