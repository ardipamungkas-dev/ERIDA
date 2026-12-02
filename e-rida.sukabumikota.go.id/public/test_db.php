<?php
/**
 * DIAGNOSTIC SCRIPT - CEK KONEKSI DB & LINGKUNGAN ENV
 * Gunakan skrip ini untuk menemukan alasan kenapa Laravel membaca 'root@localhost'
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<style>
    body { font-family: sans-serif; line-height: 1.6; padding: 20px; color: #333; }
    .status { padding: 10px; border-radius: 5px; margin-bottom: 10px; font-weight: bold; }
    .ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .err { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .info { background: #e2e3e5; color: #383d41; border: 1px solid #d6d8d9; }
    code { background: #eee; padding: 2px 5px; border-radius: 3px; }
</style>";

echo "<h1>🔍 Diagnostik Sistem E-Rida</h1>";

// 1. Cek File .env
$envPath = __DIR__ . '/../.env';
echo "<h3>1. Pemeriksaan File .env</h3>";
if (file_exists($envPath)) {
    $perms = substr(sprintf('%o', fileperms($envPath)), -3);
    $owner = function_exists('posix_getpwuid') ? posix_getpwuid(fileowner($envPath))['name'] : 'Unknown';
    
    echo "<div class='status ok'>✅ File .env ditemukan.</div>";
    echo "<ul>
            <li>Lokasi: <code>$envPath</code></li>
            <li>Izin (Permission): <code>$perms</code> (Disarankan: 644)</li>
            <li>Pemilik (Owner): <code>$owner</code> (Disarankan: www)</li>
          </ul>";

    $content = file_get_contents($envPath);
    if (strpos($content, 'DB_DATABASE=erida') !== false) {
        echo "<div class='status ok'>✅ Konten .env (erida) terbaca secara fisik.</div>";
    } else {
        echo "<div class='status err'>❌ Konten .env berbeda dengan yang diharapkan. Silakan periksa isi file.</div>";
    }
} else {
    echo "<div class='status err'>❌ File .env TIDAK ditemukan! Laravel tidak bisa membaca konfigurasi.</div>";
}

// 2. Cek Pembatasan Keamanan (open_basedir / .user.ini)
echo "<h3>2. Keamanan & Pembatasan Folder</h3>";
$userIni = __DIR__ . '/.user.ini';
if (file_exists($userIni)) {
    echo "<div class='status err'>❌ File <code>.user.ini</code> ditemukan di folder public!</div>";
    echo "<p>⚠️ Ini seringkali penyebab 'Access Denied'. File ini mengunci PHP agar tidak bisa melihat file <code>.env</code> di luar folder public. <b>Saran: Hapus file ini melalui aaPanel.</b></p>";
} else {
    echo "<div class='status ok'>✅ Tidak ada file .user.ini yang membatasi akses.</div>";
}

$openBasedir = ini_get('open_basedir');
if ($openBasedir) {
    echo "<div class='status info'>ℹ️ open_basedir aktif: <code>$openBasedir</code></div>";
} else {
    echo "<div class='status ok'>✅ open_basedir tidak membatasi akses (OFF).</div>";
}

// 3. Test Koneksi Manual menggunakan data dari .env
echo "<h3>3. Test Koneksi Manual (PDO)</h3>";
$host = '127.0.0.1';
$db   = 'erida';
$user = 'erida';
$pass = 'rRGyzcFhPmRWwS8s';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
    echo "<div class='status ok'>✅ KONEKSI MANUAL BERHASIL! User dan Password database valid.</div>";
} catch (PDOException $e) {
    echo "<div class='status err'>❌ KONEKSI MANUAL GAGAL: " . $e->getMessage() . "</div>";
    echo "<p>Periksa kembali tab 'Database' di aaPanel Anda untuk memastikan username dan password sudah tepat.</p>";
}

// 4. Cek Fungsi Lingkungan PHP
echo "<h3>4. Pembacaan Variabel Lingkungan</h3>";
putenv("TEST_VAR=Berhasil");
if (getenv("TEST_VAR") == "Berhasil") {
    echo "<div class='status ok'>✅ Fungsi getenv/putenv aktif.</div>";
} else {
    echo "<div class='status err'>❌ Fungsi getenv/putenv dinonaktifkan di php.ini (disable_functions).</div>";
}

echo "<h4>Nilai yang dibaca sistem saat ini:</h4>";
echo "<ul>
        <li>DB_DATABASE: <code>" . (getenv('DB_DATABASE') ?: '<span style="color:red">NULL / Tidak Terbaca</span>') . "</code></li>
        <li>DB_USERNAME: <code>" . (getenv('DB_USERNAME') ?: '<span style="color:red">NULL / Tidak Terbaca</span>') . "</code></li>
      </ul>";

if (!getenv('DB_DATABASE')) {
    echo "<p style='color:red'><b>Kesimpulan:</b> PHP tidak bisa menarik data dari file .env. Pastikan 'anti-XSS attack' di aaPanel dimatikan dan folder bootstrap/cache/config.php sudah dihapus.</p>";
}
?>