<?php
require_once 'partials/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = [
    'code' => '',
    'title' => '',
    'subtitle' => '',
    'description' => '',
    'category' => 'silikon',
    'image' => '',
    'is_featured' => 0,
    'details_json' => ''
];

$defaultDetails = [
    'attributes' => [
        'Polimer Esası' => '',
        'Kürleme Sistemi' => '',
        'Sıkma Mukavemeti' => '',
        'Servis Sıcaklığı' => '',
        'Renk Seçenekleri' => '',
        'Ambalaj' => ''
    ],
    'perks' => [
        ['title' => '', 'desc' => ''],
        ['title' => '', 'desc' => ''],
        ['title' => '', 'desc' => ''],
        ['title' => '', 'desc' => '']
    ],
    'long_desc' => '',
    'specs' => [
        ['k' => 'Yoğunluk', 'v' => ''],
        ['k' => 'Dokunma Kuruluğu', 'v' => ''],
        ['k' => 'Kopma Mukavemeti', 'v' => '']
    ],
    'apply_steps' => [
        ['title' => 'Hazırlık', 'desc' => 'Yüzey temizliği yapın.'],
        ['title' => 'Primer', 'desc' => 'Astar uygulaması yapın.'],
        ['title' => 'Uygulama', 'desc' => 'Tabanca ile uygulayın.'],
        ['title' => 'Bitirme', 'desc' => 'Kürlemeye bırakın.']
    ],
    'apply_conditions' => 'Optimum uygulama sıcaklığı +5 °C / +40 °C',
    'certs' => ['CE', 'EN 15651-1'],
    'docs' => [
        'tds' => '',
        'msds' => '',
        'dop' => '',
        'guide' => ''
    ]
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    if ($row = $stmt->fetch()) {
        $product = $row;
    }
}

$details = $defaultDetails;
if (!empty($product['details_json'])) {
    $decoded = json_decode($product['details_json'], true);
    if (is_array($decoded)) {
        // Merge with defaults to prevent missing keys
        $details = array_replace_recursive($defaultDetails, $decoded);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // JSON verilerini topla
    $newDetails = $defaultDetails;
    
    // Attributes
    if (isset($_POST['attr_k']) && is_array($_POST['attr_k'])) {
        $newDetails['attributes'] = [];
        foreach ($_POST['attr_k'] as $i => $k) {
            if (trim($k) !== '') {
                $newDetails['attributes'][trim($k)] = trim($_POST['attr_v'][$i]);
            }
        }
    }
    
    // Perks
    if (isset($_POST['perk_t']) && is_array($_POST['perk_t'])) {
        $newDetails['perks'] = [];
        foreach ($_POST['perk_t'] as $i => $t) {
            $newDetails['perks'][] = [
                'title' => trim($t),
                'desc' => trim($_POST['perk_d'][$i])
            ];
        }
    }
    
    $newDetails['long_desc'] = $_POST['long_desc'] ?? '';
    
    // Specs
    if (isset($_POST['spec_k']) && is_array($_POST['spec_k'])) {
        $newDetails['specs'] = [];
        foreach ($_POST['spec_k'] as $i => $k) {
            if (trim($k) !== '') {
                $newDetails['specs'][] = ['k' => trim($k), 'v' => trim($_POST['spec_v'][$i])];
            }
        }
    }
    
    // Apply steps
    if (isset($_POST['step_t']) && is_array($_POST['step_t'])) {
        $newDetails['apply_steps'] = [];
        foreach ($_POST['step_t'] as $i => $t) {
            $newDetails['apply_steps'][] = [
                'title' => trim($t),
                'desc' => trim($_POST['step_d'][$i])
            ];
        }
    }
    
    $newDetails['apply_conditions'] = $_POST['apply_conditions'] ?? '';
    
    // Certs (comma separated)
    $certs_raw = $_POST['certs_raw'] ?? '';
    $newDetails['certs'] = array_filter(array_map('trim', explode(',', $certs_raw)));
    
    // Dosya Yükleme (Görsel)
    $imagePath = $product['image'];
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = time() . '_img_' . preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['image']['name']));
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = 'uploads/' . $fileName;
        }
    }
    
    // Dosya Yükleme (PDF'ler)
    $docTypes = ['tds', 'msds', 'dop', 'guide'];
    foreach ($docTypes as $docKey) {
        $newDetails['docs'][$docKey] = $details['docs'][$docKey] ?? ''; // Keep existing by default
        
        if (isset($_FILES['doc_'.$docKey]) && $_FILES['doc_'.$docKey]['error'] === UPLOAD_ERR_OK) {
            $fileName = time() . '_' . $docKey . '_' . preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['doc_'.$docKey]['name']));
            if (move_uploaded_file($_FILES['doc_'.$docKey]['tmp_name'], $uploadDir . $fileName)) {
                $newDetails['docs'][$docKey] = 'uploads/' . $fileName;
            }
        }
    }
    
    // Galeri Yükleme ve Silme
    $gallery = $details['gallery'] ?? []; // Existing gallery
    
    if (isset($_POST['delete_gallery']) && is_array($_POST['delete_gallery'])) {
        foreach ($_POST['delete_gallery'] as $delImg) {
            if (($key = array_search($delImg, $gallery)) !== false) {
                unset($gallery[$key]);
                if(file_exists('../' . $delImg)) unlink('../' . $delImg);
            }
        }
        $gallery = array_values($gallery); // Re-index
    }

    if (isset($_FILES['gallery'])) {
        $fileCount = count($_FILES['gallery']['name']);
        for ($i = 0; $i < $fileCount; $i++) {
            if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                $fileName = time() . '_' . $i . '_gal_' . preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['gallery']['name'][$i]));
                if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $uploadDir . $fileName)) {
                    $gallery[] = 'uploads/' . $fileName;
                }
            }
        }
    }
    $newDetails['gallery'] = $gallery;
    
    $details_json = json_encode($newDetails, JSON_UNESCAPED_UNICODE);
    
    if ($id > 0) {
        // --- LOG İŞLEMİ (Değişiklikten önceki hali yedekle) ---
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'product_edit', ?, ?)");
        $logStmt->execute(["'$title' ($code) ürünü güncellendi", $id, json_encode($product, JSON_UNESCAPED_UNICODE)]);
        // ----------------------------------------------------
        
        $stmt = $pdo->prepare("UPDATE products SET code=?, title=?, subtitle=?, description=?, category=?, image=?, is_featured=?, details_json=? WHERE id=?");
        $stmt->execute([$code, $title, $subtitle, $description, $category, $imagePath, $is_featured, $details_json, $id]);
        $message = "Ürün başarıyla güncellendi.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (code, title, subtitle, description, category, image, is_featured, details_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$code, $title, $subtitle, $description, $category, $imagePath, $is_featured, $details_json]);
        $id = $pdo->lastInsertId();
        $message = "Yeni ürün başarıyla eklendi.";
    }
    
    // Güncel veriyi tekrar çek
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    $details = $newDetails;
}
?>

<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;"><?= $id > 0 ? 'Ürünü Düzenle' : 'Yeni Ürün Ekle' ?></h2>
    <a href="products.php" class="btn btn-outline">← Listeye Dön</a>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<div class="tab-nav" style="border-bottom: 2px solid var(--border-light); margin-bottom:20px; display:flex; gap:10px;">
    <div class="tab-item active" onclick="switchTab('basic')">Temel Bilgiler</div>
    <div class="tab-item" onclick="switchTab('features')">Teknik ve Öne Çıkanlar</div>
    <div class="tab-item" onclick="switchTab('desc')">Detaylı Açıklama (Zengin Metin)</div>
    <div class="tab-item" onclick="switchTab('apply')">Uygulama Adımları</div>
    <div class="tab-item" onclick="switchTab('docs')">Dökümanlar (PDF)</div>
</div>

<div class="card">
    <form method="POST" action="" enctype="multipart/form-data" id="productForm">
        
        <!-- TEMEL BİLGİLER -->
        <div class="tab-content active" id="tab-basic">
            <div style="display:flex; gap:20px;">
                <div class="form-group" style="flex:1;">
                    <label>Ürün Kodu (Örn: DF-100)</label>
                    <input type="text" name="code" class="form-control" required value="<?= htmlspecialchars($product['code']) ?>">
                </div>
                <div class="form-group" style="flex:2;">
                    <label>Ürün Adı</label>
                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($product['title']) ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Alt Başlık / Slogan (Örn: Yüksek Performans Silikonize Mastik)</label>
                <input type="text" name="subtitle" class="form-control" value="<?= htmlspecialchars($product['subtitle'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control">
                    <?php
                    $categories = [
                        'silikon' => 'Silikon',
                        'mastik' => 'Mastik',
                        'yapistirici' => 'Yapıştırıcı',
                        'kopuk' => 'Köpük',
                        'sprey' => 'Sprey Boya',
                        'aksesuar' => 'Aksesuar'
                    ];
                    foreach ($categories as $val => $label) {
                        $selected = ($product['category'] === $val) ? 'selected' : '';
                        echo "<option value=\"$val\" $selected>$label</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Kısa Açıklama (Ürün listeleme kartında görünecek özet metin)</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Ürün Görseli</label>
                <?php if (!empty($product['image'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="../<?= htmlspecialchars($product['image']) ?>" alt="Ürün" style="max-height:100px; border-radius:4px; border:1px solid #dee2e6; padding: 4px; background: #fff;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="form-group" style="margin-top:20px; border-top:1px solid #ddd; padding-top:20px;">
                <label>Ek Görseller (Ürün Galerisi)</label>
                <p style="font-size:12px; color:var(--text-muted); margin-top:0;">CTRL (Windows) veya CMD (Mac) tuşuna basılı tutarak birden fazla fotoğraf seçebilirsiniz.</p>
                
                <?php if (!empty($details['gallery'])): ?>
                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px;">
                        <?php foreach($details['gallery'] as $galImg): ?>
                            <div style="position:relative; width:80px; height:80px; border:1px solid #ddd; border-radius:4px; overflow:hidden;" class="gal-thumb">
                                <img src="../<?= htmlspecialchars($galImg) ?>" style="width:100%; height:100%; object-fit:cover;">
                                <label style="position:absolute; bottom:0; left:0; right:0; background:rgba(255,0,0,0.8); color:white; font-size:10px; text-align:center; cursor:pointer; padding:2px 0; margin:0;">
                                    <input type="checkbox" name="delete_gallery[]" value="<?= htmlspecialchars($galImg) ?>" style="display:none;" onchange="this.parentElement.style.background = this.checked ? 'black' : 'rgba(255,0,0,0.8)'; this.parentElement.innerHTML = this.checked ? '<input type=\\\'checkbox\\\' name=\\\'delete_gallery[]\\\' value=\\\''+this.value+'\\\' checked style=\\\'display:none;\\\'>Silinecek' : '<input type=\\\'checkbox\\\' name=\\\'delete_gallery[]\\\' value=\\\''+this.value+'\\\' style=\\\'display:none;\\\'>Sil Seç';">
                                    Sil Seç
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <input type="file" name="gallery[]" multiple class="form-control" accept="image/*">
            </div>
            
            <script>
                // Basit bir toggle efekti için dinleyici eklendi yukarıya inline olarak (onchange ile).
            </script>
            
            <div class="form-group" style="background: var(--bg-tint-soft); padding: 15px; border-radius: 4px; border: 1px solid var(--border-light);">
                <label style="display:flex; align-items:center; gap:10px; margin:0; cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?> style="width:20px; height:20px;">
                    <strong style="color:var(--accent);">Anasayfada (Öne Çıkanlarda) Gösterilsin mi?</strong>
                </label>
            </div>
        </div>

        <!-- TEKNİK VE ÖNE ÇIKANLAR -->
        <div class="tab-content" id="tab-features" style="display:none;">
            <h3 class="card-title">Üst Kısım Özellik Tablosu</h3>
            <p style="color:var(--text-muted); margin-bottom:15px; font-size:14px;">Ürün detayında fotoğrafın sağında çıkan kısa teknik bilgiler.</p>
            <div id="attributes_container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom: 15px;">
                <?php foreach($details['attributes'] as $k => $v): ?>
                <div class="form-group" style="margin:0; background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" onclick="this.parentElement.remove()" style="position:absolute; top:5px; right:5px; background:red; color:white; border:none; border-radius:3px; cursor:pointer; padding:2px 6px; font-size:12px;">X</button>
                    <label style="font-size:12px; color:#666;">Özellik Adı</label>
                    <input type="text" name="attr_k[]" class="form-control" value="<?= htmlspecialchars($k) ?>" style="margin-bottom:10px; font-weight:bold;">
                    <label style="font-size:12px; color:#666;">Değer</label>
                    <input type="text" name="attr_v[]" class="form-control" value="<?= htmlspecialchars($v) ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addAttr()" style="margin-bottom:30px; font-size:13px; padding:6px 12px;">+ Yeni Özellik Ekle</button>
            <script>
            function addAttr() {
                const container = document.getElementById('attributes_container');
                const html = `
                <div class="form-group" style="margin:0; background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" onclick="this.parentElement.remove()" style="position:absolute; top:5px; right:5px; background:red; color:white; border:none; border-radius:3px; cursor:pointer; padding:2px 6px; font-size:12px;">X</button>
                    <label style="font-size:12px; color:#666;">Özellik Adı (Örn: Kürleme Sistemi)</label>
                    <input type="text" name="attr_k[]" class="form-control" style="margin-bottom:10px; font-weight:bold;">
                    <label style="font-size:12px; color:#666;">Değer (Örn: Nötr)</label>
                    <input type="text" name="attr_v[]" class="form-control">
                </div>`;
                container.insertAdjacentHTML('beforeend', html);
            }
            </script>
            
            <h3 class="card-title" style="border-top: 1px solid var(--border-light); padding-top:20px;">Avantaj Kutucukları</h3>
            <p style="color:var(--text-muted); margin-bottom:15px; font-size:14px;">"İzosiyanatsız", "Primersiz" gibi alt alta duran özellik alanı. İstediğiniz kadar ekleyip silebilirsiniz.</p>
            <div id="perks_container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom: 15px;">
                <?php 
                $perks = !empty($details['perks']) ? $details['perks'] : [['title'=>'', 'desc'=>'']]; // En az 1 boş gelsin
                foreach($perks as $perk): 
                    $t = $perk['title'] ?? '';
                    $d = $perk['desc'] ?? '';
                ?>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" onclick="this.parentElement.remove()" style="position:absolute; top:5px; right:5px; background:red; color:white; border:none; border-radius:3px; cursor:pointer; padding:2px 6px; font-size:12px;">X</button>
                    <div class="form-group" style="margin-bottom:10px;">
                        <label style="font-size:12px; color:#666;">Öne Çıkan Kelime (Kalın)</label>
                        <input type="text" name="perk_t[]" class="form-control" value="<?= htmlspecialchars($t) ?>" style="font-weight:bold;">
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label style="font-size:12px; color:#666;">Açıklaması</label>
                        <input type="text" name="perk_d[]" class="form-control" value="<?= htmlspecialchars($d) ?>">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addPerk()" style="margin-bottom:30px; font-size:13px; padding:6px 12px;">+ Yeni Avantaj Ekle</button>
            <script>
            function addPerk() {
                const container = document.getElementById('perks_container');
                const html = `
                <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" onclick="this.parentElement.remove()" style="position:absolute; top:5px; right:5px; background:red; color:white; border:none; border-radius:3px; cursor:pointer; padding:2px 6px; font-size:12px;">X</button>
                    <div class="form-group" style="margin-bottom:10px;">
                        <label style="font-size:12px; color:#666;">Öne Çıkan Kelime (Kalın)</label>
                        <input type="text" name="perk_t[]" class="form-control" style="font-weight:bold;">
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label style="font-size:12px; color:#666;">Açıklaması</label>
                        <input type="text" name="perk_d[]" class="form-control">
                    </div>
                </div>`;
                container.insertAdjacentHTML('beforeend', html);
            }
            </script>
            
            <h3 class="card-title" style="border-top: 1px solid var(--border-light); padding-top:20px;">Detaylı Teknik Veriler Tablosu</h3>
            <div id="specs-container">
                <?php foreach($details['specs'] as $spec): ?>
                <div style="display:flex; gap:10px; margin-bottom:10px;">
                    <input type="text" name="spec_k[]" class="form-control" placeholder="Özellik (Örn: Shore A Sertlik)" value="<?= htmlspecialchars($spec['k']) ?>" style="flex:1;">
                    <input type="text" name="spec_v[]" class="form-control" placeholder="Değer (Örn: 55 ± 5)" value="<?= htmlspecialchars($spec['v']) ?>" style="flex:2;">
                    <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="padding:0 10px; color:red; border-color:red;">Sil</button>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline" onclick="addSpec()" style="margin-top:10px;">+ Yeni Teknik Veri Satırı Ekle</button>
        </div>

        <!-- DETAYLI AÇIKLAMA -->
        <div class="tab-content" id="tab-desc" style="display:none;">
            <p style="color:var(--text-muted); margin-bottom:15px; font-size:14px;">Ürün hakkındaki o upuzun metni buradan istediğiniz gibi şekillendirebilirsiniz.</p>
            <textarea name="long_desc" id="long_desc_input" style="display:none;"><?= htmlspecialchars($details['long_desc']) ?></textarea>
            <div id="quill-editor" style="height: 400px; background: #fff; border-radius: 0 0 4px 4px;"></div>
        </div>

        <!-- UYGULAMA ADIMLARI -->
        <div class="tab-content" id="tab-apply" style="display:none;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
                <h3 class="card-title" style="margin:0;">Aşamalı Uygulama Rehberi</h3>
                <button type="button" class="btn btn-outline" onclick="addApplyStep()">+ Yeni Adım Ekle</button>
            </div>
            <div id="apply-steps-container" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom: 30px;">
                <?php foreach($details['apply_steps'] as $index => $step): 
                    $t = $step['title'] ?? '';
                    $d = $step['desc'] ?? '';
                ?>
                <div class="apply-step-box" style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;">
                    <button type="button" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; background:none; border:none; color:red; cursor:pointer; font-weight:bold; padding:5px;">X</button>
                    <div class="form-group" style="margin-bottom:10px;">
                        <label>Adım Başlığı</label>
                        <input type="text" name="step_t[]" class="form-control" value="<?= htmlspecialchars($t) ?>">
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>Adım Açıklaması</label>
                        <textarea name="step_d[]" class="form-control" rows="2"><?= htmlspecialchars($d) ?></textarea>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="form-group">
                <label>Uygulama Koşulları (Alt Kutu)</label>
                <textarea name="apply_conditions" class="form-control" rows="2"><?= htmlspecialchars($details['apply_conditions']) ?></textarea>
            </div>
        </div>

        <!-- DÖKÜMANLAR -->
        <div class="tab-content" id="tab-docs" style="display:none;">
            <h3 class="card-title">PDF Dökümanları Yükle</h3>
            <p style="color:var(--text-muted); margin-bottom:15px; font-size:14px;">Ürün detay sayfasındaki "İndir" linkleri için dosyaları buradan seçin.</p>
            
            <div class="form-group">
                <label>Teknik Veri Sayfası (TDS)</label>
                <?php if(!empty($details['docs']['tds'])): ?><div style="margin-bottom:5px; color:green;">✓ Yüklü: <?= htmlspecialchars(basename($details['docs']['tds'])) ?></div><?php endif; ?>
                <input type="file" name="doc_tds" class="form-control" accept=".pdf">
            </div>
            
            <div class="form-group">
                <label>Güvenlik Bilgi Formu (MSDS)</label>
                <?php if(!empty($details['docs']['msds'])): ?><div style="margin-bottom:5px; color:green;">✓ Yüklü: <?= htmlspecialchars(basename($details['docs']['msds'])) ?></div><?php endif; ?>
                <input type="file" name="doc_msds" class="form-control" accept=".pdf">
            </div>
            
            <div class="form-group">
                <label>Performans Beyanı (DoP)</label>
                <?php if(!empty($details['docs']['dop'])): ?><div style="margin-bottom:5px; color:green;">✓ Yüklü: <?= htmlspecialchars(basename($details['docs']['dop'])) ?></div><?php endif; ?>
                <input type="file" name="doc_dop" class="form-control" accept=".pdf">
            </div>
            
            <div class="form-group">
                <label>Uygulama Kılavuzu</label>
                <?php if(!empty($details['docs']['guide'])): ?><div style="margin-bottom:5px; color:green;">✓ Yüklü: <?= htmlspecialchars(basename($details['docs']['guide'])) ?></div><?php endif; ?>
                <input type="file" name="doc_guide" class="form-control" accept=".pdf">
            </div>
            
            <h3 class="card-title" style="border-top: 1px solid var(--border-light); padding-top:20px;">Sertifikalar</h3>
            <div class="form-group">
                <label>Sertifika İsimleri (Virgül ile ayırın)</label>
                <input type="text" name="certs_raw" class="form-control" value="<?= htmlspecialchars(implode(', ', $details['certs'])) ?>" placeholder="Örn: CE, EN 15651-1, ISO 11600">
            </div>
        </div>

        <div style="padding: 20px 0; border-top: 1px solid #dee2e6; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" onclick="syncEditor()" style="font-size: 16px; padding: 12px 30px;">Kaydet ve Sitede Güncelle</button>
        </div>
    </form>
</div>

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Ürünün detaylı özelliklerini buraya yazın...',
        modules: {
            toolbar: [
                [{ 'header': [3, 4, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });
    
    // Var olan veriyi editöre yükle
    var existingContent = document.getElementById('long_desc_input').value;
    if(existingContent) {
        quill.clipboard.dangerouslyPasteHTML(existingContent);
    }
    
    function syncEditor() {
        var html = quill.root.innerHTML;
        if(html === '<p><br></p>') html = '';
        document.getElementById('long_desc_input').value = html;
    }

    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(function(el) {
            el.style.display = 'none';
            el.classList.remove('active');
        });
        document.querySelectorAll('.tab-item').forEach(function(el) {
            el.classList.remove('active');
        });
        
        document.getElementById('tab-' + tabId).style.display = 'block';
        document.getElementById('tab-' + tabId).classList.add('active');
        event.currentTarget.classList.add('active');
    }
    
    function addSpec() {
        const container = document.getElementById('specs-container');
        const div = document.createElement('div');
        div.style = "display:flex; gap:10px; margin-bottom:10px;";
        div.innerHTML = `
            <input type="text" name="spec_k[]" class="form-control" placeholder="Özellik (Örn: Shore A Sertlik)" style="flex:1;">
            <input type="text" name="spec_v[]" class="form-control" placeholder="Değer (Örn: 55 ± 5)" style="flex:2;">
            <button type="button" class="btn btn-outline" onclick="this.parentElement.remove()" style="padding:0 10px; color:red; border-color:red;">Sil</button>
        `;
        container.appendChild(div);
    }

    function addApplyStep() {
        const container = document.getElementById('apply-steps-container');
        const div = document.createElement('div');
        div.className = 'apply-step-box';
        div.style = "background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px solid #ddd; position:relative;";
        div.innerHTML = `
            <button type="button" onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; background:none; border:none; color:red; cursor:pointer; font-weight:bold; padding:5px;">X</button>
            <div class="form-group" style="margin-bottom:10px;">
                <label>Adım Başlığı</label>
                <input type="text" name="step_t[]" class="form-control" value="">
            </div>
            <div class="form-group" style="margin:0;">
                <label>Adım Açıklaması</label>
                <textarea name="step_d[]" class="form-control" rows="2"></textarea>
            </div>
        `;
        container.appendChild(div);
    }
</script>

<?php
require_once 'partials/footer.php';
?>
