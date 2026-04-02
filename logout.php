<?php
require_once 'config.php';

// Catat log logout
$admin_name = $_SESSION['admin_name'] ?? 'Unknown';
set_message("Anda telah logout. Sampai jumpa, $admin_name!", 'info');

session_destroy();
redirect('login.php');
?>