<?php
// Script sekali pakai untuk setup database User
require_once 'app/config/config.php';

try {
    $conn = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Buat Tabel Users
    $query = "CREATE TABLE IF NOT EXISTS `users` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `nama` varchar(100) NOT NULL,
      `username` varchar(50) NOT NULL,
      `password` varchar(255) NOT NULL,
      `role` enum('Admin','Staff','User') NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $conn->exec($query);

    // 2. Siapkan Password Enkripsi (Bcrypt)
    $passAdmin = password_hash('admin123', PASSWORD_BCRYPT);
    $passStaff = password_hash('staff123', PASSWORD_BCRYPT);
    $passUser  = password_hash('user123', PASSWORD_BCRYPT);

    // 3. Masukkan Data Dummy
    $conn->exec("INSERT IGNORE INTO `users` (`nama`, `username`, `password`, `role`) VALUES
    ('Administrator Pusat', 'admin', '$passAdmin', 'Admin'),
    ('Staff Koperasi', 'staff', '$passStaff', 'Staff'),
    ('Anggota Koperasi', 'user', '$passUser', 'User')");

    echo "<div style='font-family:sans-serif; padding:20px;'>";
    echo "<h2 style='color:green;'>Berhasil! Tabel Users sudah dibuat.</h2>";
    echo "<b>Silakan login menggunakan:</b><br><br>";
    echo "Username: <b>admin</b> | Password: <b>admin123</b><br>";
    echo "Username: <b>staff</b> | Password: <b>staff123</b><br>";
    echo "Username: <b>user</b> | Password: <b>user123</b><br><br>";
    echo "<a href='index.php?url=auth'>Klik di sini untuk menuju halaman Login</a>";
    echo "</div>";

} catch(PDOException $e) {
    echo "Gagal membuat tabel: " . $e->getMessage();
}