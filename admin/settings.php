<?php
require_once 'partials/header.php';

// Form gönderildiyse ayarları güncelle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_settings') {
    $keys = [
        'site_title', 'site_desc', 'footer_blurb',
        'contact_phone', 'contact_address', 'contact_hours',
        'social_linkedin', 'social_instagram', 'social_youtube'
    ];
    
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$_POST[$key], $key]);
            
            // Eğer key yoksa insert et
            if ($stmt->rowCount() == 0) {
                $chk = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = ?");
                $chk->execute([$key]);
                if ($chk->fetchColumn() == 0) {
                    $ins = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
                    $ins->execute([$key, $_POST[$key]]);
                }
            }
        }
    }
    
    // İşlem Geçmişine (Log) Kaydet
    $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, ?, ?, ?)");
    $logStmt->execute(["Genel Site Ayarları Güncellendi", "settings_update", 0, ""]);
    
    $message = "Genel ayarlar başarıyla güncellendi.";
}

// Tüm ayarları veritabanından çek
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Eğer yeni key'ler yoksa boş string ata
$keys = [
    'site_title', 'site_desc', 'footer_blurb',
    'contact_phone', 'contact_address', 'contact_hours',
    'social_linkedin', 'social_instagram', 'social_youtube'
];
foreach ($keys as $k) {
    if (!isset($settings[$k])) $settings[$k] = '';
}
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2 class="card-title" style="margin:0;">Genel Site Ayarları</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-top:5px;">Sitenin alt bilgi, iletişim numaraları ve sosyal medya bağlantılarını buradan yönetebilirsiniz.</p>
    </div>
</div>

<?php if(isset($message)): ?>
    <div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border:1px solid #c3e6cb;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="action" value="update_settings">
    
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-bottom:20px;">
        <!-- SEO & Marka -->
        <div class="card" style="margin:0;">
            <h3 class="card-title">SEO & Marka Ayarları</h3>
            
            <div class="form-group">
                <label>Site Başlığı (Title) Eki</label>
                <input type="text" name="site_title" class="form-control" value="<?= htmlspecialchars($settings['site_title']) ?>" placeholder="Örn: Dr.Fix | Yapı Kimyasalları">
            </div>
            <div class="form-group">
                <label>Varsayılan Meta Açıklaması (Description)</label>
                <textarea name="site_desc" class="form-control" rows="3"><?= htmlspecialchars($settings['site_desc']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Alt Kısım (Footer) Kısa Yazısı</label>
                <textarea name="footer_blurb" class="form-control" rows="3" placeholder="2008'den beri inşaat, cam, denizcilik..."><?= htmlspecialchars($settings['footer_blurb']) ?></textarea>
            </div>
        </div>
        
        <!-- İletişim Bilgileri -->
        <div class="card" style="margin:0;">
            <h3 class="card-title">Genel İletişim & Sosyal Medya</h3>
            <p style="font-size:13px; color:var(--text-muted); margin-bottom:15px;">Bu bilgiler sitenin üst (topbar) ve alt (footer) kısımlarında otomatik olarak güncellenir.</p>
            
            <div class="form-group">
                <label>Ana Telefon Numarası</label>
                <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($settings['contact_phone']) ?>">
            </div>
            <div class="form-group">
                <label>Açık Adres</label>
                <textarea name="contact_address" class="form-control" rows="2"><?= htmlspecialchars($settings['contact_address']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Çalışma Saatleri</label>
                <input type="text" name="contact_hours" class="form-control" value="<?= htmlspecialchars($settings['contact_hours']) ?>">
            </div>
            
            <hr style="margin:20px 0; border:none; border-top:1px solid var(--border-light);">
            
            <div class="form-group">
                <label>LinkedIn URL</label>
                <input type="url" name="social_linkedin" class="form-control" value="<?= htmlspecialchars($settings['social_linkedin']) ?>">
            </div>
            <div class="form-group">
                <label>Instagram URL</label>
                <input type="url" name="social_instagram" class="form-control" value="<?= htmlspecialchars($settings['social_instagram']) ?>">
            </div>
            <div class="form-group">
                <label>YouTube URL</label>
                <input type="url" name="social_youtube" class="form-control" value="<?= htmlspecialchars($settings['social_youtube']) ?>">
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary" style="padding:15px 30px; font-size:16px; width:100%; justify-content:center;">Tüm Ayarları Kaydet</button>
</form>

<?php require_once 'partials/footer.php'; ?>
