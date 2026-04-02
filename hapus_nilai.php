<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM nilai WHERE id = ?");
        $stmt->execute([$id]);
        set_message("Nilai berhasil dihapus!", 'success');
    } catch (PDOException $e) {
        set_message("Gagal menghapus nilai: " . $e->getMessage(), 'danger');
    }
} else {
    set_message("ID nilai tidak valid!", 'danger');
}

redirect('nilai.php');
?>