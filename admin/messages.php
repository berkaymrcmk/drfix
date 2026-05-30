<?php
require_once 'partials/header.php';

// Silme veya Okundu işaretleme işlemleri
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'read') {
        $pdo->query("UPDATE messages SET is_read = 1 WHERE id = $id");
    } elseif ($_GET['action'] == 'unread') {
        $pdo->query("UPDATE messages SET is_read = 0 WHERE id = $id");
    } elseif ($_GET['action'] == 'delete') {
        $pdo->query("DELETE FROM messages WHERE id = $id");
    }
    header("Location: messages.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 class="card-title" style="margin:0;">Gelen Mesajlar</h2>
</div>

<div class="card">
    <?php if (count($messages) > 0): ?>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead>
            <tr style="border-bottom: 2px solid #ddd; text-align: left;">
                <th style="padding: 12px 10px;">Durum</th>
                <th style="padding: 12px 10px;">Tarih</th>
                <th style="padding: 12px 10px;">Gönderen</th>
                <th style="padding: 12px 10px;">Konu</th>
                <th style="padding: 12px 10px;">İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
            <tr style="border-bottom: 1px solid #eee; background: <?= $msg['is_read'] ? '#f9f9f9' : '#fff' ?>; <?= $msg['is_read'] ? 'opacity: 0.8;' : 'font-weight: bold;' ?>">
                <td style="padding: 12px 10px;">
                    <?php if ($msg['is_read']): ?>
                        <span style="color: #6c757d; font-size: 12px;">Okundu</span>
                    <?php else: ?>
                        <span style="color: #28a745; font-size: 12px;">Yeni</span>
                    <?php endif; ?>
                </td>
                <td style="padding: 12px 10px;"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></td>
                <td style="padding: 12px 10px;">
                    <?= htmlspecialchars($msg['fullname']) ?><br>
                    <small style="color: #6c757d; font-weight: normal;"><?= htmlspecialchars($msg['email']) ?></small>
                </td>
                <td style="padding: 12px 10px;">
                    <?= htmlspecialchars($msg['subject']) ?>
                    <?php if(!empty($msg['category'])): ?>
                        <br><small style="color: #6c757d; font-weight: normal;"><?= htmlspecialchars($msg['category']) ?></small>
                    <?php endif; ?>
                </td>
                <td style="padding: 12px 10px; display: flex; gap: 8px;">
                    <button class="btn btn-outline" style="padding: 4px 8px; font-size: 12px;" onclick="document.getElementById('modal-<?= $msg['id'] ?>').style.display='block'">Oku</button>
                    <?php if ($msg['is_read']): ?>
                        <a href="?action=unread&id=<?= $msg['id'] ?>" class="btn btn-outline" style="padding: 4px 8px; font-size: 12px;">Okunmadı İşaretle</a>
                    <?php endif; ?>
                    <a href="?action=delete&id=<?= $msg['id'] ?>" class="btn btn-outline" style="padding: 4px 8px; font-size: 12px; color: red; border-color: red;" onclick="return confirm('Bu mesajı silmek istediğinize emin misiniz?')">Sil</a>
                </td>
            </tr>

            <!-- Modal for Message Details -->
            <div id="modal-<?= $msg['id'] ?>" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.5);">
                <div style="background-color:#fff; margin:5% auto; padding:30px; border-radius:8px; width:600px; max-width:90%; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 15px;">
                        <div>
                            <h3 style="margin:0; font-size:20px;"><?= htmlspecialchars($msg['subject']) ?></h3>
                            <div style="font-size:13px; color:#6c757d; margin-top:5px;"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></div>
                        </div>
                        <button onclick="document.getElementById('modal-<?= $msg['id'] ?>').style.display='none'" style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
                    </div>
                    
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 6px;">
                        <div><strong>Ad Soyad:</strong> <?= htmlspecialchars($msg['fullname']) ?></div>
                        <div><strong>E-posta:</strong> <a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a></div>
                        <div><strong>Telefon:</strong> <?= htmlspecialchars($msg['phone']) ?: '-' ?></div>
                        <div><strong>Firma:</strong> <?= htmlspecialchars($msg['company']) ?: '-' ?></div>
                        <div><strong>Konu:</strong> <?= htmlspecialchars($msg['subject']) ?></div>
                        <div><strong>Kategori:</strong> <?= htmlspecialchars($msg['category']) ?: '-' ?></div>
                    </div>

                    <div style="background: #fff; padding: 15px; border: 1px solid #eee; border-radius: 6px; min-height: 100px; white-space: pre-wrap; line-height: 1.6;"><?= htmlspecialchars($msg['message']) ?></div>
                    
                    <div style="margin-top:20px; text-align:right;">
                        <?php if (!$msg['is_read']): ?>
                            <a href="?action=read&id=<?= $msg['id'] ?>" class="btn btn-primary" style="margin-right:10px;">Okundu Olarak İşaretle & Kapat</a>
                        <?php endif; ?>
                        <button onclick="document.getElementById('modal-<?= $msg['id'] ?>').style.display='none'" class="btn btn-outline">Kapat</button>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="color:var(--text-muted);">Hiç mesajınız bulunmuyor.</p>
    <?php endif; ?>
</div>

<?php require_once 'partials/footer.php'; ?>
