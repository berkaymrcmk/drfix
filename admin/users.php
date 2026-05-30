<?php
require_once 'partials/header.php';

if (!is_superadmin()) {
    die("Yetkisiz erişim."); 
}

$message = '';
$error = '';

// Add / Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_user') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $role = $_POST['role'];
        $permissions = $_POST['permissions'] ?? [];
        
        if (empty($username) || empty($password)) {
            $error = 'Kullanıcı adı ve şifre zorunludur.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = 'Bu kullanıcı adı zaten kullanılıyor.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $perms_json = json_encode($permissions);
                
                $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role, permissions_json) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $hash, $role, $perms_json]);
                $message = "Kullanıcı başarıyla eklendi.";
            }
        }
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'delete_user') {
        $del_id = $_POST['user_id'];
        if ($del_id != $_SESSION['user_id']) { 
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$del_id]);
            $message = "Kullanıcı silindi.";
        } else {
            $error = "Kendinizi silemezsiniz.";
        }
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
?>
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2 class="card-title" style="margin:0;">Kullanıcı ve Yetki Yönetimi</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-top:5px;">Sadece Süper Adminler bu sayfayı görebilir. Alt kullanıcılar oluşturup yetkilerini kısıtlayabilirsiniz.</p>
    </div>
</div>

<?php if($message): ?>
    <div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border:1px solid #c3e6cb;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>
<?php if($error): ?>
    <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:4px; margin-bottom:20px; border:1px solid #f5c6cb;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div style="display:grid; grid-template-columns: 1fr 2fr; gap:20px; align-items:start;">
    <!-- Yeni Kullanıcı Ekle Formu -->
    <div class="card" style="margin:0;">
        <h3 class="card-title">Yeni Kullanıcı Ekle</h3>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add_user">
            
            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Şifre</label>
                <input type="text" name="password" class="form-control" required placeholder="Giriş şifresi belirleyin">
            </div>
            <div class="form-group">
                <label>Kullanıcı Rolü</label>
                <select name="role" class="form-control">
                    <option value="editor">Editör (Kısıtlı)</option>
                    <option value="superadmin">Süper Admin (Tam Yetki)</option>
                </select>
                <small style="color:var(--text-muted);">Süper admin seçilirse aşağıdaki izinlerin önemi kalmaz, her yeri görür.</small>
            </div>
            
            <div class="form-group" style="border:1px solid var(--border-light); padding:15px; border-radius:4px; background:var(--bg-tint-soft);">
                <label style="margin-bottom:10px; display:block; border-bottom:1px solid #ddd; padding-bottom:5px;"><strong>Erişim İzinleri (Sadece Editörler İçin)</strong></label>
                <label style="display:flex; align-items:center; gap:8px; margin-bottom:8px; cursor:pointer;">
                    <input type="checkbox" name="permissions[]" value="pages"> Sayfa Düzenleyicileri (Anasayfa, Hakkımızda vs.)
                </label>
                <label style="display:flex; align-items:center; gap:8px; margin-bottom:8px; cursor:pointer;">
                    <input type="checkbox" name="permissions[]" value="blogs"> Blog Yönetimi
                </label>
                <label style="display:flex; align-items:center; gap:8px; margin-bottom:8px; cursor:pointer;">
                    <input type="checkbox" name="permissions[]" value="hr"> İnsan Kaynakları
                </label>
                <label style="display:flex; align-items:center; gap:8px; margin-bottom:8px; cursor:pointer;">
                    <input type="checkbox" name="permissions[]" value="products"> Ürünler
                </label>
                <label style="display:flex; align-items:center; gap:8px; margin-bottom:8px; cursor:pointer;">
                    <input type="checkbox" name="permissions[]" value="messages"> Gelen Mesajlar
                </label>
                <label style="display:flex; align-items:center; gap:8px; margin-bottom:0; cursor:pointer;">
                    <input type="checkbox" name="permissions[]" value="settings"> Ayarlar (İletişim & Genel)
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Kullanıcıyı Oluştur</button>
        </form>
    </div>
    
    <!-- Kullanıcı Listesi -->
    <div class="card" style="margin:0;">
        <h3 class="card-title">Mevcut Kullanıcılar</h3>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr>
                        <th style="padding:10px; border-bottom:2px solid var(--border-light);">ID</th>
                        <th style="padding:10px; border-bottom:2px solid var(--border-light);">Kullanıcı Adı</th>
                        <th style="padding:10px; border-bottom:2px solid var(--border-light);">Rol</th>
                        <th style="padding:10px; border-bottom:2px solid var(--border-light);">Yetkiler</th>
                        <th style="padding:10px; border-bottom:2px solid var(--border-light); text-align:right;">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td style="padding:10px; border-bottom:1px solid var(--border-light);"><?= $u['id'] ?></td>
                        <td style="padding:10px; border-bottom:1px solid var(--border-light);"><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                        <td style="padding:10px; border-bottom:1px solid var(--border-light);">
                            <?php if($u['role'] === 'superadmin'): ?>
                                <span style="background:var(--accent); color:white; padding:2px 6px; border-radius:4px; font-size:12px;">Süper Admin</span>
                            <?php else: ?>
                                <span style="background:#e9ecef; color:#495057; padding:2px 6px; border-radius:4px; font-size:12px;">Editör</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:10px; border-bottom:1px solid var(--border-light); font-size:13px; color:var(--text-muted);">
                            <?php 
                            if ($u['role'] === 'superadmin') {
                                echo "Tam Yetki";
                            } else {
                                $p = json_decode($u['permissions_json'], true) ?? [];
                                echo empty($p) ? 'Yetki Yok' : implode(', ', $p);
                            }
                            ?>
                        </td>
                        <td style="padding:10px; border-bottom:1px solid var(--border-light); text-align:right;">
                            <?php if($u['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?');">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-outline" style="color:red; border-color:red; padding:4px 8px; font-size:12px;">Sil</button>
                            </form>
                            <?php else: ?>
                                <span style="font-size:12px; color:var(--text-muted);">Siz</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
