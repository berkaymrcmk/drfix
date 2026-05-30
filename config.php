<?php
$host = 'localhost';
$dbname = 'drfix_db';
$username = 'root';
$password = '';

try {
    // Önce PDO ile MySQL'e bağlanalım (Veritabanı olup olmadığını bilmiyoruz)
    $pdo_setup = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo_setup->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Veritabanını oluştur (eğer yoksa)
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Veritabanına bağlanalım
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>
