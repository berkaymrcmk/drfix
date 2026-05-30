<?php
require_once 'partials/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$blog = [
    'title' => '',
    'slug' => '',
    'category' => '',
    'summary' => '',
    'content' => '',
    'image' => '',
    'author_name' => '',
    'author_role' => '',
    'read_time' => 5,
    'is_featured' => 0
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();
    if (!$blog) {
        die("Blog yazısı bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    
    // Basit bir slug oluşturucu
    function createSlug($str) {
        $str = mb_strtolower($str, 'UTF-8');
        $str = str_replace(
            ['ç', 'ğ', 'ı', 'ö', 'ş', 'ü', ' '],
            ['c', 'g', 'i', 'o', 's', 'u', '-'],
            $str
        );
        return preg_replace('/[^a-z0-9\-]/', '', $str);
    }
    
    $slug = $_POST['slug'] ?: createSlug($title);
    $category = $_POST['category'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $content = $_POST['content'] ?? '';
    $author_name = $_POST['author_name'] ?? '';
    $author_role = $_POST['author_role'] ?? '';
    $read_time = (int)($_POST['read_time'] ?? 5);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    $imagePath = $blog['image'];
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = time() . '_blog.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = 'uploads/' . $fileName;
        }
    }
    
    if ($id > 0) {
        // --- LOG İŞLEMİ (Değişiklikten önceki hali yedekle) ---
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'blog_edit', ?, ?)");
        $logStmt->execute(["'$title' yazısı güncellendi", $id, json_encode($blog, JSON_UNESCAPED_UNICODE)]);
        // ----------------------------------------------------
        
        $stmt = $pdo->prepare("UPDATE blogs SET title=?, slug=?, category=?, summary=?, content=?, image=?, author_name=?, author_role=?, read_time=?, is_featured=? WHERE id=?");
        $stmt->execute([$title, $slug, $category, $summary, $content, $imagePath, $author_name, $author_role, $read_time, $is_featured, $id]);
        $message = "Blog yazısı başarıyla güncellendi.";
        
        // Refresh data
        $blog = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $blog->execute([$id]);
        $blog = $blog->fetch();
        
    } else {
        $stmt = $pdo->prepare("INSERT INTO blogs (title, slug, category, summary, content, image, author_name, author_role, read_time, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $category, $summary, $content, $imagePath, $author_name, $author_role, $read_time, $is_featured]);
        $id = $pdo->lastInsertId();
        $message = "Blog yazısı başarıyla eklendi.";
        
        // Refresh data
        $blog = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $blog->execute([$id]);
        $blog = $blog->fetch();
    }
}
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;"><?= $id > 0 ? 'Blog Düzenle' : 'Yeni Blog Ekle' ?></h2>
    <a href="blogs.php" class="btn btn-outline">Listeye Dön</a>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data" onsubmit="syncQuill()">
    <div class="card" style="display:grid; grid-template-columns: 2fr 1fr; gap:30px;">
        
        <!-- Sol Sütun (İçerik) -->
        <div>
            <div class="form-group">
                <label>Yazı Başlığı *</label>
                <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($blog['title']) ?>">
            </div>
            
            <div class="form-group">
                <label>Kısa Özet (Liste Görünümü İçin) *</label>
                <textarea name="summary" class="form-control" rows="3" required><?= htmlspecialchars($blog['summary']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Makale İçeriği (Zengin Metin) *</label>
                <input type="hidden" name="content" id="hidden_content">
                <div id="editor-container" style="height: 400px; background:#fff; border-radius:0 0 4px 4px; border-color:var(--border-light);"><?= $blog['content'] ?></div>
            </div>
        </div>

        <!-- Sağ Sütun (Ayarlar) -->
        <div style="background:var(--bg-tint-soft); padding:20px; border-radius:8px; border:1px solid var(--border-light); height:fit-content;">
            
            <div class="form-group">
                <label>Kapak Görseli</label>
                <?php if ($blog['image']): ?>
                    <div style="margin-bottom:10px;">
                        <img src="../<?= htmlspecialchars($blog['image']) ?>" style="width:100%; max-height:150px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            
            <div class="form-group" style="margin-top:20px;">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" placeholder="Örn: Teknik, Saha Notu..." value="<?= htmlspecialchars($blog['category']) ?>">
            </div>
            
            <div style="display:flex; gap:10px;">
                <div class="form-group" style="flex:1;">
                    <label>Okuma Süresi (Dk)</label>
                    <input type="number" name="read_time" class="form-control" value="<?= htmlspecialchars($blog['read_time']) ?>">
                </div>
            </div>

            <div class="form-group" style="margin-top:10px;">
                <label>Yazar Adı</label>
                <input type="text" name="author_name" class="form-control" placeholder="Örn: Dr. Murat Yıldız" value="<?= htmlspecialchars($blog['author_name']) ?>">
            </div>
            
            <div class="form-group">
                <label>Yazar Unvanı</label>
                <input type="text" name="author_role" class="form-control" placeholder="Örn: Ar-Ge Müdürü" value="<?= htmlspecialchars($blog['author_role']) ?>">
            </div>

            <div class="form-group" style="margin-top:10px;">
                <label>URL Uzantısı (Slug) - Opsiyonel</label>
                <input type="text" name="slug" class="form-control" placeholder="Otomatik oluşturulur" value="<?= htmlspecialchars($blog['slug']) ?>">
            </div>

            <div class="form-group" style="margin-top:20px; border-top:1px solid #ddd; padding-top:20px;">
                <label style="display:flex; align-items:center; cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= $blog['is_featured'] ? 'checked' : '' ?> style="margin-right:10px; width:20px; height:20px;">
                    <strong>Bu Yazıyı "Öne Çıkan" Olarak İşaretle</strong>
                </label>
                <p style="font-size:12px; color:var(--text-muted); margin-top:5px; margin-left:30px;">Blog sayfasının en üstünde büyük olarak gösterilir.</p>
            </div>
            
            <div style="margin-top:30px;">
                <button type="submit" class="btn btn-primary" style="width:100%; font-size:16px; padding:12px;">Kaydet ve Yayınla</button>
            </div>
        </div>

    </div>
</form>

<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    function syncQuill() {
        document.getElementById('hidden_content').value = quill.root.innerHTML;
    }
</script>

<?php require_once 'partials/footer.php'; ?>
