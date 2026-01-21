<?php
// Test koneksi database menggunakan mysqli
$hostname = 'localhost';
$username = 'root';  // Sesuaikan dengan username database Anda
$password = '';      // Sesuaikan dengan password database Anda
$database = '';      // Sesuaikan dengan nama database Anda

echo "<h2>Test Koneksi Database</h2>";
echo "<hr>";

// Coba koneksi
$conn = @new mysqli($hostname, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    echo "❌ <strong>GAGAL TERKONEKSI</strong><br>";
    echo "Error: " . $conn->connect_error . "<br>";
    echo "Error Code: " . $conn->connect_errno . "<br>";
} else {
    echo "✅ <strong>BERHASIL TERKONEKSI</strong><br>";
    echo "Host: " . $hostname . "<br>";
    echo "Database: " . ($database ? $database : '(tidak ada database dipilih)') . "<br>";
    echo "Server Version: " . $conn->server_info . "<br>";
    echo "Protocol Version: " . $conn->protocol_version . "<br>";
    $conn->close();
}

echo "<hr>";
echo "<p><strong>Catatan:</strong> Jangan lupa isi konfigurasi database di <code>application/config/database.php</code></p>";
?>
