<?php
require_once '../config.php';

try {
    // Tabloyu oluştur
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'editor',
        permissions_json TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // Superadmin eklendi mi kontrol et
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('drfix2026', PASSWORD_DEFAULT);
        // Tüm izinler (süper admin için aslında role=superadmin yeterli ama genelde json full olur)
        $permissions = json_encode(['all']);
        
        $insert = $pdo->prepare("INSERT INTO users (username, password_hash, role, permissions_json) VALUES (?, ?, ?, ?)");
        $insert->execute(['admin', $hash, 'superadmin', $permissions]);
        echo "Users tablosu oluşturuldu ve 'admin' kullanıcısı (şifre: drfix2026) başarıyla eklendi.\n";
    } else {
        echo "Users tablosu zaten var ve 'admin' kullanıcısı mevcut.\n";
    }
} catch (PDOException $e) {
    die("Hata: " . $e->getMessage());
}
?>
