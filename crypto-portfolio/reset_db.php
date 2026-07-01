<?php
// reset_db.php - Reset ID auto increment (HAPUS file ini setelah dipakai!)
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

$db   = Database::getInstance();
$conn = $db->getConn();

// Hapus data duplikat: simpan hanya 1 per simbol (yang terbaru)
$conn->query("
  DELETE p1 FROM portfolio p1
  INNER JOIN portfolio p2
  WHERE p1.id < p2.id
  AND p1.simbol_koin = p2.simbol_koin
  AND p1.jumlah_koin = p2.jumlah_koin
  AND p1.harga_beli  = p2.harga_beli
");
$deleted = $conn->affected_rows;

// Reset auto increment
$conn->query("ALTER TABLE portfolio AUTO_INCREMENT = 1");

// Ambil data sekarang
$result = $conn->query("SELECT COUNT(*) as n FROM portfolio");
$row    = $result->fetch_assoc();

echo json_encode([
  'success'       => true,
  'deleted_dupes' => $deleted,
  'remaining'     => (int)$row['n'],
  'message'       => "Berhasil hapus {$deleted} data duplikat. Sisa data: {$row['n']}. Hapus file reset_db.php sekarang!"
]);
?>
