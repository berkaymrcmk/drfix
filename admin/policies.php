<?php
require_once 'partials/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        
        // Loglama için hazırlık
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, ?, ?, ?)");
        
        if ($_POST['action'] === 'save_settings') {
            // Sertifikalar ve PDF Linki Kaydı
            $oldRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('certifications_json', 'policy_pdf_link')")->fetchAll(PDO::FETCH_KEY_PAIR);
            $logStmt->execute(["Politika Ayarları Güncellendi", "policies_settings", 0, json_encode($oldRaw, JSON_UNESCAPED_UNICODE)]);

            $newCerts = [];
            if (isset($_POST['c_title']) && is_array($_POST['c_title'])) {
                foreach ($_POST['c_title'] as $c) {
                    if (trim($c) !== '') $newCerts[] = trim($c);
                }
            }
            
            $update = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $update->execute([json_encode($newCerts, JSON_UNESCAPED_UNICODE), 'certifications_json']);
            $update->execute([trim($_POST['policy_pdf_link'] ?? ''), 'policy_pdf_link']);
            
            $message = "Sertifikalar ve genel ayarlar başarıyla kaydedildi.";
            
        } elseif ($_POST['action'] === 'add_policy') {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $order_num = (int)($_POST['order_num'] ?? 0);
            
            $pdo->prepare("INSERT INTO policies (title, content, order_num) VALUES (?, ?, ?)")->execute([$title, $content, $order_num]);
            $logStmt->execute(["Yeni Politika Eklendi: " . $title, "policy_add", $pdo->lastInsertId(), "{}"]);
            
            $message = "Politika başarıyla eklendi.";
            
        } elseif ($_POST['action'] === 'edit_policy') {
            $id = (int)$_POST['id'];
            $oldPol = $pdo->prepare("SELECT * FROM policies WHERE id = ?");
            $oldPol->execute([$id]);
            $oldData = $oldPol->fetch(PDO::FETCH_ASSOC);
            
            if ($oldData) {
                $logStmt->execute(["Politika Güncellendi: " . $oldData['title'], "policy_update", $id, json_encode($oldData, JSON_UNESCAPED_UNICODE)]);
                
                $title = trim($_POST['title']);
                $content = trim($_POST['content']);
                $order_num = (int)($_POST['order_num'] ?? 0);
                
                $pdo->prepare("UPDATE policies SET title = ?, content = ?, order_num = ? WHERE id = ?")->execute([$title, $content, $order_num, $id]);
                $message = "Politika başarıyla güncellendi.";
            }
            
        } elseif ($_POST['action'] === 'delete_policy') {
            $id = (int)$_POST['id'];
            $oldPol = $pdo->prepare("SELECT * FROM policies WHERE id = ?");
            $oldPol->execute([$id]);
            $oldData = $oldPol->fetch(PDO::FETCH_ASSOC);
            
            if ($oldData) {
                $logStmt->execute(["Politika Silindi: " . $oldData['title'], "policy_delete", $id, json_encode($oldData, JSON_UNESCAPED_UNICODE)]);
                $pdo->prepare("DELETE FROM policies WHERE id = ?")->execute([$id]);
                $message = "Politika başarıyla silindi.";
            }
        }
    }
}

// Verileri Çek
$policies = $pdo->query("SELECT * FROM policies ORDER BY order_num ASC")->fetchAll();
$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('certifications_json', 'policy_pdf_link')")->fetchAll(PDO::FETCH_KEY_PAIR);
$certs = json_decode($settingsRaw['certifications_json'] ?? '[]', true) ?: [];
$pdf_link = $settingsRaw['policy_pdf_link'] ?? '';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">Politikalar & Sertifikalar</h2>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<!-- TABS -->
<div class="tab-nav">
    <div class="tab-item active" onclick="switchTab(0)">Politika Metinleri</div>
    <div class="tab-item" onclick="switchTab(1)">Sertifikalar & Ayarlar</div>
</div>

<!-- TAB 1: Politikalar -->
<div class="tab-content active" id="tab-0">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="margin:0;">Kurumsal Politikalar</h3>
            <button type="button" class="btn btn-primary" onclick="openPolicyModal()">+ Yeni Politika Ekle</button>
        </div>
        
        <table style="width:100%; text-align:left; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr style="border-bottom:2px solid var(--border-light);">
                    <th style="padding:12px; width:50px;">Sıra</th>
                    <th style="padding:12px;">Politika Başlığı</th>
                    <th style="padding:12px; width:150px; text-align:right;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($policies as $p): ?>
                <tr style="border-bottom:1px solid var(--border-light);">
                    <td style="padding:12px; font-family:var(--mono);"><?= htmlspecialchars($p['order_num']) ?></td>
                    <td style="padding:12px; font-weight:500;"><?= htmlspecialchars($p['title']) ?></td>
                    <td style="padding:12px; text-align:right;">
                        <button class="btn btn-outline" style="padding:6px 12px; font-size:13px; margin-right:5px;" onclick="editPolicy(<?= htmlspecialchars(json_encode($p)) ?>)">Düzenle</button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Bu politikayı silmek istediğinize emin misiniz?');">
                            <input type="hidden" name="action" value="delete_policy">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-outline" style="padding:6px 12px; font-size:13px; color:red; border-color:red;">Sil</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- TAB 2: Sertifikalar & Ayarlar -->
<div class="tab-content" id="tab-1">
    <form method="POST" action="">
        <input type="hidden" name="action" value="save_settings">
        <div class="card" style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
            <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <h3 style="margin:0;">Sertifikalar (Grid Kutucukları)</h3>
                    <button type="button" class="btn btn-outline" onclick="addCert()">+ Kutu Ekle</button>
                </div>
                <div id="certs-container" style="display:flex; flex-direction:column; gap:10px;">
                    <?php foreach($certs as $c): ?>
                    <div style="display:flex; gap:5px;">
                        <input type="text" name="c_title[]" class="form-control" value="<?= htmlspecialchars($c) ?>" placeholder="Örn: ISO 9001<br>Kalite Yönetim">
                        <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red;">X</button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <h3>Dosya Ayarları</h3>
                <div class="form-group">
                    <label>Politika PDF İndirme Linki (veya Drive linki)</label>
                    <input type="text" name="policy_pdf_link" class="form-control" value="<?= htmlspecialchars($pdf_link) ?>">
                    <small style="color:var(--text-muted); display:block; margin-top:5px;">Boş bırakılırsa PDF butonu "#" adresine gider.</small>
                </div>
            </div>
        </div>
        <div style="position:sticky; bottom:0; background:white; padding:15px 0; border-top:1px solid var(--border-light); z-index:10; text-align:right;">
            <button type="submit" class="btn btn-primary" style="font-size:16px; padding:12px 30px;">Ayarları Kaydet</button>
        </div>
    </form>
</div>

<!-- MODAL EKRANI -->
<div id="policyModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999; justify-content:center; align-items:center;">
    <div style="background:#fff; width:700px; max-width:90%; padding:30px; border-radius:8px; box-shadow:0 10px 30px rgba(0,0,0,0.2); max-height:90vh; overflow-y:auto;">
        <h3 id="modalTitle" style="margin-top:0; margin-bottom:20px;">Politika Ekle / Düzenle</h3>
        <form method="POST" action="" onsubmit="syncQuill()">
            <input type="hidden" name="action" id="modalAction" value="add_policy">
            <input type="hidden" name="id" id="modalId" value="">
            
            <div style="display:flex; gap:15px; margin-bottom:15px;">
                <div class="form-group" style="flex:1; margin:0;">
                    <label>Politika Başlığı</label>
                    <input type="text" name="title" id="modalTitleInput" class="form-control" required>
                </div>
                <div class="form-group" style="width:100px; margin:0;">
                    <label>Sıra No</label>
                    <input type="number" name="order_num" id="modalOrderInput" class="form-control" value="0">
                </div>
            </div>
            
            <div class="form-group">
                <label>İçerik (Zengin Metin Editörü)</label>
                <input type="hidden" name="content" id="hidden_content">
                <div id="editor-container" style="height: 300px; background:#fff; border-radius:4px; border:1px solid var(--border-light);"></div>
            </div>
            
            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn btn-outline" onclick="closePolicyModal()">İptal</button>
                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });

    function syncQuill() {
        // Form gönderilmeden önce quill içeriğini gizli inputa kopyala
        document.getElementById('hidden_content').value = quill.root.innerHTML;
    }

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

    function addCert() {
        const div = document.createElement('div');
        div.style = "display:flex; gap:5px;";
        div.innerHTML = `<input type="text" name="c_title[]" class="form-control" placeholder="Örn: CE<br>Uyumluluk">
                         <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="color:red; border-color:red;">X</button>`;
        document.getElementById('certs-container').appendChild(div);
    }

    function openPolicyModal() {
        document.getElementById('modalTitle').innerText = "Yeni Politika Ekle";
        document.getElementById('modalAction').value = "add_policy";
        document.getElementById('modalId').value = "";
        document.getElementById('modalTitleInput').value = "";
        document.getElementById('modalOrderInput').value = "0";
        quill.root.innerHTML = "";
        document.getElementById('policyModal').style.display = "flex";
    }

    function editPolicy(data) {
        document.getElementById('modalTitle').innerText = "Politikayı Düzenle";
        document.getElementById('modalAction').value = "edit_policy";
        document.getElementById('modalId').value = data.id;
        document.getElementById('modalTitleInput').value = data.title;
        document.getElementById('modalOrderInput').value = data.order_num;
        quill.root.innerHTML = data.content;
        document.getElementById('policyModal').style.display = "flex";
    }

    function closePolicyModal() {
        document.getElementById('policyModal').style.display = "none";
    }
</script>

<?php require_once 'partials/footer.php'; ?>
