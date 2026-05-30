<?php
require_once 'partials/header.php';

// Veritabanındaki ayarları çek
$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

// Eğer form gönderildiyse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // LOGLAMA (Eski veriyi sakla)
    $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'hr_update', 0, ?)");
    $oldData = [
        'hr_hero_title' => $settingsRaw['hr_hero_title'] ?? '',
        'hr_hero_desc1' => $settingsRaw['hr_hero_desc1'] ?? '',
        'hr_hero_desc2' => $settingsRaw['hr_hero_desc2'] ?? '',
        'hr_hero_image' => $settingsRaw['hr_hero_image'] ?? '',
        'hr_hero_box_label' => $settingsRaw['hr_hero_box_label'] ?? '',
        'hr_hero_box_text' => $settingsRaw['hr_hero_box_text'] ?? '',
        'hr_quote_text' => $settingsRaw['hr_quote_text'] ?? '',
        'hr_quote_author' => $settingsRaw['hr_quote_author'] ?? '',
        'hr_jobs_json' => $settingsRaw['hr_jobs_json'] ?? '[]',
        'hr_perks_json' => $settingsRaw['hr_perks_json'] ?? '[]',
        'hr_process_json' => $settingsRaw['hr_process_json'] ?? '[]'
    ];
    $logStmt->execute(["İnsan Kaynakları Sayfası Güncellendi", json_encode($oldData, JSON_UNESCAPED_UNICODE)]);

    // 1. Genel Veriler
    $updateStmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
    
    $updateStmt->execute([$_POST['hr_hero_title'] ?? '', 'hr_hero_title']);
    $updateStmt->execute([$_POST['hr_hero_desc1'] ?? '', 'hr_hero_desc1']);
    $updateStmt->execute([$_POST['hr_hero_desc2'] ?? '', 'hr_hero_desc2']);
    $updateStmt->execute([$_POST['hr_hero_box_label'] ?? '', 'hr_hero_box_label']);
    $updateStmt->execute([$_POST['hr_hero_box_text'] ?? '', 'hr_hero_box_text']);
    $updateStmt->execute([$_POST['hr_quote_text'] ?? '', 'hr_quote_text']);
    $updateStmt->execute([$_POST['hr_quote_author'] ?? '', 'hr_quote_author']);

    // Görsel Upload
    $uploadDir = '../assets/';
    $imagePath = $settingsRaw['hr_hero_image'] ?? '';
    if (isset($_FILES['hr_hero_image']) && $_FILES['hr_hero_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['hr_hero_image']['name'], PATHINFO_EXTENSION);
        $fileName = 'hr_hero_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['hr_hero_image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = 'assets/' . $fileName;
            $updateStmt->execute([$imagePath, 'hr_hero_image']);
        }
    }

    // 2. Açık Pozisyonlar (Jobs JSON)
    $newJobs = [];
    if (isset($_POST['j_title']) && is_array($_POST['j_title'])) {
        foreach ($_POST['j_title'] as $i => $title) {
            if (trim($title) !== '') {
                $newJobs[] = [
                    'category' => trim($_POST['j_cat'][$i] ?? ''),
                    'title' => trim($title),
                    'dept' => trim($_POST['j_dept'][$i] ?? ''),
                    'loc' => trim($_POST['j_loc'][$i] ?? ''),
                    'link' => trim($_POST['j_link'][$i] ?? 'iletisim.php')
                ];
            }
        }
    }
    $updateStmt->execute([json_encode($newJobs, JSON_UNESCAPED_UNICODE), 'hr_jobs_json']);

    // 3. Yan Haklar (Perks JSON)
    $newPerks = [];
    if (isset($_POST['p_title']) && is_array($_POST['p_title'])) {
        foreach ($_POST['p_title'] as $i => $title) {
            if (trim($title) !== '') {
                $newPerks[] = [
                    'icon' => trim($_POST['p_icon'][$i] ?? ''),
                    'title' => trim($title),
                    'desc' => trim($_POST['p_desc'][$i] ?? '')
                ];
            }
        }
    }
    $updateStmt->execute([json_encode($newPerks, JSON_UNESCAPED_UNICODE), 'hr_perks_json']);

    // 4. Süreç (Process JSON)
    $newProcess = [];
    if (isset($_POST['pr_title']) && is_array($_POST['pr_title'])) {
        foreach ($_POST['pr_title'] as $i => $title) {
            if (trim($title) !== '') {
                $newProcess[] = [
                    'step' => trim($_POST['pr_step'][$i] ?? ''),
                    'title' => trim($title),
                    'desc' => trim($_POST['pr_desc'][$i] ?? '')
                ];
            }
        }
    }
    $updateStmt->execute([json_encode($newProcess, JSON_UNESCAPED_UNICODE), 'hr_process_json']);

    $message = "İnsan Kaynakları sayfası başarıyla güncellendi.";
    // Ayarları yenile
    $settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
}

// JSON parse
$jobs = json_decode($settingsRaw['hr_jobs_json'] ?? '[]', true) ?: [];
$perks = json_decode($settingsRaw['hr_perks_json'] ?? '[]', true) ?: [];
$process = json_decode($settingsRaw['hr_process_json'] ?? '[]', true) ?: [];
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">İnsan Kaynakları Yönetimi</h2>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<!-- TABS -->
<div class="tab-nav">
    <div class="tab-item active" onclick="switchTab(0)">Genel Bilgiler</div>
    <div class="tab-item" onclick="switchTab(1)">Açık Pozisyonlar</div>
    <div class="tab-item" onclick="switchTab(2)">Yan Haklar & Süreç</div>
</div>

<form method="POST" action="" enctype="multipart/form-data">

    <!-- TAB 1: Genel Bilgiler -->
    <div class="tab-content" id="tab-0" style="display:block;">
        <div class="card" style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
            <div>
                <h3>Hero (Üst) Alanı</h3>
                <div class="form-group">
                    <label>Ana Başlık (HTML Kullanılabilir - Örn: &lt;br&gt;)</label>
                    <input type="text" name="hr_hero_title" class="form-control" value="<?= htmlspecialchars($settingsRaw['hr_hero_title'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>1. Paragraf</label>
                    <textarea name="hr_hero_desc1" class="form-control" rows="4"><?= htmlspecialchars($settingsRaw['hr_hero_desc1'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>2. Paragraf</label>
                    <textarea name="hr_hero_desc2" class="form-control" rows="4"><?= htmlspecialchars($settingsRaw['hr_hero_desc2'] ?? '') ?></textarea>
                </div>
                
                <h3 style="margin-top:40px;">Kültür Alıntısı (Ortadaki Mavi Alan)</h3>
                <div class="form-group">
                    <label>Alıntı Metni</label>
                    <textarea name="hr_quote_text" class="form-control" rows="4"><?= htmlspecialchars($settingsRaw['hr_quote_text'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Alıntı Sahibi (İsim ve Unvan)</label>
                    <input type="text" name="hr_quote_author" class="form-control" value="<?= htmlspecialchars($settingsRaw['hr_quote_author'] ?? '') ?>">
                </div>
            </div>
            
            <div style="background:var(--bg-tint-soft); padding:20px; border-radius:8px; border:1px solid var(--border-light);">
                <h3>Kapak Görseli</h3>
                <?php if (!empty($settingsRaw['hr_hero_image'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="../<?= htmlspecialchars($settingsRaw['hr_hero_image']) ?>" style="width:100%; height:200px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                    </div>
                <?php endif; ?>
                <div class="form-group">
                    <label>Yeni Görsel Yükle (Değiştirmek İçin)</label>
                    <input type="file" name="hr_hero_image" class="form-control" accept="image/*">
                </div>

                <h3 style="margin-top:30px;">Görsel Üzerindeki Kutu</h3>
                <div class="form-group">
                    <label>Kutu Başlığı (Örn: EKİP YAPISI)</label>
                    <input type="text" name="hr_hero_box_label" class="form-control" value="<?= htmlspecialchars($settingsRaw['hr_hero_box_label'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Kutu Metni (Örn: 240 çalışan,<br>14 farklı disiplin.)</label>
                    <textarea name="hr_hero_box_text" class="form-control" rows="2"><?= htmlspecialchars($settingsRaw['hr_hero_box_text'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: Açık Pozisyonlar -->
    <div class="tab-content" id="tab-1" style="display:none;">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <p style="color:var(--text-muted); margin:0;">Burada eklediğiniz her ilan, sitede otomatik listelenecek ve kategorisine göre filtre düğmesi (Ar-Ge, Üretim vb.) oluşacaktır.</p>
                <button type="button" class="btn btn-outline" onclick="addJob()">+ Yeni İlan Ekle</button>
            </div>
            
            <div id="jobs-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <?php foreach($jobs as $j): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    <div class="form-group"><label>Kategori (Filtre için)</label><input type="text" name="j_cat[]" class="form-control" value="<?= htmlspecialchars($j['category'] ?? '') ?>"></div>
                    <div class="form-group"><label>Pozisyon Başlığı</label><input type="text" name="j_title[]" class="form-control" value="<?= htmlspecialchars($j['title'] ?? '') ?>"></div>
                    <div class="form-group"><label>Departman Adı</label><input type="text" name="j_dept[]" class="form-control" value="<?= htmlspecialchars($j['dept'] ?? '') ?>"></div>
                    <div class="form-group"><label>Lokasyon Bilgisi</label><input type="text" name="j_loc[]" class="form-control" value="<?= htmlspecialchars($j['loc'] ?? '') ?>"></div>
                    <div class="form-group" style="margin:0;"><label>Başvuru Linki</label><input type="text" name="j_link[]" class="form-control" value="<?= htmlspecialchars($j['link'] ?? 'iletisim.php') ?>"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- TAB 3: Yan Haklar & Süreç -->
    <div class="tab-content" id="tab-2" style="display:none;">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0;">Yan Haklar & Gelişim</h3>
                <button type="button" class="btn btn-outline" onclick="addPerk()">+ Yan Hak Ekle</button>
            </div>
            <div id="perks-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:50px;">
                <?php foreach($perks as $p): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    <div class="form-group"><label>SVG İkon (Kod)</label><textarea name="p_icon[]" class="form-control" rows="2"><?= htmlspecialchars($p['icon'] ?? '') ?></textarea></div>
                    <div class="form-group"><label>Başlık</label><input type="text" name="p_title[]" class="form-control" value="<?= htmlspecialchars($p['title'] ?? '') ?>"></div>
                    <div class="form-group" style="margin:0;"><label>Açıklama</label><input type="text" name="p_desc[]" class="form-control" value="<?= htmlspecialchars($p['desc'] ?? '') ?>"></div>
                </div>
                <?php endforeach; ?>
            </div>

            <hr style="border:none; border-top:1px solid #ddd; margin:30px 0;">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0;">İşe Alım Süreci (Adımlar)</h3>
                <button type="button" class="btn btn-outline" onclick="addProcess()">+ Adım Ekle</button>
            </div>
            <div id="process-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <?php foreach($process as $pr): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    <div class="form-group"><label>Sıra / Ön Başlık (Örn: 01 / Başvuru)</label><input type="text" name="pr_step[]" class="form-control" value="<?= htmlspecialchars($pr['step'] ?? '') ?>"></div>
                    <div class="form-group"><label>Ana Başlık (Örn: CV & ön mektup)</label><input type="text" name="pr_title[]" class="form-control" value="<?= htmlspecialchars($pr['title'] ?? '') ?>"></div>
                    <div class="form-group" style="margin:0;"><label>Açıklama</label><textarea name="pr_desc[]" class="form-control" rows="2"><?= htmlspecialchars($pr['desc'] ?? '') ?></textarea></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Sabit Kaydet Butonu -->
    <div style="position:sticky; bottom:0; background:white; padding:15px 0; border-top:1px solid var(--border-light); z-index:10; text-align:right;">
        <button type="submit" class="btn btn-primary" style="font-size:16px; padding:12px 30px;">Tüm Değişiklikleri Kaydet</button>
    </div>

</form>

<script>
    function switchTab(index) {
        document.querySelectorAll('.tab-item').forEach((el, i) => {
            el.classList.toggle('active', i === index);
        });
        document.querySelectorAll('.tab-content').forEach((el, i) => {
            el.style.display = (i === index) ? 'block' : 'none';
        });
    }

    function addJob() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <div class="form-group"><label>Kategori</label><input type="text" name="j_cat[]" class="form-control"></div>
                         <div class="form-group"><label>Pozisyon Başlığı</label><input type="text" name="j_title[]" class="form-control"></div>
                         <div class="form-group"><label>Departman Adı</label><input type="text" name="j_dept[]" class="form-control"></div>
                         <div class="form-group"><label>Lokasyon</label><input type="text" name="j_loc[]" class="form-control"></div>
                         <div class="form-group" style="margin:0;"><label>Başvuru Linki</label><input type="text" name="j_link[]" class="form-control" value="iletisim.php"></div>`;
        document.getElementById('jobs-container').appendChild(div);
    }

    function addPerk() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <div class="form-group"><label>SVG İkon (Kod)</label><textarea name="p_icon[]" class="form-control" rows="2"></textarea></div>
                         <div class="form-group"><label>Başlık</label><input type="text" name="p_title[]" class="form-control"></div>
                         <div class="form-group" style="margin:0;"><label>Açıklama</label><input type="text" name="p_desc[]" class="form-control"></div>`;
        document.getElementById('perks-container').appendChild(div);
    }

    function addProcess() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <div class="form-group"><label>Sıra / Ön Başlık</label><input type="text" name="pr_step[]" class="form-control"></div>
                         <div class="form-group"><label>Ana Başlık</label><input type="text" name="pr_title[]" class="form-control"></div>
                         <div class="form-group" style="margin:0;"><label>Açıklama</label><textarea name="pr_desc[]" class="form-control" rows="2"></textarea></div>`;
        document.getElementById('process-container').appendChild(div);
    }
</script>

<?php require_once 'partials/footer.php'; ?>
