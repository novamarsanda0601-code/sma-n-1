<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('login.php');
}

// Set headers untuk download PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="laporan-dashboard-' . date('Y-m-d') . '.pdf"');

// Simulasi generate PDF (dalam implementasi nyata, gunakan library seperti TCPDF atau Dompdf)
echo "%PDF-1.4\n";
echo "1 0 obj\n";
echo "<< /Type /Catalog /Pages 2 0 R >>\n";
echo "endobj\n";
echo "2 0 obj\n";
echo "<< /Type /Pages /Kids [3 0 R] /Count 1 >>\n";
echo "endobj\n";
echo "3 0 obj\n";
echo "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >>\n";
echo "endobj\n";
echo "4 0 obj\n";
echo "<< /Length 44 >>\n";
echo "stream\n";
echo "BT /F1 12 Tf 100 700 Td (Laporan Dashboard SMA Negeri 1 Maju Jaya) Tj ET\n";
echo "endstream\n";
echo "endobj\n";
echo "xref\n";
echo "0 5\n";
echo "0000000000 65535 f \n";
echo "0000000009 00000 n \n";
echo "0000000058 00000 n \n";
echo "0000000115 00000 n \n";
echo "0000000234 00000 n \n";
echo "trailer\n";
echo "<< /Size 5 /Root 1 0 R >>\n";
echo "startxref\n";
echo "309\n";
echo "%%EOF";

// Catat aktivitas export
$admin_id = $_SESSION['admin_id'];
$activity = "Melakukan export laporan dashboard";
// Note: Anda perlu membuat tabel activity_logs terlebih dahulu
// $stmt = $pdo->prepare("INSERT INTO activity_logs (admin_id, activity) VALUES (?, ?)");
// $stmt->execute([$admin_id, $activity]);

exit;
?>