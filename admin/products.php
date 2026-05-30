<?php
require_once 'partials/header.php';

// Silme işlemi
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    
    // --- LOG İŞLEMİ ---
    $prodToDel = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $prodToDel->execute([$delId]);
    if ($pdel = $prodToDel->fetch(PDO::FETCH_ASSOC)) {
        $logStmt = $pdo->prepare("INSERT INTO revisions (action_name, action_type, entity_id, old_data) VALUES (?, 'product_delete', ?, ?)");
        $logStmt->execute(["'{$pdel['title']}' ({$pdel['code']}) ürünü silindi", $delId, json_encode($pdel, JSON_UNESCAPED_UNICODE)]);
    }
    // ------------------
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$delId]);
    $message = "Ürün başarıyla silindi.";
}

// Ürünleri Çek
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">Ürünler Modülü</h2>
    <a href="product-edit.php" class="btn btn-primary">+ Yeni Ürün Ekle</a>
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
                <th style="padding:12px;">Ürün Kodu</th>
                <th style="padding:12px;">Ürün Adı</th>
                <th style="padding:12px;">Kategori</th>
                <th style="padding:12px;">Öne Çıkan</th>
                <th style="padding:12px; text-align:right;">İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr style="border-bottom: 1px solid var(--border-light);">
                <td style="padding:12px;">
                    <?php if ($p['image']): ?>
                        <img src="../<?= htmlspecialchars($p['image']) ?>" alt="" style="width:50px; height:50px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                    <?php else: ?>
                        <div style="width:50px; height:50px; background:#eee; border-radius:4px;"></div>
                    <?php endif; ?>
                </td>
                <td style="padding:12px;"><strong><?= htmlspecialchars($p['code']) ?></strong></td>
                <td style="padding:12px;"><?= htmlspecialchars($p['title']) ?></td>
                <td style="padding:12px;"><span style="background:var(--bg-tint); padding:4px 8px; border-radius:4px; font-size:13px;"><?= htmlspecialchars($p['category']) ?></span></td>
                <td style="padding:12px;">
                    <?php if ($p['is_featured']): ?>
                        <span style="color:green; font-weight:bold;">Evet</span>
                    <?php else: ?>
                        <span style="color:#999;">Hayır</span>
                    <?php endif; ?>
                </td>
                <td style="padding:12px; text-align:right;">
                    <a href="product-edit.php?id=<?= $p['id'] ?>" class="btn btn-outline" style="padding:6px 12px; font-size:13px;">Düzenle</a>
                    <a href="products.php?delete=<?= $p['id'] ?>" onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')" class="btn btn-outline" style="padding:6px 12px; font-size:13px; color:red; border-color:red;">Sil</a>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($products)): ?>
            <tr>
                <td colspan="6" style="padding:20px; text-align:center; color:var(--text-muted);">Henüz hiç ürün eklenmemiş.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once 'partials/footer.php';
?>
