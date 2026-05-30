<?php
// admin/partials/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr.Fix Admin Paneli</title>
    <link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
    
    <!-- Quill.js Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
</head>
<body>

<aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-brand">
        <a href="index.php">
            <img src="../assets/logo.png" alt="Dr.Fix Admin">
        </a>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Yönetim Paneli Ana Sayfası</a>
        
        <?php 
        $pageFiles = ['homepage.php', 'about.php', 'policies.php', 'blogs.php', 'blog-edit.php', 'hr.php'];
        $isPageActive = in_array(basename($_SERVER['PHP_SELF']), $pageFiles);
        
        // Sadece 'pages', 'blogs' veya 'hr' yetkilerinden birine sahipse bu menüyü görsün
        if (has_permission('pages') || has_permission('blogs') || has_permission('hr')):
        ?>
        <div class="has-submenu <?= $isPageActive ? 'open' : '' ?>">
            <a href="#" onclick="this.parentElement.classList.toggle('open'); return false;" class="<?= $isPageActive ? 'active' : '' ?>">
                Sayfa Düzenleyicileri <span class="arrow">▼</span>
            </a>
            <div class="submenu">
                <?php if(has_permission('pages')): ?>
                <a href="homepage.php" class="<?= basename($_SERVER['PHP_SELF']) == 'homepage.php' ? 'active' : '' ?>">Anasayfa Yönetimi</a>
                <a href="about.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">Hakkımızda Yönetimi</a>
                <a href="policies.php" class="<?= basename($_SERVER['PHP_SELF']) == 'policies.php' ? 'active' : '' ?>">Politikalar & Sertifikalar</a>
                <?php endif; ?>
                
                <?php if(has_permission('blogs')): ?>
                <a href="blogs.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['blogs.php', 'blog-edit.php']) ? 'active' : '' ?>">Blog Yönetimi</a>
                <?php endif; ?>
                
                <?php if(has_permission('hr')): ?>
                <a href="hr.php" class="<?= basename($_SERVER['PHP_SELF']) == 'hr.php' ? 'active' : '' ?>">İnsan Kaynakları</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if(has_permission('products')): ?>
        <a href="products.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['products.php', 'product-edit.php']) ? 'active' : '' ?>">Ürünler</a>
        <?php endif; ?>
        
        <?php if(has_permission('messages')): ?>
        <a href="messages.php" class="<?= basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : '' ?>">Gelen Mesajlar</a>
        <?php endif; ?>
        
        <?php if(has_permission('settings')): ?>
        <a href="contact.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">İletişim Ayarları</a>
        <a href="settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">Genel Ayarlar</a>
        <?php endif; ?>
        
        <?php if(is_superadmin()): ?>
        <hr style="border:none; border-top:1px solid var(--border-light); margin:15px 20px;">
        <!-- İleriki adımlar için placeholderlar -->
        <a href="users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">Kullanıcı Yönetimi</a>
        <a href="logs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'logs.php' ? 'active' : '' ?>">İşlem Geçmişi (Geri Al)</a>
        <?php endif; ?>
    </nav>
</aside>

<main class="admin-main">
    <header class="admin-header">
        <div style="display:flex; align-items:center;">
            <button class="hamburger-btn" onclick="toggleSidebar()" aria-label="Menüyü Aç/Kapat">☰</button>
            <strong>Hoşgeldiniz, <?= htmlspecialchars($_SESSION['username'] ?? 'Yönetici') ?></strong>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="../index.php" target="_blank" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Siteyi Gör</a>
            <a href="logout.php" class="btn" style="padding: 6px 12px; font-size: 13px; color:red; border:1px solid red; background:transparent;">Çıkış Yap</a>
        </div>
    </header>
    <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>
    <div class="admin-content">
        <script>
            function toggleSidebar() {
                document.getElementById('admin-sidebar').classList.toggle('sidebar-open');
                document.body.classList.toggle('sidebar-open-body');
            }
        </script>
