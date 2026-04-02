<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM jadwal WHERE id = ?");
        $stmt->execute([$id]);
        set_message("Jadwal pelajaran berhasil dihapus!", 'success');
    } catch (PDOException $e) {
        set_message("Gagal menghapus jadwal: " . $e->getMessage(), 'danger');
    }
} else {
    set_message("ID jadwal tidak valid!", 'danger');
}

redirect('jadwal.php');
?>