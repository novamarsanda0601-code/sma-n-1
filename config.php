<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$database = "sekolah";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk menampilkan pesan
function set_message($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function get_message() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    }
    return '';
}

// Fungsi untuk mendapatkan statistik
function get_statistics($pdo) {
    $stats = [];
    
    // Total siswa
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM siswa");
    $stats['total_siswa'] = $stmt->fetch()['total'];
    
    // Total guru
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM guru");
    $stats['total_guru'] = $stmt->fetch()['total'];
    
    // Siswa laki-laki
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin = 'L'");
    $stats['siswa_laki'] = $stmt->fetch()['total'];
    
    // Siswa perempuan
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin = 'P'");
    $stats['siswa_perempuan'] = $stmt->fetch()['total'];
    
    return $stats;
}
?>