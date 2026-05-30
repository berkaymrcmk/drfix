<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 3 Dakika (180 Saniye) Hareketsizlik Kontrolü
$timeout_duration = 180;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time(); // Her sayfa yenilemesinde süreyi sıfırla

// Global role ve permission helper'ları
function is_superadmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'superadmin';
}

function has_permission($module) {
    if (is_superadmin()) return true;
    
    $perms = $_SESSION['user_permissions'] ?? [];
    if (in_array('all', $perms)) return true;
    
    return in_array($module, $perms);
}

// Bulunulan sayfanın erişim izni kontrolü
$currentPage = basename($_SERVER['PHP_SELF']);

// Sayfaların hangi modüle ait olduğu haritası
$pageModules = [
    'index.php' => 'dashboard',
    'homepage.php' => 'pages',
    'about.php' => 'pages',
    'policies.php' => 'pages',
    'products.php' => 'products',
    'product-edit.php' => 'products',
    'blogs.php' => 'blogs',
    'blog-edit.php' => 'blogs',
    'hr.php' => 'hr',
    'messages.php' => 'messages',
    'contact.php' => 'settings',
    'settings.php' => 'settings',
    'users.php' => 'users', // Sadece superadmin
    'logs.php' => 'superadmin_only', // Sadece superadmin
];

if ($currentPage !== 'login.php' && $currentPage !== 'logout.php') {
    $reqModule = $pageModules[$currentPage] ?? null;
    
    if ($reqModule === 'superadmin_only' || $reqModule === 'users') {
        if (!is_superadmin()) {
            die("<div style='padding:50px; text-align:center; font-family:sans-serif;'><h2>Yetki Hatası</h2><p>Bu sayfayı görüntülemeye yetkiniz yok.</p><a href='index.php'>Panele Dön</a></div>");
        }
    } elseif ($reqModule !== 'dashboard' && $reqModule !== null) {
        if (!has_permission($reqModule)) {
            die("<div style='padding:50px; text-align:center; font-family:sans-serif;'><h2>Erişim Engellendi</h2><p>Bu modüle (<b>{$reqModule}</b>) erişim yetkiniz bulunmuyor.</p><a href='index.php'>Panele Dön</a></div>");
        }
    }
}
?>
