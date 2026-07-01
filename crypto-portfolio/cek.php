<?php
// cek.php - Halaman diagnosa, HAPUS setelah setup selesai
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<style>body{font-family:monospace;background:#0d1117;color:#e6edf3;padding:30px;} 
.ok{color:#3fb950;} .err{color:#f85149;} .warn{color:#d29922;} 
h2{color:#79c0ff;border-bottom:1px solid #30363d;padding-bottom:8px;}
pre{background:#161b22;padding:16px;border-radius:8px;border:1px solid #30363d;}
</style>";

echo "<h1>🔍 Diagnosa CryptoWatch</h1>";

// 1. PHP Version
echo "<h2>1. PHP</h2>";
$phpOk = version_compare(PHP_VERSION, '7.4', '>=');
echo "<p class='" . ($phpOk?'ok':'err') . "'>PHP " . PHP_VERSION . ($phpOk?' ✅ OK':" ❌ Butuh PHP 7.4+") . "</p>";

// 2. MySQLi
echo "<h2>2. Extension MySQLi</h2>";
if (extension_loaded('mysqli')) {
    echo "<p class='ok'>MySQLi ✅ Aktif</p>";
} else {
    echo "<p class='err'>MySQLi ❌ Tidak aktif — aktifkan di php.ini: extension=mysqli</p>";
}

// 3. Koneksi Database
echo "<h2>3. Koneksi Database</h2>";
$conn = @new mysqli('localhost', 'root', '', 'crypto_portfolio');
if ($conn->connect_error) {
    echo "<p class='err'>❌ Koneksi gagal: " . htmlspecialchars($conn->connect_error) . "</p>";
    
    // Coba tanpa database
    $conn2 = @new mysqli('localhost', 'root', '');
    if ($conn2->connect_error) {
        echo "<p class='err'>❌ MySQL tidak bisa diakses sama sekali. Pastikan MySQL XAMPP sudah <strong>START</strong>.</p>";
    } else {
        echo "<p class='warn'>⚠ MySQL aktif tapi database 'crypto_portfolio' belum ada.</p>";
        echo "<p class='warn'>→ Jalankan <strong>setup.sql</strong> di phpMyAdmin dulu!</p>";
        
        // Buat database otomatis
        if ($conn2->query("CREATE DATABASE IF NOT EXISTS crypto_portfolio CHARACTER SET utf8mb4")) {
            echo "<p class='ok'>✅ Database 'crypto_portfolio' berhasil dibuat otomatis!</p>";
            
            $conn2->select_db('crypto_portfolio');
            $sql = "CREATE TABLE IF NOT EXISTS portfolio (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                simbol_koin VARCHAR(20) NOT NULL,
                jumlah_koin DECIMAL(20,8) NOT NULL,
                harga_beli BIGINT UNSIGNED NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            
            if ($conn2->query($sql)) {
                echo "<p class='ok'>✅ Tabel 'portfolio' berhasil dibuat!</p>";
                echo "<p class='ok'>🎉 Setup database selesai! Refresh halaman ini untuk verifikasi.</p>";
            }
        }
        $conn2->close();
    }
} else {
    echo "<p class='ok'>✅ Terhubung ke database 'crypto_portfolio'</p>";
    
    // Cek tabel
    $r = $conn->query("SHOW TABLES LIKE 'portfolio'");
    if ($r && $r->num_rows > 0) {
        echo "<p class='ok'>✅ Tabel 'portfolio' ditemukan</p>";
        $r2 = $conn->query("SELECT COUNT(*) as n FROM portfolio");
        $row = $r2->fetch_assoc();
        echo "<p class='ok'>✅ Jumlah data: {$row['n']} baris</p>";
    } else {
        echo "<p class='warn'>⚠ Tabel 'portfolio' belum ada — membuat otomatis...</p>";
        $sql = "CREATE TABLE IF NOT EXISTS portfolio (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            simbol_koin VARCHAR(20) NOT NULL,
            jumlah_koin DECIMAL(20,8) NOT NULL,
            harga_beli BIGINT UNSIGNED NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        if ($conn->query($sql)) {
            echo "<p class='ok'>✅ Tabel berhasil dibuat!</p>";
        }
    }
    $conn->close();
}

// 4. File structure
echo "<h2>4. File & Folder</h2>";
$files = [
    'index.php'             => 'Homepage',
    'admin/index.php'       => 'Halaman Admin',
    'api/portfolio.php'     => 'API CRUD',
    'config/database.php'   => 'Konfigurasi DB',
    'models/Portfolio.php'  => 'Model Portfolio',
    'css/style.css'         => 'Stylesheet',
    'js/app.js'             => 'JS Homepage',
    'js/admin.js'           => 'JS Admin',
    'js/pwa.js'             => 'PWA Script',
    'manifest.json'         => 'PWA Manifest',
    'service-worker.js'     => 'Service Worker',
    'icons/icon-192.png'    => 'Icon PWA 192px',
    'icons/icon-512.png'    => 'Icon PWA 512px',
];
foreach ($files as $f => $label) {
    $exists = file_exists(__DIR__ . '/' . $f);
    echo "<p class='" . ($exists?'ok':'err') . "'>" . ($exists?'✅':'❌') . " {$label} — <code>{$f}</code></p>";
}

// 5. Mod rewrite
echo "<h2>5. Apache mod_rewrite</h2>";
if (function_exists('apache_get_modules')) {
    $mods = apache_get_modules();
    echo in_array('mod_rewrite', $mods)
        ? "<p class='ok'>✅ mod_rewrite aktif</p>"
        : "<p class='warn'>⚠ mod_rewrite tidak aktif (tidak wajib untuk proyek ini)</p>";
} else {
    echo "<p class='warn'>⚠ Tidak dapat cek modul Apache</p>";
}

echo "<hr style='border-color:#30363d;margin:24px 0'>";
echo "<p>⚡ Jika semua ✅ → <a href='index.php' style='color:#79c0ff'>Buka Homepage</a> | <a href='admin/index.php' style='color:#79c0ff'>Buka Admin</a></p>";
echo "<p style='color:#6e7681;font-size:0.8em;margin-top:16px'>⚠ Hapus file <strong>cek.php</strong> setelah setup selesai!</p>";
