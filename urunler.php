<?php
require_once 'config.php';

$catFilter = isset($_GET['cat']) ? $_GET['cat'] : 'all';

if ($catFilter !== 'all') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
    $stmt->execute([$catFilter]);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
}

// Kategorilere göre sayıları hesapla
$counts = $pdo->query("SELECT category, COUNT(*) as c FROM products GROUP BY category")->fetchAll(PDO::FETCH_KEY_PAIR);
$total = array_sum($counts);
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ürünler — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="Ürünler">

<div class="topbar">
  <div class="wrap">
    <div class="links">
      <a href="hakkimizda.php">Hakkımızda</a>
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="politikalar.php">Politikalar</a>
      <a href="blog.php">Blog</a>
    </div>
    <div class="meta">
      <div class="lang">
        <a href="#" class="active"><span class="flag flag-tr"></span>TR</a>
      </div>
      <span>✉ info@drfix.com</span>
      <span>☎ +90 216 000 00 00</span>
    </div>
  </div>
</div>

<header class="header">
  <div class="wrap">
    <a href="index.php" class="brand"><img src="assets/logo.png" alt="dr.fix" class="brand-logo"></a>
    <nav class="nav">
      <a href="index.php">Anasayfa</a>
      <a href="urunler.php" class="active">Ürünler</a>
      <a href="hakkimizda.php">Hakkımızda</a>
      <a href="blog.php">Blog</a>
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><span>Ürünler</span></div>
    <h1>Ürün Kataloğu</h1>
    <p class="lede">Geniş ürün yelpazemiz — ana kategorilerde listelenmiştir. Her ürün için teknik döküman (TDS) ve güvenlik bilgi formu (MSDS) indirebilirsiniz.</p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="cat-layout">
      <aside class="filter">
        <input type="text" class="search-input" placeholder="Ürün, kod veya kategori ara…">

        <h5>Kategori</h5>
        <ul>
          <li class="<?= $catFilter === 'all' ? 'active' : '' ?>"><a href="urunler.php" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Tümü</span><span class="c"><?= $total ?></span></a></li>
          <li class="<?= $catFilter === 'silikon' ? 'active' : '' ?>"><a href="urunler.php?cat=silikon" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Silikon</span><span class="c"><?= $counts['silikon'] ?? 0 ?></span></a></li>
          <li class="<?= $catFilter === 'mastik' ? 'active' : '' ?>"><a href="urunler.php?cat=mastik" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Mastik</span><span class="c"><?= $counts['mastik'] ?? 0 ?></span></a></li>
          <li class="<?= $catFilter === 'yapistirici' ? 'active' : '' ?>"><a href="urunler.php?cat=yapistirici" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Yapıştırıcılar</span><span class="c"><?= $counts['yapistirici'] ?? 0 ?></span></a></li>
          <li class="<?= $catFilter === 'kopuk' ? 'active' : '' ?>"><a href="urunler.php?cat=kopuk" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Köpükler</span><span class="c"><?= $counts['kopuk'] ?? 0 ?></span></a></li>
          <li class="<?= $catFilter === 'sprey' ? 'active' : '' ?>"><a href="urunler.php?cat=sprey" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Sprey Boyalar</span><span class="c"><?= $counts['sprey'] ?? 0 ?></span></a></li>
          <li class="<?= $catFilter === 'aksesuar' ? 'active' : '' ?>"><a href="urunler.php?cat=aksesuar" style="color:inherit; text-decoration:none; display:flex; justify-content:space-between; width:100%;"><span>Aksesuarlar</span><span class="c"><?= $counts['aksesuar'] ?? 0 ?></span></a></li>
        </ul>
      </aside>

      <div>
        <div class="cat-toolbar">
          <div class="count"><strong><?= count($products) ?></strong> ürün bulundu</div>
        </div>

        <div class="prod-grid">
          <?php foreach($products as $p): 
            $catLabel = ucfirst($p['category']);
            if ($p['category'] == 'kopuk') $catLabel = 'Köpük';
            if ($p['category'] == 'yapistirici') $catLabel = 'Yapıştırıcı';
            if ($p['category'] == 'sprey') $catLabel = 'Sprey Boya';
          ?>
          <a href="urun-detay.php?id=<?= $p['id'] ?>" class="prod-card">
              <div class="prod-thumb">
                  <img src="<?= htmlspecialchars($p['image']) ?>" alt="">
                  <span class="cat-tag"><?= htmlspecialchars($catLabel) ?></span>
              </div>
              <div class="prod-body">
                  <span class="code"><?= htmlspecialchars($p['code']) ?></span>
                  <h4><?= htmlspecialchars($p['title']) ?></h4>
                  <p class="desc"><?= htmlspecialchars($p['description']) ?></p>
                  <div class="foot"><span class="more">Detay →</span><span class="tds">TDS · MSDS</span></div>
              </div>
          </a>
          <?php endforeach; ?>
          
          <?php if(empty($products)): ?>
          <div style="grid-column: 1 / -1; padding: 40px; text-align: center; background: #f9f9f9; border-radius: 8px;">
              Bu kategoride henüz ürün bulunmuyor.
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-band tight">
  <div class="wrap">
    <div><span class="eyebrow">Projeniz İçin</span><h2>Aradığınız ürün listede yok mu?<br>Özel formülasyon talep edin.</h2></div>
    <div class="actions"><a href="iletisim.php" class="btn btn-primary">Teklif İste <span class="arrow">→</span></a><a href="iletisim.php" class="btn btn-outline">Numune Talebi</a></div>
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
