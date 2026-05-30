<?php
require_once 'partials/header.php';

// Silme işlemi
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    
    // --- LOG İŞLEMİ ---
    $blogToDel = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $blogToDel->execute([$delId]);
    if ($bdel = $blogToDel->fetch(PDO::FETCH_ASSOC)) {
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'blog_delete', ?, ?)");
        $logStmt->execute(["'{$bdel['title']}' yazısı silindi", $delId, json_encode($bdel, JSON_UNESCAPED_UNICODE)]);
    }
    // ------------------
    
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->execute([$delId]);
    $message = "Blog yazısı başarıyla silindi.";
}

// Blogları Çek
$blogs = $pdo->query("SELECT * FROM blogs ORDER BY id DESC")->fetchAll();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">Blog Yönetimi</h2>
    <a href="blog-edit.php" class="btn btn-primary">+ Yeni Yazı Ekle</a>
</div>

<?php if (isset($message)): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<div class="card">
    <table style="width:100%; border-collapse: collapse; text-align:left;">
        <thead>
            <tr style="border-bottom: 2px solid var(--border-light);">
                <th style="padding:12px;">Görsel</th>
                <th style="padding:12px;">Başlık</th>
                <th style="padding:12px;">Kategori</th>
                <th style="padding:12px;">Yazar</th>
                <th style="padding:12px;">Öne Çıkan</th>
                <th style="padding:12px; text-align:right;">İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($blogs as $b): ?>
            <tr style="border-bottom: 1px solid var(--border-light);">
                <td style="padding:12px;">
                    <?php if ($b['image']): ?>
                        <img src="../<?= htmlspecialchars($b['image']) ?>" alt="" style="width:60px; height:40px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                    <?php else: ?>
                        <div style="width:60px; height:40px; background:#eee; border-radius:4px;"></div>
                    <?php endif; ?>
                </td>
                <td style="padding:12px;">
                    <strong><?= htmlspecialchars($b['title']) ?></strong>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:4px;"><?= date('d.m.Y H:i', strtotime($b['created_at'])) ?></div>
                </td>
                <td style="padding:12px;"><span style="background:var(--bg-tint); padding:4px 8px; border-radius:4px; font-size:13px;"><?= htmlspecialchars($b['category']) ?></span></td>
                <td style="padding:12px;"><?= htmlspecialchars($b['author_name']) ?></td>
                <td style="padding:12px;">
                    <?php if ($b['is_featured']): ?>
                        <span style="color:green; font-weight:bold;">Evet</span>
                    <?php else: ?>
                        <span style="color:#999;">Hayır</span>
                    <?php endif; ?>
                </td>
                <td style="padding:12px; text-align:right;">
                    <a href="blog-edit.php?id=<?= $b['id'] ?>" class="btn btn-outline" style="padding:6px 12px; font-size:13px;">Düzenle</a>
                    <a href="blogs.php?delete=<?= $b['id'] ?>" onclick="return confirm('Bu yazıyı silmek istediğinize emin misiniz?')" class="btn btn-outline" style="padding:6px 12px; font-size:13px; color:red; border-color:red;">Sil</a>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($blogs)): ?>
            <tr>
                <td colspan="6" style="padding:20px; text-align:center; color:var(--text-muted);">Henüz hiç blog yazısı eklenmemiş.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once 'partials/footer.php';
?>
