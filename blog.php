<?php
require_once 'config.php';

$catFilter = isset($_GET['cat']) ? $_GET['cat'] : 'all';

// Kategorileri Çek (Dinamik filtre butonları için)
$categories = $pdo->query("SELECT DISTINCT category FROM blogs WHERE category != '' ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

// Öne Çıkan Yazıyı Çek (Sadece Tümü seçiliyken veya ilk sayfadaysa gösterilebilir, ama biz genel yapalım)
$featuredStmt = $pdo->prepare("SELECT * FROM blogs WHERE is_featured = 1 ORDER BY id DESC LIMIT 1");
$featuredStmt->execute();
$featured = $featuredStmt->fetch();

// Tüm Yazıları Çek (Öne çıkanı listeden hariç tutalım, duplicate olmasın)
$featId = $featured ? $featured['id'] : 0;

$query = "SELECT * FROM blogs WHERE id != ?";
$params = [$featId];

if ($catFilter !== 'all') {
    $query .= " AND category = ?";
    $params[] = $catFilter;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$blogs = $stmt->fetchAll();

// Tüm yazılar sayısı
$totalCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Blog & Teknik Yazılar — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="Blog">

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

<section class="page-head">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><span>Blog</span></div>
    <h1>Blog & Teknik Yazılar</h1>
    <p class="lede">Sahadan deneyimler, ürün rehberleri, kimya mühendisliği notları ve sektör trendleri. Mastik ve yapıştırıcı dünyasında öğrenmeye devam edin.</p>
  </div>
</section>

<section style="padding-top:64px">
  <div class="wrap">
    <!-- KATEGORI CHIPS -->
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:48px; padding-bottom:24px; border-bottom:1px solid var(--line)">
      <a href="blog.php" class="btn <?= $catFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>" style="padding:8px 16px; font-size:12px">Tümü <span style="opacity:.7">·<?= $totalCount ?></span></a>
      <?php foreach($categories as $cat): ?>
          <a href="blog.php?cat=<?= urlencode($cat) ?>" class="btn <?= $catFilter === $cat ? 'btn-primary' : 'btn-outline' ?>" style="padding:8px 16px; font-size:12px"><?= htmlspecialchars($cat) ?></a>
      <?php endforeach; ?>
    </div>

    <!-- FEATURED (Sadece "Tümü" seçiliyken gösterelim, filtredeyken gizleyelim) -->
    <?php if ($featured && $catFilter === 'all'): ?>
    <div class="blog-featured">
      <a href="blog-detay.php?id=<?= $featured['id'] ?>" class="img">
          <?php if($featured['image']): ?>
              <img src="<?= htmlspecialchars($featured['image']) ?>" alt="">
          <?php else: ?>
              <div style="width:100%; height:100%; background:#eee;"></div>
          <?php endif; ?>
      </a>
      <div>
        <span class="tag"><?= htmlspecialchars($featured['category']) ?> · Öne Çıkan</span>
        <h2><?= htmlspecialchars($featured['title']) ?></h2>
        <p><?= htmlspecialchars($featured['summary']) ?></p>
        <div style="display:flex; gap:18px; font-size:13px; color:var(--ink-muted); margin-bottom:24px">
          <span><strong style="color:var(--ink)"><?= htmlspecialchars($featured['author_name']) ?></strong> · <?= htmlspecialchars($featured['author_role']) ?></span>
          <span><?= $featured['read_time'] ?> dk okuma</span>
          <span><?= date('d M Y', strtotime($featured['created_at'])) ?></span>
        </div>
        <a href="blog-detay.php?id=<?= $featured['id'] ?>" class="btn btn-primary">Yazıyı Oku <span class="arrow">→</span></a>
      </div>
    </div>
    <?php endif; ?>

    <!-- LIST -->
    <div class="blog-list">
      <?php foreach($blogs as $b): ?>
      <a href="blog-detay.php?id=<?= $b['id'] ?>" class="bl-card">
          <div class="img">
              <?php if($b['image']): ?>
                  <img src="<?= htmlspecialchars($b['image']) ?>" alt="">
              <?php else: ?>
                  <div style="width:100%; height:100%; background:#eee;"></div>
              <?php endif; ?>
          </div>
          <span class="tag"><?= htmlspecialchars($b['category']) ?></span>
          <h4><?= htmlspecialchars($b['title']) ?></h4>
          <p><?= htmlspecialchars($b['summary']) ?></p>
          <div class="meta">
              <span><?= $b['read_time'] ?> dk</span>
              <span><?= date('d M Y', strtotime($b['created_at'])) ?></span>
          </div>
      </a>
      <?php endforeach; ?>
      
      <?php if(empty($blogs) && (!$featured || $catFilter !== 'all')): ?>
        <p style="grid-column: 1 / -1; padding: 40px; text-align: center; color: var(--text-muted); background: var(--bg-tint-soft); border-radius: 8px;">Bu kategoride henüz yazı bulunmamaktadır.</p>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- NEWSLETTER -->
<section class="cta-band tight" style="margin-top:64px;">
  <div class="wrap">
    <div>
      <span class="eyebrow">Bülten</span>
      <h2>Ayda bir, yeni içerikler<br>e-posta kutunuza gelsin.</h2>
    </div>
    <form style="display:flex; gap:10px; align-items:stretch;" onsubmit="event.preventDefault()">
      <input type="email" placeholder="e-posta adresiniz" style="flex:1; padding:14px 16px; border:1px solid var(--line-strong); background:#fff; font-family:var(--sans); font-size:14px;">
      <button class="btn btn-primary" type="submit">Abone Ol <span class="arrow">→</span></button>
    </form>
  </div>
</section>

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

</body>
</html>
