<?php
require_once 'partials/header.php';

$message = '';
$error = '';

if (isset($_GET['undo']) && is_numeric($_GET['undo'])) {
    $undoId = (int)$_GET['undo'];
    
    $revStmt = $pdo->prepare("SELECT * FROM revisions WHERE id = ?");
    $revStmt->execute([$undoId]);
    $rev = $revStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($rev) {
        $oldData = json_decode($rev['old_data'], true);
        
        try {
            $pdo->beginTransaction();
            
            if ($rev['action_type'] === 'settings') {
                $updStmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
                foreach ($oldData as $k => $v) {
                    $updStmt->execute([$v, $k]);
                }
                $message = "Anasayfa içerikleri başarıyla eski haline getirildi.";
                
            } elseif ($rev['action_type'] === 'seo_anasayfa') {
                $updStmt = $pdo->prepare("UPDATE pages SET seo_title = ?, seo_description = ?, seo_keywords = ? WHERE slug = 'anasayfa'");
                $updStmt->execute([
                    $oldData['seo_title'] ?? '',
                    $oldData['seo_description'] ?? '',
                    $oldData['seo_keywords'] ?? ''
                ]);
                $message = "Anasayfa SEO ayarları başarıyla eski haline getirildi.";
                
            } elseif ($rev['action_type'] === 'product_edit') {
                // UPDATE products
                $updStmt = $pdo->prepare("UPDATE products SET code=?, title=?, subtitle=?, description=?, category=?, image=?, is_featured=?, details_json=? WHERE id=?");
                $updStmt->execute([
                    $oldData['code'] ?? '',
                    $oldData['title'] ?? '',
                    $oldData['subtitle'] ?? '',
                    $oldData['description'] ?? '',
                    $oldData['category'] ?? '',
                    $oldData['image'] ?? '',
                    $oldData['is_featured'] ?? 0,
                    $oldData['details_json'] ?? '',
                    $rev['entity_id']
                ]);
                $message = "Ürün düzenlemesi başarıyla geri alındı.";
                
            } elseif ($rev['action_type'] === 'product_delete') {
                // INSERT back into products
                $insStmt = $pdo->prepare("INSERT INTO products (id, code, title, subtitle, description, category, image, is_featured, details_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insStmt->execute([
                    $oldData['id'],
                    $oldData['code'] ?? '',
                    $oldData['title'] ?? '',
                    $oldData['subtitle'] ?? '',
                    $oldData['description'] ?? '',
                    $oldData['category'] ?? '',
                    $oldData['image'] ?? '',
                    $oldData['is_featured'] ?? 0,
                    $oldData['details_json'] ?? ''
                ]);
                $message = "Silinen ürün başarıyla kurtarıldı.";
            }
            
            // Delete the revision record after successful rollback
            $delStmt = $pdo->prepare("DELETE FROM revisions WHERE id = ?");
            $delStmt->execute([$undoId]);
            
            $pdo->commit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Geri alma sırasında bir hata oluştu: " . $e->getMessage();
        }
    } else {
        $error = "Geri alınacak kayıt bulunamadı.";
    }
}

// Veritabanı şişmesin diye 1 saatten eski logları otomatik sil
$pdo->exec("DELETE FROM revisions WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR)");

$logs = $pdo->query("SELECT * FROM revisions ORDER BY created_at DESC")->fetchAll();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">İşlem Geçmişi ve Geri Alma</h2>
</div>

<p style="color:var(--text-muted); margin-bottom:20px;">Sistemde yapılan son değişiklikler aşağıda listelenmektedir. Hatalı bir işlem yaptığınızda <strong>Geri Al</strong> butonunu kullanarak sayfayı veya ürünü saniyeler içinde eski haline döndürebilirsiniz.</p>

<?php if ($message): ?>
<div style="background:#d4edda; color:#155724; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #c3e6cb;">
    <?= htmlspecialchars($message) ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:4px; margin-bottom:20px; border: 1px solid #f5c6cb;">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<div class="card">
    <table style="width:100%; border-collapse: collapse; text-align:left;">
        <thead>
            <tr style="border-bottom: 2px solid var(--border-light);">
                <th style="padding:12px; width: 180px;">Tarih / Saat</th>
                <th style="padding:12px;">İşlem Adı</th>
                <th style="padding:12px; text-align:right;">Aksiyon</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr style="border-bottom: 1px solid var(--border-light);">
                <td style="padding:12px; color:var(--text-muted); font-size:14px;">
                    <?= date('d.m.Y H:i', strtotime($log['created_at'])) ?>
                </td>
                <td style="padding:12px;">
                    <strong style="color:var(--text-main);"><?= htmlspecialchars($log['action_name']) ?></strong>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">
                        Tür: <span style="background:var(--bg-tint); padding:2px 6px; border-radius:4px;"><?= htmlspecialchars($log['action_type']) ?></span>
                    </div>
                </td>
                <td style="padding:12px; text-align:right;">
                    <a href="logs.php?undo=<?= $log['id'] ?>" onclick="return confirm('Bu işlemi geri almak istediğinize emin misiniz?')" class="btn btn-outline" style="padding:6px 12px; font-size:13px; color:var(--accent); border-color:var(--accent);">
                        ↩ Değişikliği Geri Al
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($logs)): ?>
            <tr>
                <td colspan="3" style="padding:30px; text-align:center; color:var(--text-muted);">
                    Henüz kayıt altına alınmış bir değişiklik (yedek) bulunmuyor.<br>
                    <span style="font-size:13px;">(Sistemde düzenleme veya silme işlemi yaptığınızda burada listelenecektir.)</span>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once 'partials/footer.php';
?>
