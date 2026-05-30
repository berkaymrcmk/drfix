<?php
require_once 'partials/header.php';

// Form gönderildiğinde verileri kaydet
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // SEO Kayıt
    if (isset($_POST['action']) && $_POST['action'] === 'save_seo') {
        $seo_title = $_POST['seo_title'] ?? '';
        $seo_desc = $_POST['seo_description'] ?? '';
        $seo_keywords = $_POST['seo_keywords'] ?? '';
        
        // --- LOG İŞLEMİ (Değişiklikten önceki hali yedekle) ---
        $pageData = $pdo->query("SELECT * FROM pages WHERE slug = 'anasayfa'")->fetch(PDO::FETCH_ASSOC);
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, old_data) VALUES (?, 'seo_anasayfa', ?)");
        $logStmt->execute(['Anasayfa SEO ayarları güncellendi', json_encode($pageData, JSON_UNESCAPED_UNICODE)]);
        // ----------------------------------------------------
        
        $stmt = $pdo->prepare("UPDATE pages SET seo_title = ?, seo_description = ?, seo_keywords = ? WHERE slug = 'anasayfa'");
        $stmt->execute([$seo_title, $seo_desc, $seo_keywords]);
        $message = "SEO ayarları başarıyla kaydedildi.";
    }
    
    // İçerik Kayıt
    if (isset($_POST['action']) && $_POST['action'] === 'save_content') {
        // Hero Section
        $keys = [
            'home_hero_eyebrow', 'home_hero_title', 'home_hero_desc',
            'home_hero_btn1_text', 'home_hero_btn1_link',
            'home_hero_btn2_text', 'home_hero_btn2_link',
            'home_hero_badge_label', 'home_hero_badge_title',
            'home_about_eyebrow', 'home_about_title', 'home_about_desc'
        ];
        
        // --- LOG İŞLEMİ (Değişiklikten önceki hali yedekle) ---
        $settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'home_%'")->fetchAll();
        $oldData = [];
        foreach ($settingsRaw as $row) {
            $oldData[$row['setting_key']] = $row['setting_value'];
        }
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, old_data) VALUES (?, 'settings', ?)");
        $logStmt->execute(['Anasayfa İçerikleri güncellendi', json_encode($oldData, JSON_UNESCAPED_UNICODE)]);
        // ----------------------------------------------------
        
        $update = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                $update->execute([$_POST[$k], $k]);
            }
        }
        
        // Görsel Yükleme İşlemi (Hero Section)
        if (isset($_FILES['home_hero_image_file']) && $_FILES['home_hero_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Dosya adını temizle ve zaman damgası ekle
            $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['home_hero_image_file']['name']));
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['home_hero_image_file']['tmp_name'], $targetPath)) {
                $dbPath = 'uploads/' . $fileName;
                $updateImage = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'home_hero_image'");
                $updateImage->execute([$dbPath]);
            }
        }
        
        $message = "Anasayfa içerikleri başarıyla kaydedildi.";
    }
}

// Mevcut Verileri Çek
$page = $pdo->query("SELECT * FROM pages WHERE slug = 'anasayfa'")->fetch();

$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'home_%'")->fetchAll();
$settings = [];
foreach ($settingsRaw as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div style="display:flex; justify-content:space-between; align-items:center;">
    <h2 class="card-title">Anasayfa Yönetimi</h2>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<div class="tabs">
    <div class="tab-link active" data-tab="tab-content">İçerik Yönetimi</div>
    <div class="tab-link" data-tab="tab-seo">SEO & Yapay Zeka</div>
</div>

<!-- İÇERİK SEKRESİ -->
<div class="tab-content active" id="tab-content">
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save_content">
        
        <div class="card">
            <h3 class="card-title">Sitenin Açılış Ekranı (En Üst Kısım)</h3>
            <p style="color:var(--text-muted); margin-bottom:20px; margin-top:-10px;">Ziyaretçiler siteye girdiğinde ilk gördükleri yazıları ve butonları buradan değiştirebilirsiniz.</p>
            <div class="form-group">
                <label>Ana Başlığın Üstündeki Ufak Yazı</label>
                <input type="text" name="home_hero_eyebrow" class="form-control" value="<?= htmlspecialchars($settings['home_hero_eyebrow'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Büyük Ana Slogan</label>
                <input type="text" name="home_hero_title" class="form-control" value="<?= htmlspecialchars($settings['home_hero_title'] ?? '') ?>">
                <small style="color:var(--text-muted)">İpucu: "bağlayan" gibi bir kelimenin rengini vurgulamak için o kelimeyi &lt;span class="accent"&gt;bağlayan&lt;/span&gt; şeklinde yazabilirsiniz.</small>
            </div>
            <div class="form-group">
                <label>Sloganın Altındaki Açıklama Cümlesi</label>
                <textarea name="home_hero_desc" class="form-control" rows="3"><?= htmlspecialchars($settings['home_hero_desc'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Açılış Ekranı Görseli (Sağ Taraftaki Resim)</label>
                <?php if (!empty($settings['home_hero_image'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="../<?= htmlspecialchars($settings['home_hero_image']) ?>" alt="Mevcut Görsel" style="max-height:100px; border-radius:4px; border:1px solid #dee2e6; padding: 4px; background: #fff;">
                    </div>
                <?php endif; ?>
                <input type="file" name="home_hero_image_file" class="form-control" accept="image/*">
                <small style="color:var(--text-muted)">İpucu: Yeni bir resim yüklerseniz, mevcut olan otomatik olarak değişir. (Önerilen formatlar: JPG, PNG, WEBP)</small>
            </div>
            
            <div style="display:flex; gap:20px;">
                <div class="form-group" style="flex:1;">
                    <label>Mavi Butonun Yazısı (Örn: Ürün Kataloğu)</label>
                    <input type="text" name="home_hero_btn1_text" class="form-control" value="<?= htmlspecialchars($settings['home_hero_btn1_text'] ?? '') ?>">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Mavi Butona Tıklanınca Gidilecek Sayfa</label>
                    <input type="text" name="home_hero_btn1_link" class="form-control" value="<?= htmlspecialchars($settings['home_hero_btn1_link'] ?? '') ?>">
                </div>
            </div>
            
            <div style="display:flex; gap:20px;">
                <div class="form-group" style="flex:1;">
                    <label>İkinci Butonun Yazısı (Örn: Teklif Al)</label>
                    <input type="text" name="home_hero_btn2_text" class="form-control" value="<?= htmlspecialchars($settings['home_hero_btn2_text'] ?? '') ?>">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>İkinci Butona Tıklanınca Gidilecek Sayfa</label>
                    <input type="text" name="home_hero_btn2_link" class="form-control" value="<?= htmlspecialchars($settings['home_hero_btn2_link'] ?? '') ?>">
                </div>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">Hakkımızda Bölümü (Sitenin Ortasındaki Şerit)</h3>
            <p style="color:var(--text-muted); margin-bottom:20px; margin-top:-10px;">Firmanızı kısaca tanıttığınız bu bölümdeki yazıları buradan yönetebilirsiniz.</p>
            <div class="form-group">
                <label>Ufak Başlık (Örn: Hakkımızda)</label>
                <input type="text" name="home_about_eyebrow" class="form-control" value="<?= htmlspecialchars($settings['home_about_eyebrow'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Hakkımızda Ana Başlığı</label>
                <input type="text" name="home_about_title" class="form-control" value="<?= htmlspecialchars($settings['home_about_title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Detaylı Açıklama (Kalın, italik yapabilir ve madde ekleyebilirsiniz)</label>
                <!-- Gizli textarea form gönderimi için -->
                <textarea name="home_about_desc" id="home_about_desc_input" style="display:none;"><?= htmlspecialchars($settings['home_about_desc'] ?? '') ?></textarea>
                <!-- Quill Editor Konteyneri -->
                <div id="editor-container" style="height: 150px; background: #fff;"></div>
            </div>
        </div>

        <div style="padding: 20px 0; border-top: 1px solid #dee2e6; margin-top: 20px;">
            <button type="submit" class="btn btn-primary" onclick="syncEditor()" style="font-size: 16px; padding: 12px 30px;">Kaydet ve Sitede Güncelle</button>
        </div>
    </form>
</div>

<!-- SEO SEKRESİ -->
<div class="tab-content" id="tab-seo">
    <div class="card">
        <h3 class="card-title">SEO Ayarları</h3>
        
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_seo">
            
            <div class="form-group">
                <label>Sitenizin Başlığı (Google'da Mavi Renkle Görünen İsim)</label>
                <input type="text" name="seo_title" id="seo_title" class="form-control" value="<?= htmlspecialchars($page['seo_title'] ?? '') ?>">
                <small style="color:var(--text-muted)">Örn: Dr.Fix | Profesyonel Mastik ve Yapıştırıcı Sistemleri</small>
            </div>
            <div class="form-group">
                <label>Sitenizin Kısa Açıklaması (Google'da Başlığın Altında Görünen Metin)</label>
                <textarea name="seo_description" id="seo_description" class="form-control" rows="3"><?= htmlspecialchars($page['seo_description'] ?? '') ?></textarea>
                <small style="color:var(--text-muted)">Sitenizi anlatan 1-2 cümlelik özet bir metin yazın.</small>
            </div>
            <div class="form-group">
                <label>Arama Kelimeleri (Kullanıcılar neleri arattığında siteniz çıksın?)</label>
                <input type="text" name="seo_keywords" id="seo_keywords" class="form-control" value="<?= htmlspecialchars($page['seo_keywords'] ?? '') ?>">
                <small style="color:var(--text-muted)">Kelimelerin arasına virgül koyun. Örn: silikon, mastik, sprey boya</small>
            </div>
            
            <button type="submit" class="btn btn-primary">SEO Ayarlarını Kaydet</button>
        </form>
    </div>
</div>

<script>
// Quill Editor Init
var quill = new Quill('#editor-container', {
    theme: 'snow',
    placeholder: 'Hakkımızda metnini buraya yazın...'
});

// Load existing content into editor
var existingContent = document.getElementById('home_about_desc_input').value;
quill.clipboard.dangerouslyPasteHTML(existingContent);

// Sync editor content before form submit
function syncEditor() {
    document.getElementById('home_about_desc_input').value = quill.root.innerHTML;
}


</script>

<?php
require_once 'partials/footer.php';
?>
