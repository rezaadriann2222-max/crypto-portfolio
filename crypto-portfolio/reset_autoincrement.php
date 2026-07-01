<?php
// reset_autoincrement.php - Reset auto-increment ID portfolio ke 1

require_once __DIR__ . '/config/database.php';

$db = Database::getInstance()->getConn();

// Truncate tabel untuk reset auto-increment, tapi tetap pertahankan data
$result = $db->query("ALTER TABLE portfolio AUTO_INCREMENT = 1");

if ($result) {
    echo json_encode([
        'success' => true,
        'message' => 'Auto-increment telah direset ke 1. Silakan refresh halaman portfolio.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal mereset auto-increment: ' . $db->error
    ]);
}
?>
