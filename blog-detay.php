<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    die("Yazı bulunamadı.");
}

// İlgili yazılar (Aynı kategoriden, kendisi hariç, rastgele 3 adet)
$relStmt = $pdo->prepare("SELECT * FROM blogs WHERE category = ? AND id != ? ORDER BY RAND() LIMIT 3");
$relStmt->execute([$blog['category'], $id]);
$related = $relStmt->fetchAll();

// Eğer aynı kategoride 3 tane yoksa, eksik olanları rastgele kategorilerden tamamla
if (count($related) < 3) {
    $needed = 3 - count($related);
    
    // Zaten bulduğumuz id'leri hariç tutmak için
    $excludeIds = [$id];
    foreach ($related as $r) {
        $excludeIds[] = $r['id'];
    }
    
    $inQuery = implode(',', array_fill(0, count($excludeIds), '?'));
    $fillStmt = $pdo->prepare("SELECT * FROM blogs WHERE id NOT IN ($inQuery) ORDER BY RAND() LIMIT $needed");
    $fillStmt->execute($excludeIds);
    $fillBlogs = $fillStmt->fetchAll();
    
    $related = array_merge($related, $fillBlogs);
}
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($blog['title']) ?> — Dr.Fix Blog</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="Blog Detay">

<div class="topbar">
  <div class="wrap">
    <div class="links"><a href="hakkimizda.php">Hakkımızda</a><a href="insan-kaynaklari.php">İnsan Kaynakları</a><a href="politikalar.php">Politikalar</a><a href="blog.php">Blog</a></div>
    <div class="meta"><div class="lang">
        <a href="#" class="active"><span class="flag flag-tr"></span>TR</a>
      </div><span>✉ info@drfix.com</span><span>☎ +90 216 000 00 00</span></div>
  </div>
</div>

<header class="header">
  <div class="wrap">
    <a href="index.php" class="brand"><img src="assets/logo.png" alt="dr.fix" class="brand-logo"></a>
    <nav class="nav">
      <a href="index.php">Anasayfa</a>
      <a href="urunler.php">Ürünler</a>
      <a href="hakkimizda.php">Hakkımızda</a>
      <a href="blog.php" class="active">Blog</a>
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head" style="padding-bottom:32px">
  <div class="wrap" style="max-width: 880px">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><a href="blog.php">Blog</a><span class="sep">/</span><span><?= htmlspecialchars($blog['category']) ?></span></div>
    <span class="tag" style="font-size:11px; letter-spacing:0.15em; text-transform:uppercase; color:var(--blue); font-weight:600;"><?= htmlspecialchars($blog['category']) ?></span>
    <h1 style="margin-top:12px; font-size:clamp(36px, 4.5vw, 56px);"><?= htmlspecialchars($blog['title']) ?></h1>
    <div class="article-meta" style="margin-top:32px">
      <div class="author"><?= htmlspecialchars($blog['author_name']) ?> <?= $blog['author_role'] ? '· ' . htmlspecialchars($blog['author_role']) : '' ?></div>
      <div><?= date('d M Y', strtotime($blog['created_at'])) ?></div>
      <div><?= $blog['read_time'] ?> dk okuma</div>
      <div>Paylaş: LinkedIn · X · E-posta</div>
    </div>
  </div>
</section>

<article class="article">
  <?php if($blog['image']): ?>
  <div class="hero-img"><img src="<?= htmlspecialchars($blog['image']) ?>" alt=""></div>
  <?php endif; ?>

  <div class="content-body ql-editor" style="padding: 0; overflow: visible; font-family: inherit; font-size: inherit; color: inherit;">
    <?= $blog['content'] ?> <!-- Zengin metin olduğu için htmlspecialchars koymuyoruz -->
  </div>
</article>

<!-- RELATED -->
<?php if(!empty($related)): ?>
<section style="background: var(--bg-tint-soft)">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">İlgili Yazılar</span><h2>Bu yazıyı okuyanlar<br>şunları da okudu.</h2></div></div>
    <div class="blog-list">
      <?php foreach($related as $r): ?>
      <a href="blog-detay.php?id=<?= $r['id'] ?>" class="bl-card">
          <div class="img">
              <?php if($r['image']): ?>
                  <img src="<?= htmlspecialchars($r['image']) ?>" alt="">
              <?php else: ?>
                  <div style="width:100%; height:100%; background:#eee;"></div>
              <?php endif; ?>
          </div>
          <span class="tag"><?= htmlspecialchars($r['category']) ?></span>
          <h4><?= htmlspecialchars($r['title']) ?></h4>
          <p><?= htmlspecialchars($r['summary']) ?></p>
          <div class="meta">
              <span><?= $r['read_time'] ?> dk</span>
              <span><?= date('d M Y', strtotime($r['created_at'])) ?></span>
          </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a href="index.php" class="brand"><img src="assets/logo-white.png" alt="dr.fix" class="brand-logo"></a>
        <p class="blurb">2008'den beri inşaat, cam, denizcilik, otomotiv ve endüstri için yüksek performanslı yapıştırıcı sistemleri üretiyoruz.</p>
        <div class="socials">
          <a href="#" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zM8 17H6V10h2v7zM7 9a1 1 0 110-2 1 1 0 010 2zm11 8h-2v-3.5c0-.83-.67-1.5-1.5-1.5S13 12.67 13 13.5V17h-2v-7h2v1.1c.5-.7 1.3-1.1 2.2-1.1 1.55 0 2.8 1.25 2.8 2.8V17z"/></svg></a>
          <a href="#" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
          <a href="#" aria-label="YouTube"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22 8s-.2-1.4-.8-2c-.8-.8-1.7-.8-2.1-.9C16.1 5 12 5 12 5s-4.1 0-7.1.2c-.4 0-1.3 0-2.1.9C2.2 6.6 2 8 2 8s-.2 1.6-.2 3.3v1.4C1.8 14.4 2 16 2 16s.2 1.4.8 2c.8.8 1.9.8 2.4.9 1.7.2 7 .2 7 .2s4.1 0 7.1-.2c.4 0 1.3-.1 2.1-.9.6-.6.8-2 .8-2s.2-1.6.2-3.3v-1.4C22.2 9.6 22 8 22 8zM10 15V9l5 3-5 3z"/></svg></a>
        </div>
      </div>
      <div>
        <h5>Ürünler</h5>
        <ul>
          <li><a href="urunler.php">Silikon &amp; Mastikler</a></li>
          <li><a href="urunler.php">Yapıştırıcılar</a></li>
          <li><a href="urunler.php">Köpükler</a></li>
          <li><a href="urunler.php">Sprey Boyalar</a></li>
          <li><a href="urunler.php">Teknik Spreyler</a></li>
          <li><a href="urunler.php">Aksesuarlar</a></li>
          <li><a href="urunler.php">Endüstriyel Tedarik</a></li>
        </ul>
      </div>
      <div>
        <h5>Kurumsal</h5>
        <ul>
          <li><a href="hakkimizda.php">Hakkımızda</a></li>
          <li><a href="hakkimizda.php">Ar-Ge & Üretim</a></li>
          <li><a href="insan-kaynaklari.php">İnsan Kaynakları</a></li>
          <li><a href="politikalar.php">Politikalar & Sertifikalar</a></li>
          <li><a href="blog.php">Blog</a></li>
        </ul>
      </div>
      <div>
        <h5>Destek</h5>
        <ul>
          <li><a href="urunler.php">TDS & MSDS</a></li>
          <li><a href="urunler.php">Uygulama Kılavuzları</a></li>
          <li><a href="iletisim.php">Teknik Destek</a></li>
          <li><a href="iletisim.php">Bayi & Distribütör</a></li>
          <li><a href="iletisim.php">İhracat</a></li>
        </ul>
      </div>
      <div>
        <h5>İletişim</h5>
        <ul>
          <li>Tuzla OSB, 1. Cad. No:14<br>34956 İstanbul / TR</li>
          <li><a href="mailto:info@drfix.com">info@drfix.com</a></li>
          <li><a href="tel:+902160000000">+90 216 000 00 00</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div>© 2026 Dr.Fix Kimya San. Tic. A.Ş. Tüm hakları saklıdır.</div>
      <div class="legal">
        <a href="politikalar.php">KVKK Aydınlatma</a>
        <a href="politikalar.php">Çerez Politikası</a>
        <a href="politikalar.php">Kullanım Koşulları</a>
      </div>
    </div>
  </div>
</footer>

<style>
/* Zengin metin içerisindeki görsellerin responsive olması için ufak bir yama */
.content-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
}
.content-body p {
    margin-bottom: 20px;
    line-height: 1.8;
}
.content-body h2 {
    margin-top: 40px;
    margin-bottom: 20px;
}
.content-body ul {
    margin-bottom: 20px;
    padding-left: 20px;
}
.content-body li {
    margin-bottom: 10px;
}
</style>

</body>
</html>
