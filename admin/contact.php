<?php
require_once 'partials/header.php';

$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Geri Al Sistemi Loglama
    $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'contact_update', 0, ?)");
    $oldData = [
        'contact_hero_title' => $settingsRaw['contact_hero_title'] ?? '',
        'contact_hero_desc' => $settingsRaw['contact_hero_desc'] ?? '',
        'contact_address' => $settingsRaw['contact_address'] ?? '',
        'contact_phone' => $settingsRaw['contact_phone'] ?? '',
        'contact_hours' => $settingsRaw['contact_hours'] ?? '',
        'contact_map_text' => $settingsRaw['contact_map_text'] ?? '',
        'contact_emails_json' => $settingsRaw['contact_emails_json'] ?? '[]',
        'contact_branches_json' => $settingsRaw['contact_branches_json'] ?? '[]',
        'contact_subjects_json' => $settingsRaw['contact_subjects_json'] ?? '[]'
    ];
    $logStmt->execute(["İletişim Ayarları Güncellendi", json_encode($oldData, JSON_UNESCAPED_UNICODE)]);

    $updateStmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");

    // Genel Bilgiler
    $updateStmt->execute([$_POST['contact_hero_title'] ?? '', 'contact_hero_title']);
    $updateStmt->execute([$_POST['contact_hero_desc'] ?? '', 'contact_hero_desc']);
    $updateStmt->execute([$_POST['contact_address'] ?? '', 'contact_address']);
    $updateStmt->execute([$_POST['contact_phone'] ?? '', 'contact_phone']);
    $updateStmt->execute([$_POST['contact_hours'] ?? '', 'contact_hours']);
    $updateStmt->execute([$_POST['contact_map_text'] ?? '', 'contact_map_text']);

    // E-postalar (JSON)
    $newEmails = [];
    if (isset($_POST['e_dept']) && is_array($_POST['e_dept'])) {
        foreach ($_POST['e_dept'] as $i => $dept) {
            if (trim($dept) !== '') {
                $newEmails[] = [
                    'dept' => trim($dept),
                    'email' => trim($_POST['e_email'][$i] ?? '')
                ];
            }
        }
    }
    $updateStmt->execute([json_encode($newEmails, JSON_UNESCAPED_UNICODE), 'contact_emails_json']);

    // Bölge Ofisleri (JSON)
    $newBranches = [];
    if (isset($_POST['b_title']) && is_array($_POST['b_title'])) {
        foreach ($_POST['b_title'] as $i => $title) {
            if (trim($title) !== '') {
                $newBranches[] = [
                    'label' => trim($_POST['b_label'][$i] ?? ''),
                    'title' => trim($title),
                    'address' => trim($_POST['b_address'][$i] ?? ''),
                    'phone' => trim($_POST['b_phone'][$i] ?? '')
                ];
            }
        }
    }
    $updateStmt->execute([json_encode($newBranches, JSON_UNESCAPED_UNICODE), 'contact_branches_json']);

    // Konular (JSON)
    $newSubjects = [];
    if (isset($_POST['s_title']) && is_array($_POST['s_title'])) {
        foreach ($_POST['s_title'] as $title) {
            if (trim($title) !== '') {
                $newSubjects[] = trim($title);
            }
        }
    }
    $updateStmt->execute([json_encode($newSubjects, JSON_UNESCAPED_UNICODE), 'contact_subjects_json']);

    $message = "İletişim sayfası ayarları başarıyla güncellendi.";
    $settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
}

$emails = json_decode($settingsRaw['contact_emails_json'] ?? '[]', true) ?: [];
$branches = json_decode($settingsRaw['contact_branches_json'] ?? '[]', true) ?: [];
$subjects = json_decode($settingsRaw['contact_subjects_json'] ?? '[]', true) ?: [];
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">İletişim Ayarları</h2>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<!-- TABS -->
<div class="tab-nav">
    <div class="tab-item active" onclick="switchTab(0)">Genel Bilgiler</div>
    <div class="tab-item" onclick="switchTab(1)">E-postalar & Konular</div>
    <div class="tab-item" onclick="switchTab(2)">Bölge Ofisleri</div>
</div>

<form method="POST" action="">

    <!-- TAB 1: Genel Bilgiler -->
    <div class="tab-content active" id="tab-0">
        <div class="card" style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
            <div>
                <h3>Hero (Üst) Alanı</h3>
                <div class="form-group">
                    <label>Ana Başlık (HTML destekler)</label>
                    <input type="text" name="contact_hero_title" class="form-control" value="<?= htmlspecialchars($settingsRaw['contact_hero_title'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Alt Açıklama Paragrafı</label>
                    <textarea name="contact_hero_desc" class="form-control" rows="3"><?= htmlspecialchars($settingsRaw['contact_hero_desc'] ?? '') ?></textarea>
                </div>

                <h3 style="margin-top:30px;">Ofis İletişim Bilgileri</h3>
                <div class="form-group">
                    <label>Merkez Ofis Adresi (HTML destekler `<br>`)</label>
                    <textarea name="contact_address" class="form-control" rows="3"><?= htmlspecialchars($settingsRaw['contact_address'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Genel Telefon</label>
                    <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($settingsRaw['contact_phone'] ?? '') ?>">
                </div>
            </div>
            
            <div>
                <h3>Ek Bilgiler</h3>
                <div class="form-group">
                    <label>Çalışma Saatleri (HTML destekler)</label>
                    <textarea name="contact_hours" class="form-control" rows="4"><?= htmlspecialchars($settingsRaw['contact_hours'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Harita Altı Metni</label>
                    <input type="text" name="contact_map_text" class="form-control" value="<?= htmlspecialchars($settingsRaw['contact_map_text'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: E-postalar & Konular -->
    <div class="tab-content" id="tab-1">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0;">Departman E-postaları</h3>
                <button type="button" class="btn btn-outline" onclick="addEmail()">+ E-posta Ekle</button>
            </div>
            <div id="emails-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:40px;">
                <?php foreach($emails as $e): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    <div class="form-group"><label>Departman Adı</label><input type="text" name="e_dept[]" class="form-control" value="<?= htmlspecialchars($e['dept'] ?? '') ?>"></div>
                    <div class="form-group" style="margin:0;"><label>E-posta Adresi</label><input type="email" name="e_email[]" class="form-control" value="<?= htmlspecialchars($e['email'] ?? '') ?>"></div>
                </div>
                <?php endforeach; ?>
            </div>

            <hr style="border:none; border-top:1px solid #ddd; margin:30px 0;">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0;">İletişim Formu Konuları (Select Listesi)</h3>
                <button type="button" class="btn btn-outline" onclick="addSubject()">+ Konu Seçeneği Ekle</button>
            </div>
            <div id="subjects-container" style="display:grid; grid-template-columns: repeat(4, 1fr); gap:10px;">
                <?php foreach($subjects as $s): ?>
                <div style="display:flex; gap:5px; align-items:center;">
                    <input type="text" name="s_title[]" class="form-control" value="<?= htmlspecialchars($s) ?>">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:8px;">X</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- TAB 3: Bölge Ofisleri -->
    <div class="tab-content" id="tab-2">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0;">Bölge Ofisleri / Şubeler</h3>
                <button type="button" class="btn btn-outline" onclick="addBranch()">+ Şube Ekle</button>
            </div>
            
            <div id="branches-container" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:15px;">
                <?php foreach($branches as $b): ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                    <div class="form-group"><label>Üst Etiket (Örn: 01 / MARMARA)</label><input type="text" name="b_label[]" class="form-control" value="<?= htmlspecialchars($b['label'] ?? '') ?>"></div>
                    <div class="form-group"><label>Şube Adı</label><input type="text" name="b_title[]" class="form-control" value="<?= htmlspecialchars($b['title'] ?? '') ?>"></div>
                    <div class="form-group"><label>Adres</label><textarea name="b_address[]" class="form-control" rows="2"><?= htmlspecialchars($b['address'] ?? '') ?></textarea></div>
                    <div class="form-group" style="margin:0;"><label>Telefon</label><input type="text" name="b_phone[]" class="form-control" value="<?= htmlspecialchars($b['phone'] ?? '') ?>"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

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
            if(i === index) {
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });
    }

    function addEmail() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <div class="form-group"><label>Departman Adı</label><input type="text" name="e_dept[]" class="form-control"></div>
                         <div class="form-group" style="margin:0;"><label>E-posta Adresi</label><input type="email" name="e_email[]" class="form-control"></div>`;
        document.getElementById('emails-container').appendChild(div);
    }

    function addSubject() {
        const div = document.createElement('div');
        div.style = "display:flex; gap:5px; align-items:center;";
        div.innerHTML = `<input type="text" name="s_title[]" class="form-control" value="">
                         <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red; padding:8px;">X</button>`;
        document.getElementById('subjects-container').appendChild(div);
    }

    function addBranch() {
        const div = document.createElement('div');
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `<button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; color:red; border-color:red; padding:2px 8px;">X</button>
                         <div class="form-group"><label>Üst Etiket</label><input type="text" name="b_label[]" class="form-control"></div>
                         <div class="form-group"><label>Şube Adı</label><input type="text" name="b_title[]" class="form-control"></div>
                         <div class="form-group"><label>Adres</label><textarea name="b_address[]" class="form-control" rows="2"></textarea></div>
                         <div class="form-group" style="margin:0;"><label>Telefon</label><input type="text" name="b_phone[]" class="form-control"></div>`;
        document.getElementById('branches-container').appendChild(div);
    }
</script>

<?php require_once 'partials/footer.php'; ?>
