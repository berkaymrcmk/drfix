<?php
require_once 'partials/header.php';

// Fetch current settings
$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'about_%'")->fetchAll();
$s = [];
foreach ($settingsRaw as $row) {
    $s[$row['setting_key']] = $row['setting_value'];
}

// Decode JSONs
$stats = json_decode($s['about_stats_json'] ?? '[]', true);
$values = json_decode($s['about_values_json'] ?? '[]', true);
$timeline = json_decode($s['about_timeline_json'] ?? '[]', true);
$team = json_decode($s['about_team_json'] ?? '[]', true);
$certs = json_decode($s['about_certs_json'] ?? '[]', true);

if (!is_array($stats)) $stats = [];
if (!is_array($values)) $values = [];
if (!is_array($timeline)) $timeline = [];
if (!is_array($team)) $team = [];
if (!is_array($certs)) $certs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // LOGGING
    $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, old_data) VALUES (?, 'settings', ?)");
    $logStmt->execute(['Hakkımızda sayfası güncellendi', json_encode($s, JSON_UNESCAPED_UNICODE)]);

    // Handle Image Upload
    $imagePath = $s['about_intro_image'] ?? '';
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    if (isset($_FILES['about_intro_image']) && $_FILES['about_intro_image']['error'] === UPLOAD_ERR_OK) {
        $fileName = time() . '_about_' . preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['about_intro_image']['name']));
        if (move_uploaded_file($_FILES['about_intro_image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = 'uploads/' . $fileName;
        }
    }

    // Prepare arrays
    $newStats = [];
    if (isset($_POST['stat_n']) && is_array($_POST['stat_n'])) {
        foreach ($_POST['stat_n'] as $i => $v) {
            if (trim($v) !== '') {
                $newStats[] = [
                    'num' => trim($v),
                    'unit' => trim($_POST['stat_u'][$i]),
                    'label' => trim($_POST['stat_l'][$i])
                ];
            }
        }
    }

    $newValues = [];
    if (isset($_POST['val_n']) && is_array($_POST['val_n'])) {
        foreach ($_POST['val_n'] as $i => $v) {
            if (trim($v) !== '') {
                $newValues[] = [
                    'num' => trim($v),
                    'title' => trim($_POST['val_t'][$i]),
                    'desc' => trim($_POST['val_d'][$i])
                ];
            }
        }
    }

    $newTimeline = [];
    if (isset($_POST['tl_y']) && is_array($_POST['tl_y'])) {
        foreach ($_POST['tl_y'] as $i => $v) {
            if (trim($v) !== '') {
                $newTimeline[] = [
                    'year' => trim($v),
                    'title' => trim($_POST['tl_t'][$i]),
                    'desc' => trim($_POST['tl_d'][$i])
                ];
            }
        }
    }

    $newTeam = [];
    if (isset($_POST['tm_n']) && is_array($_POST['tm_n'])) {
        foreach ($_POST['tm_n'] as $i => $name) {
            if (trim($name) !== '') {
                $photoPath = $_POST['tm_old_photo'][$i] ?? '';
                
                // Handle individual team photo upload
                if (isset($_FILES['tm_photo']['error'][$i]) && $_FILES['tm_photo']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext = pathinfo($_FILES['tm_photo']['name'][$i], PATHINFO_EXTENSION);
                    $fileName = time() . '_team_' . $i . '_' . rand(100,999) . '.' . $ext;
                    if (move_uploaded_file($_FILES['tm_photo']['tmp_name'][$i], $uploadDir . $fileName)) {
                        $photoPath = 'uploads/' . $fileName;
                    }
                }
                
                $newTeam[] = [
                    'initials' => trim($_POST['tm_i'][$i] ?? ''),
                    'name' => trim($name),
                    'role' => trim($_POST['tm_r'][$i] ?? ''),
                    'image' => $photoPath
                ];
            }
        }
    }

    $newCerts = [];
    if (isset($_POST['ct_t']) && is_array($_POST['ct_t'])) {
        foreach ($_POST['ct_t'] as $i => $v) {
            if (trim($v) !== '') {
                $newCerts[] = [
                    'title' => trim($v),
                    'desc' => trim($_POST['ct_d'][$i])
                ];
            }
        }
    }

    // Simple fields
    $updates = [
        'about_hero_title' => $_POST['about_hero_title'] ?? '',
        'about_hero_desc' => $_POST['about_hero_desc'] ?? '',
        'about_intro_eyebrow' => $_POST['about_intro_eyebrow'] ?? '',
        'about_intro_title' => $_POST['about_intro_title'] ?? '',
        'about_intro_desc1' => $_POST['about_intro_desc1'] ?? '',
        'about_intro_desc2' => $_POST['about_intro_desc2'] ?? '',
        'about_intro_desc3' => $_POST['about_intro_desc3'] ?? '',
        'about_intro_image' => $imagePath,
        'about_intro_badge_tag' => $_POST['about_intro_badge_tag'] ?? '',
        'about_intro_badge_text' => $_POST['about_intro_badge_text'] ?? '',
        
        'about_stats_json' => json_encode($newStats, JSON_UNESCAPED_UNICODE),
        'about_values_json' => json_encode($newValues, JSON_UNESCAPED_UNICODE),
        'about_timeline_json' => json_encode($newTimeline, JSON_UNESCAPED_UNICODE),
        'about_team_json' => json_encode($newTeam, JSON_UNESCAPED_UNICODE),
        'about_certs_json' => json_encode($newCerts, JSON_UNESCAPED_UNICODE)
    ];

    $updStmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
    foreach ($updates as $k => $v) {
        $updStmt->execute([$v, $k]);
        $s[$k] = $v; // update local array
    }

    // update local JSON arrays to reflect immediately
    $stats = $newStats;
    $values = $newValues;
    $timeline = $newTimeline;
    $team = $newTeam;
    $certs = $newCerts;

    $message = "Hakkımızda sayfası başarıyla kaydedildi.";
}
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">Hakkımızda Sayfası Yönetimi</h2>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<div class="tab-nav">
    <div class="tab-item active" onclick="switchTab('genel')">Genel İçerik & Resim</div>
    <div class="tab-item" onclick="switchTab('stats')">İstatistik & Değerler</div>
    <div class="tab-item" onclick="switchTab('timeline')">Tarihçe (Yolculuk)</div>
    <div class="tab-item" onclick="switchTab('team')">Ekip & Sertifikalar</div>
</div>

<form method="POST" action="" enctype="multipart/form-data">
    <div class="card">
        
        <!-- GENEL İÇERİK -->
        <div class="tab-content active" id="tab-genel">
            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px;">Sayfa Üst Başlığı (Hero)</h3>
            <div class="form-group">
                <label>Büyük Başlık (Örn: Yapıştıran değil <em>bağlayan</em> bir kimya.)</label>
                <input type="text" name="about_hero_title" class="form-control" value="<?= htmlspecialchars($s['about_hero_title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Üst Açıklama Metni</label>
                <textarea name="about_hero_desc" class="form-control" rows="3"><?= htmlspecialchars($s['about_hero_desc'] ?? '') ?></textarea>
            </div>

            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px; margin-top:40px;">Biz Kimiz (İçerik Bölümü)</h3>
            <div class="form-group">
                <label>Küçük Etiket (Eyebrow)</label>
                <input type="text" name="about_intro_eyebrow" class="form-control" value="<?= htmlspecialchars($s['about_intro_eyebrow'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Yan Başlık</label>
                <input type="text" name="about_intro_title" class="form-control" value="<?= htmlspecialchars($s['about_intro_title'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label>Paragraf 1</label>
                <textarea name="about_intro_desc1" class="form-control" rows="3"><?= htmlspecialchars($s['about_intro_desc1'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Paragraf 2</label>
                <textarea name="about_intro_desc2" class="form-control" rows="3"><?= htmlspecialchars($s['about_intro_desc2'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Paragraf 3</label>
                <textarea name="about_intro_desc3" class="form-control" rows="3"><?= htmlspecialchars($s['about_intro_desc3'] ?? '') ?></textarea>
            </div>

            <div style="background: var(--bg-tint-soft); padding: 15px; border-radius: 4px; border: 1px solid var(--border-light); margin-top:20px;">
                <label>Yan Görsel (Fabrika / Atölye Resmi)</label>
                <?php if (!empty($s['about_intro_image'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="../<?= htmlspecialchars($s['about_intro_image']) ?>" alt="" style="max-height:150px; border-radius:4px; border:1px solid #ccc;">
                    </div>
                <?php endif; ?>
                <input type="file" name="about_intro_image" class="form-control" accept="image/*">
                
                <div style="display:flex; gap:20px; margin-top:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>Resim Üstü Etiket (Örn: SİVİLE SAHA İHRACAT)</label>
                        <input type="text" name="about_intro_badge_tag" class="form-control" value="<?= htmlspecialchars($s['about_intro_badge_tag'] ?? '') ?>">
                    </div>
                    <div class="form-group" style="flex:2;">
                        <label>Resim Üstü Büyük Yazı (Örn: 42 ülke 1500+ aktif müşteri)</label>
                        <input type="text" name="about_intro_badge_text" class="form-control" value="<?= htmlspecialchars($s['about_intro_badge_text'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- İSTATİSTİK VE DEĞERLER -->
        <div class="tab-content" id="tab-stats">
            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px;">4'lü İstatistik Bandı</h3>
            <div id="stats-container">
                <?php foreach($stats as $st): ?>
                <div style="display:flex; gap:10px; margin-bottom:10px; align-items:center;">
                    <input type="text" name="stat_n[]" class="form-control" placeholder="Sayı (Örn: 18)" value="<?= htmlspecialchars($st['num']) ?>" style="flex:1;">
                    <input type="text" name="stat_u[]" class="form-control" placeholder="Birim (Örn: yıl)" value="<?= htmlspecialchars($st['unit']) ?>" style="flex:1;">
                    <input type="text" name="stat_l[]" class="form-control" placeholder="Etiket (Örn: Sektör Tecrübesi)" value="<?= htmlspecialchars($st['label']) ?>" style="flex:2;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:8px 12px;">X</button>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addStat()" style="margin-bottom:40px;">+ İstatistik Ekle</button>

            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px;">Değerlerimiz (3 İlke)</h3>
            <div id="values-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <?php foreach($values as $v): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    <div class="form-group"><label>Numara/Etiket</label><input type="text" name="val_n[]" class="form-control" value="<?= htmlspecialchars($v['num']) ?>"></div>
                    <div class="form-group"><label>Başlık</label><input type="text" name="val_t[]" class="form-control" value="<?= htmlspecialchars($v['title']) ?>"></div>
                    <div class="form-group" style="margin:0;"><label>Açıklama</label><textarea name="val_d[]" class="form-control" rows="3"><?= htmlspecialchars($v['desc']) ?></textarea></div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addValue()" style="margin-top:15px;">+ İlke Ekle</button>
        </div>

        <!-- TARİHÇE -->
        <div class="tab-content" id="tab-timeline">
            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px;">Yolculuğumuz (Zaman Çizelgesi)</h3>
            <p style="color:var(--text-muted); font-size:14px; margin-bottom:20px;">Geçmişten günümüze önemli dönüm noktalarını buraya ekleyebilirsiniz.</p>
            
            <div id="timeline-container">
                <?php foreach($timeline as $t): ?>
                <div style="display:flex; gap:15px; margin-bottom:15px; background:var(--bg-tint-soft); padding:15px; border-radius:4px; border:1px solid var(--border-light); align-items:flex-start;">
                    <div style="width:100px;">
                        <label>Yıl</label>
                        <input type="text" name="tl_y[]" class="form-control" value="<?= htmlspecialchars($t['year']) ?>">
                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; gap:10px;">
                            <div class="form-group" style="flex:1; margin-bottom:10px;">
                                <label>Başlık</label>
                                <input type="text" name="tl_t[]" class="form-control" value="<?= htmlspecialchars($t['title']) ?>">
                            </div>
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label>Açıklama</label>
                            <input type="text" name="tl_d[]" class="form-control" value="<?= htmlspecialchars($t['desc']) ?>">
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:6px 12px; margin-top:28px;">Sil</button>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addTimeline()">+ Yeni Dönüm Noktası Ekle</button>
        </div>

        <!-- EKİP & SERTİFİKALAR -->
        <div class="tab-content" id="tab-team">
            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px;">Liderlik Ekibi</h3>
            
            <div id="team-container" style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px;">
                <?php foreach($team as $tm): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    
                    <?php if (!empty($tm['image'])): ?>
                        <div style="margin-bottom:10px;">
                            <img src="../<?= htmlspecialchars($tm['image']) ?>" alt="" style="width:50px; height:50px; border-radius:50%; object-fit:cover; border:1px solid #ccc;">
                        </div>
                    <?php endif; ?>
                    
                    <input type="hidden" name="tm_old_photo[]" value="<?= htmlspecialchars($tm['image'] ?? '') ?>">
                    
                    <div class="form-group"><label>Fotoğraf</label><input type="file" name="tm_photo[]" class="form-control" accept="image/*"></div>
                    <div class="form-group"><label>Harfler (Fotoğraf yoksa çıkacak, Örn: SK)</label><input type="text" name="tm_i[]" class="form-control" value="<?= htmlspecialchars($tm['initials']) ?>"></div>
                    <div class="form-group"><label>Ad Soyad</label><input type="text" name="tm_n[]" class="form-control" value="<?= htmlspecialchars($tm['name']) ?>"></div>
                    <div class="form-group" style="margin:0;"><label>Unvan</label><input type="text" name="tm_r[]" class="form-control" value="<?= htmlspecialchars($tm['role']) ?>"></div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addTeam()" style="margin-top:15px; margin-bottom:40px;">+ Ekip Üyesi Ekle</button>

            <h3 style="border-bottom: 1px solid var(--border-light); padding-bottom: 10px; margin-bottom: 20px;">Sertifikalar & Belgeler</h3>
            <div id="certs-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <?php foreach($certs as $c): ?>
                <div style="display:flex; gap:10px; align-items:center;">
                    <input type="text" name="ct_t[]" class="form-control" placeholder="Sertifika Adı" value="<?= htmlspecialchars($c['title']) ?>">
                    <input type="text" name="ct_d[]" class="form-control" placeholder="Kısa Açıklama" value="<?= htmlspecialchars($c['desc']) ?>">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:6px 12px;">X</button>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addCert()" style="margin-top:15px;">+ Sertifika Ekle</button>
        </div>

    </div>

    <div style="padding: 20px 0; border-top: 1px solid #dee2e6;">
        <button type="submit" class="btn btn-primary" style="font-size: 16px; padding: 12px 30px;">Kaydet ve Sitede Güncelle</button>
    </div>
</form>

<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(function(el) {
            el.classList.remove('active');
        });
        document.querySelectorAll('.tab-item').forEach(function(el) {
            el.classList.remove('active');
        });
        
        document.getElementById('tab-' + tabId).classList.add('active');
        event.currentTarget.classList.add('active');
    }
    
    // Dinamik Ekleme Fonksiyonları
    function addStat() {
        const div = document.createElement('div');
        div.style = "display:flex; gap:10px; margin-bottom:10px; align-items:center;";
        div.innerHTML = `<input type="text" name="stat_n[]" class="form-control" placeholder="Sayı" style="flex:1;">
                         <input type="text" name="stat_u[]" class="form-control" placeholder="Birim" style="flex:1;">
                         <input type="text" name="stat_l[]" class="form-control" placeholder="Etiket" style="flex:2;">
                         <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:8px 12px;">X</button>`;
        document.getElementById('stats-container').appendChild(div);
    }
    
    function addValue() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <div class="form-group"><label>Numara/Etiket</label><input type="text" name="val_n[]" class="form-control"></div>
                         <div class="form-group"><label>Başlık</label><input type="text" name="val_t[]" class="form-control"></div>
                         <div class="form-group" style="margin:0;"><label>Açıklama</label><textarea name="val_d[]" class="form-control" rows="3"></textarea></div>`;
        document.getElementById('values-container').appendChild(div);
    }
    
    function addTimeline() {
        const div = document.createElement('div');
        div.style = "display:flex; gap:15px; margin-bottom:15px; background:var(--bg-tint-soft); padding:15px; border-radius:4px; border:1px solid var(--border-light); align-items:flex-start;";
        div.innerHTML = `<div style="width:100px;"><label>Yıl</label><input type="text" name="tl_y[]" class="form-control"></div>
                         <div style="flex:1;">
                            <div class="form-group" style="margin-bottom:10px;"><label>Başlık</label><input type="text" name="tl_t[]" class="form-control"></div>
                            <div class="form-group" style="margin:0;"><label>Açıklama</label><input type="text" name="tl_d[]" class="form-control"></div>
                         </div>
                         <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:6px 12px; margin-top:28px;">Sil</button>`;
        document.getElementById('timeline-container').appendChild(div);
    }
    
    function addTeam() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <input type="hidden" name="tm_old_photo[]" value="">
                         <div class="form-group"><label>Fotoğraf</label><input type="file" name="tm_photo[]" class="form-control" accept="image/*"></div>
                         <div class="form-group"><label>Harfler</label><input type="text" name="tm_i[]" class="form-control"></div>
                         <div class="form-group"><label>Ad Soyad</label><input type="text" name="tm_n[]" class="form-control"></div>
                         <div class="form-group" style="margin:0;"><label>Unvan</label><input type="text" name="tm_r[]" class="form-control"></div>`;
        document.getElementById('team-container').appendChild(div);
    }
    
    function addCert() {
        const div = document.createElement('div');
        div.style = "display:flex; gap:10px; align-items:center;";
        div.innerHTML = `<input type="text" name="ct_t[]" class="form-control" placeholder="Sertifika Adı">
                         <input type="text" name="ct_d[]" class="form-control" placeholder="Kısa Açıklama">
                         <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:6px 12px;">X</button>`;
        document.getElementById('certs-container').appendChild(div);
    }
</script>

<?php require_once 'partials/footer.php'; ?>
