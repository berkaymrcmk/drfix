<?php
require_once 'partials/header.php';

// Stats
$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$blogsCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$messagesCount = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$policiesCount = $pdo->query("SELECT COUNT(*) FROM policies")->fetchColumn();

// Logs
$logs = $pdo->query("SELECT * FROM revisions ORDER BY id DESC LIMIT 10")->fetchAll();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <h2 class="card-title" style="margin:0;">Yönetim Paneli Özeti</h2>
    <div style="font-size:14px; color:var(--text-muted);">Sistem Durumu: <span style="color:green; font-weight:bold;">Aktif</span></div>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom:30px;">
    <div class="card" style="margin-bottom:0; text-align:center; padding:30px 20px;">
        <div style="font-size:36px; font-weight:700; color:var(--accent);"><?= $productsCount ?></div>
        <div style="font-size:14px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-top:10px;">Toplam Ürün</div>
    </div>
    <div class="card" style="margin-bottom:0; text-align:center; padding:30px 20px;">
        <div style="font-size:36px; font-weight:700; color:var(--accent);"><?= $blogsCount ?></div>
        <div style="font-size:14px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-top:10px;">Blog Yazısı</div>
    </div>
    <div class="card" style="margin-bottom:0; text-align:center; padding:30px 20px;">
        <div style="font-size:36px; font-weight:700; color:var(--accent);"><?= $policiesCount ?></div>
        <div style="font-size:14px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-top:10px;">Politika & Sertifika</div>
    </div>
    <div class="card" style="margin-bottom:0; text-align:center; padding:30px 20px;">
        <div style="font-size:36px; font-weight:700; color:var(--accent);"><?= $messagesCount ?></div>
        <div style="font-size:14px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-top:10px;">Gelen Mesaj</div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px;">
    <div class="card" style="margin:0;">
        <h3 class="card-title">Son İşlemler (Log Kayıtları)</h3>
        <?php if(empty($logs)): ?>
            <p style="color:var(--text-muted);">Henüz bir işlem kaydı bulunmuyor.</p>
        <?php else: ?>
            <table style="width:100%; text-align:left; border-collapse:collapse; margin-top:20px; font-size:14px;">
                <thead>
                    <tr style="border-bottom:2px solid var(--border-light);">
                        <th style="padding:12px 0;">İşlem Özeti</th>
                        <th style="padding:12px 0;">Tür</th>
                        <th style="padding:12px 0; text-align:right;">Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr style="border-bottom:1px solid var(--border-light);">
                        <td style="padding:12px 0; font-weight:500; color:var(--text-main);"><?= htmlspecialchars($log['action_name']) ?></td>
                        <td style="padding:12px 0;">
                            <span style="background:var(--bg-tint); padding:4px 8px; border-radius:4px; font-size:12px; color:var(--text-muted); font-family:var(--mono);">
                                <?= htmlspecialchars($log['action_type']) ?>
                            </span>
                        </td>
                        <td style="padding:12px 0; text-align:right; color:var(--text-muted);">
                            <?= date('d M Y, H:i', strtotime($log['created_at'])) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card" style="margin:0;">
            <h3 class="card-title">Hızlı Kısayollar</h3>
            <div style="display:flex; flex-direction:column; gap:10px;">
                <a href="product-edit.php" class="btn btn-primary" style="justify-content:center; box-sizing:border-box;">+ Yeni Ürün Ekle</a>
                <a href="blog-edit.php" class="btn btn-outline" style="justify-content:center; box-sizing:border-box;">+ Yeni Blog Yazısı</a>
                <a href="policies.php" class="btn btn-outline" style="justify-content:center; box-sizing:border-box;">Politikaları Yönet</a>
                <a href="homepage.php" class="btn btn-outline" style="justify-content:center; box-sizing:border-box;">Anasayfayı Düzenle</a>
            </div>
        </div>
        
        <div class="card" style="margin:0; background:var(--bg-tint-soft);">
            <h3 class="card-title">Sistem Bilgisi</h3>
            <ul style="list-style:none; padding:0; margin:0; font-size:13px; color:var(--text-muted); display:flex; flex-direction:column; gap:8px;">
                <li style="display:flex; justify-content:space-between;"><span>Kullanıcı:</span> <strong>Yönetici</strong></li>
                <li style="display:flex; justify-content:space-between;"><span>Veritabanı:</span> <strong>Aktif</strong></li>
                <li style="display:flex; justify-content:space-between;"><span>Sunucu Zamanı:</span> <strong><?= date('H:i') ?></strong></li>
            </ul>
        </div>
    </div>
</div>

<?php
require_once 'partials/footer.php';
?>
