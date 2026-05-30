<?php
session_start();
require_once '../config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$warning = '';

if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    $warning = 'Güvenliğiniz için 3 dakika işlem yapmadığınız için oturumunuz kapatıldı. Lütfen tekrar giriş yapın.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_permissions'] = json_decode($user['permissions_json'], true) ?? [];
            
            // Log entry
            $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'login', ?, '')");
            $logStmt->execute(["{$user['username']} sisteme giriş yaptı", $user['id']]);
            
            header("Location: index.php");
            exit;
        } else {
            $error = 'Geçersiz kullanıcı adı veya şifre.';
        }
    } else {
        $error = 'Lütfen tüm alanları doldurun.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | Dr.Fix Admin Paneli</title>
    <link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
    <style>
        body { display:flex; align-items:center; justify-content:center; height:100vh; background-color: var(--bg-body); margin:0; }
        .login-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 400px; border: 1px solid var(--border-light); }
        .login-logo { text-align: center; margin-bottom: 30px; }
        .login-logo img { max-height: 50px; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="login-logo">
        <img src="../assets/logo.png" alt="Dr.Fix">
    </div>
    
    <h2 style="text-align:center; font-family:var(--font-heading); margin-bottom:20px;">Yönetim Paneli Girişi</h2>
    
    <?php if($error): ?>
        <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:4px; margin-bottom:20px; text-align:center; font-size:14px; border:1px solid #f5c6cb;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <?php if($warning): ?>
        <div style="background:#fff3cd; color:#856404; padding:10px; border-radius:4px; margin-bottom:20px; text-align:center; font-size:14px; border:1px solid #ffeeba;">
            <?= htmlspecialchars($warning) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Kullanıcı Adı</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px; font-size:16px;">Giriş Yap</button>
    </form>
    
    <div style="text-align:center; margin-top:20px; font-size:12px; color:var(--text-muted);">
        <a href="../index.php" style="color:var(--text-muted); text-decoration:none;">&larr; Siteye Dön</a>
    </div>
</div>

</body>
</html>
