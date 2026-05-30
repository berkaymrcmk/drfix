<?php
require_once 'config.php';

// Fetch SEO and Settings for Anasayfa
$page = $pdo->query("SELECT * FROM pages WHERE slug = 'anasayfa'")->fetch();

$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'home_%'")->fetchAll();
$settings = [];
foreach ($settingsRaw as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page['seo_title'] ?? 'Dr.Fix') ?></title>
<meta name="description" content="<?= htmlspecialchars($page['seo_description'] ?? '') ?>">
<meta name="keywords" content="<?= htmlspecialchars($page['seo_keywords'] ?? '') ?>">
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="Anasayfa">

<!-- ========== TOPBAR ========== -->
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
        <a href="#"><span class="flag flag-en"></span>EN</a>
        <a href="#"><span class="flag flag-de"></span>DE</a>
        <a href="#"><span class="flag flag-fr"></span>FR</a>
        <a href="#"><span class="flag flag-ru"></span>RU</a>
        <a href="#"><span class="flag flag-ar"></span>AR</a>
      </div>
      <span>✉ info@drfix.com</span>
      <span>☎ +90 216 000 00 00</span>
    </div>
  </div>
</div>

<!-- ========== HEADER ========== -->
<header class="header">
  <div class="wrap">
    <a href="index.php" class="brand"><img src="assets/logo.png" alt="dr.fix" class="brand-logo"></a>
    <nav class="nav">
      <a href="index.php" class="active">Anasayfa</a>
      <a href="urunler.php">Ürünler</a>
      <a href="hakkimizda.php">Hakkımızda</a>
      <a href="blog.php">Blog</a>
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<!-- ========== HERO (compact, product-led) ========== -->
<section class="hero hero-compact">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow"><?= htmlspecialchars($settings['home_hero_eyebrow'] ?? '') ?></span>
      <h1><?= $settings['home_hero_title'] ?? '' ?></h1>
      <p class="lede"><?= nl2br(htmlspecialchars($settings['home_hero_desc'] ?? '')) ?></p>
      <div class="hero-cta">
        <a href="<?= htmlspecialchars($settings['home_hero_btn1_link'] ?? 'urunler.php') ?>" class="btn btn-primary"><?= htmlspecialchars($settings['home_hero_btn1_text'] ?? 'Ürün Kataloğu') ?> <span class="arrow">→</span></a>
        <a href="<?= htmlspecialchars($settings['home_hero_btn2_link'] ?? 'iletisim.php') ?>" class="btn btn-outline"><?= htmlspecialchars($settings['home_hero_btn2_text'] ?? 'Teklif Al') ?></a>
      </div>
    </div>
    <div class="hero-visual">
      <img src="<?= htmlspecialchars($settings['home_hero_image'] ?? 'assets/photo-silikon-metal.jpeg') ?>" alt="Dr.Fix silikon uygulaması">
      <div class="frame-tag">DF · 0021 / TDS</div>
      <div class="badge">
        <div class="label"><?= htmlspecialchars($settings['home_hero_badge_label'] ?? '') ?></div>
        <div class="title"><?= $settings['home_hero_badge_title'] ?? '' ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ========== CATEGORY STRIP (compact chips) ========== -->
<section class="cat-strip">
  <div class="wrap">
    <div class="cat-chips">
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 3h12l-2 7H8z"/><path d="M9 10v11M15 10v11"/><circle cx="12" cy="14" r="1.5" fill="currentColor"/></svg></span>
        <span class="lbl">Silikon &amp; Mastikler</span>
        <span class="ct">42</span>
      </a>
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 8h16v12H4z"/><path d="M4 8l4-4h8l4 4"/><path d="M10 14h4"/></svg></span>
        <span class="lbl">Yapıştırıcılar</span>
        <span class="ct">38</span>
      </a>
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 2h6v4l3 3v13H6V9l3-3z"/><circle cx="12" cy="14" r="1.5"/></svg></span>
        <span class="lbl">Köpükler</span>
        <span class="ct">14</span>
      </a>
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2h8v6l2 2v12H6V10l2-2z"/><path d="M11 14h2"/><circle cx="12" cy="6" r="0.5" fill="currentColor"/></svg></span>
        <span class="lbl">Sprey Boyalar</span>
        <span class="ct">68</span>
      </a>
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2h8v5l2 2v13H6V9l2-2z"/><path d="M14 11l2 2-2 2"/><path d="M10 13h6"/></svg></span>
        <span class="lbl">Teknik Spreyler</span>
        <span class="ct">22</span>
      </a>
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19l8-15 8 15z"/><circle cx="12" cy="15" r="1.5" fill="currentColor"/></svg></span>
        <span class="lbl">Aksesuarlar</span>
        <span class="ct">12</span>
      </a>
      <a href="urunler.php" class="cat-chip">
        <span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="6" width="18" height="14"/><path d="M3 6l3-3h12l3 3M8 13h8"/></svg></span>
        <span class="lbl">Endüstriyel Tedarik</span>
        <span class="ct">9</span>
      </a>
    </div>
  </div>
</section>

<!-- ========== FEATURED PRODUCTS (top of page) ========== -->
<section class="tight" style="padding-top:56px">
  <div class="wrap">
    <div class="section-head">
      <div>
        <span class="eyebrow">Öne Çıkan Ürünler</span>
        <h2>Sahada en çok tercih edilenler.</h2>
      </div>
      <div class="right">
        <div class="prod-filter" id="prod-filter">
          <a href="#" class="active" data-filter="all">Tümü</a>
          <a href="#" data-filter="silikon">Silikon</a>
          <a href="#" data-filter="mastik">Mastik</a>
          <a href="#" data-filter="yapistirici">Yapıştırıcı</a>
          <a href="#" data-filter="kopuk">Köpük</a>
          <a href="#" data-filter="sprey">Sprey</a>
        </div>
        <a href="urunler.php" class="btn btn-outline" style="margin-left:12px">Tüm Ürünler <span class="arrow">→</span></a>
      </div>
    </div>
    <div class="prod-grid" id="featured-grid">
      <?php
      $featuredProducts = $pdo->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY id ASC LIMIT 8")->fetchAll();
      foreach ($featuredProducts as $fp):
          // Kategori isimlerini düzeltme
          $catLabel = ucfirst($fp['category']);
          if ($fp['category'] == 'kopuk') $catLabel = 'Köpük';
          if ($fp['category'] == 'yapistirici') $catLabel = 'Yapıştırıcı';
          if ($fp['category'] == 'sprey') $catLabel = 'Sprey Boya';
      ?>
      <a href="urun-detay.php?id=<?= $fp['id'] ?>" class="prod-card" data-cat="<?= htmlspecialchars($fp['category']) ?>">
        <div class="prod-thumb">
          <img src="<?= htmlspecialchars($fp['image']) ?>" alt="<?= htmlspecialchars($fp['title']) ?>">
          <span class="cat-tag"><?= htmlspecialchars($catLabel) ?></span>
        </div>
        <div class="prod-body">
          <span class="code"><?= htmlspecialchars($fp['code']) ?></span>
          <h4><?= htmlspecialchars($fp['title']) ?></h4>
          <p class="desc"><?= htmlspecialchars($fp['description']) ?></p>
          <div class="foot"><span class="more">Detay →</span><span class="tds">TDS · MSDS</span></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ========== CATEGORY SPOTLIGHTS ========== -->
<section class="tight" style="background: var(--bg-tint-soft)">
  <div class="wrap">
    <div class="section-head">
      <div>
        <span class="eyebrow">Kategori Vitrini</span>
        <h2>Her uygulamaya bir ürün ailesi.</h2>
      </div>
      <div class="right"><a href="urunler.php" class="btn btn-ghost">Tüm kataloğu görüntüle <span class="arrow">→</span></a></div>
    </div>
    <div class="spot-grid">
      <a href="urunler.php" class="spot-card spot-big">
        <img src="assets/photo-silikon-cam.jpeg" alt="">
        <div class="spot-body">
          <span class="spot-num">01 / Silikon &amp; Mastikler</span>
          <h3>Cephe, cam ve banyo için 42 silikon.</h3>
          <p>Nötr ve asetik silikondan PU mastiklere kadar her uygulama için sertifikalı çözüm.</p>
          <span class="spot-more">Kategoriye git →</span>
        </div>
      </a>
      <a href="urunler.php" class="spot-card">
        <img src="assets/photo-cephe.webp" alt="">
        <div class="spot-body">
          <span class="spot-num">03 / Köpükler</span>
          <h3>B1/B2 yangın sınıflı PU köpükler.</h3>
          <span class="spot-more">Detay →</span>
        </div>
      </a>
      <a href="urunler.php" class="spot-card">
        <img src="assets/photo-sprey.webp" alt="">
        <div class="spot-body">
          <span class="spot-num">04 / Sprey Boyalar</span>
          <h3>60+ RAL renk, hızlı kuruyan.</h3>
          <span class="spot-more">Detay →</span>
        </div>
      </a>
      <a href="urunler.php" class="spot-card">
        <img src="assets/photo-pu-mastik.jpeg" alt="">
        <div class="spot-body">
          <span class="spot-num">02 / Yapıştırıcılar</span>
          <h3>Hibrit polimer, PU, epoksi — 38 ürün.</h3>
          <span class="spot-more">Detay →</span>
        </div>
      </a>
      <a href="urunler.php" class="spot-card">
        <img src="assets/photo-workshop.jpeg" alt="">
        <div class="spot-body">
          <span class="spot-num">05 / Teknik Spreyler</span>
          <h3>Pas sökücü, çinko, yağlayıcı, primer.</h3>
          <span class="spot-more">Detay →</span>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- ========== ABOUT STRIP ========== -->
<section class="about-strip">
  <div class="wrap about-grid">
    <div>
      <span class="eyebrow"><?= htmlspecialchars($settings['home_about_eyebrow'] ?? '') ?></span>
      <h2><?= $settings['home_about_title'] ?? '' ?></h2>
      <div class="about-desc" style="font-size: 1.125rem; line-height: 1.7; margin-bottom: 2rem;">
        <?= $settings['home_about_desc'] ?? '' ?>
      </div>
      <div class="pillars">
        <div class="pillar"><h4><span class="n">01</span> Ar-Ge</h4><p>Kendi laboratuvarımızda yıllık 30+ formülasyon geliştirmesi.</p></div>
        <div class="pillar"><h4><span class="n">02</span> Kalite</h4><p>ISO 9001, ISO 14001, EN 15651 sertifikasyon kapsamında üretim.</p></div>
        <div class="pillar"><h4><span class="n">03</span> Sürdürülebilirlik</h4><p>Düşük VOC, izosiyanat içermeyen hibrit polimer çözümler.</p></div>
        <div class="pillar"><h4><span class="n">04</span> İhracat</h4><p>42 ülkeye düzenli sevkiyat, Avrupa CE & EAC uyumu.</p></div>
      </div>
      <div style="margin-top:36px">
        <a href="hakkimizda.php" class="btn btn-outline" style="border-color:rgba(255,255,255,0.25); color:#fff">Daha Fazla <span class="arrow">→</span></a>
      </div>
    </div>
    <div class="about-visual">
      <div class="inner"><img src="assets/photo-pu-tugla.jpg" alt="Dr.Fix uygulama"></div>
      <div class="ticks">
        <span class="tl">+ 41.0082° N</span>
        <span class="tr">28.9784° E +</span>
        <span class="bl">+ DRFIX/HQ</span>
        <span class="br">2008–2026 +</span>
      </div>
    </div>
  </div>
</section>

<!-- ========== BLOG TEASER ========== -->
<section>
  <div class="wrap">
    <div class="section-head">
      <div>
        <span class="eyebrow">Blog & Teknik Yazılar</span>
        <h2>Mastik ve yapıştırıcı dünyasından<br>uygulamalı bilgi.</h2>
      </div>
      <div class="right">
        <a href="blog.php" class="btn btn-ghost">Tüm yazılar <span class="arrow">→</span></a>
      </div>
    </div>
    <div class="blog-grid">
      <a href="blog-detay.php" class="blog-card featured">
        <div class="img"><img src="assets/photo-silikon-dark.jpeg" alt=""></div>
        <span class="tag">Teknik · Uygulama</span>
        <h4>Nötr mü, asetik mi? Doğru silikonu seçme kılavuzu</h4>
        <p>Cam, banyo, cephe ve metal yüzeylerde hangi silikonu kullanmalısınız? Performans, koku, kürlenme hızı ve yüzey uyumluluğuna göre kapsamlı bir karşılaştırma.</p>
        <div class="meta"><span>12 dk okuma</span><span>14 Mart 2026</span></div>
      </a>
      <a href="blog-detay.php" class="blog-card">
        <div class="img"><img src="assets/photo-cephe.webp" alt=""></div>
        <span class="tag">Saha Notu</span>
        <h4>PU köpük uygulamasında en sık yapılan 5 hata</h4>
        <div class="meta"><span>7 dk</span><span>02 Mart 2026</span></div>
      </a>
      <a href="blog-detay.php" class="blog-card">
        <div class="img"><img src="assets/photo-sprey.webp" alt=""></div>
        <span class="tag">Renk &amp; Yüzey</span>
        <h4>Sprey boyada yüzey hazırlığının sırrı</h4>
        <div class="meta"><span>5 dk</span><span>22 Şubat 2026</span></div>
      </a>
    </div>
  </div>
</section>

<!-- ========== CTA BAND ========== -->
<section class="cta-band tight">
  <div class="wrap">
    <div>
      <span class="eyebrow">Projeniz İçin</span>
      <h2>Özel formülasyon mu lazım?<br>Mühendisimiz arasın.</h2>
    </div>
    <div class="actions">
      <a href="iletisim.php" class="btn btn-primary">Teklif İste <span class="arrow">→</span></a>
      <a href="iletisim.php" class="btn btn-outline">Numune Talebi</a>
    </div>
  </div>
</section>

<!-- ========== FOOTER ========== -->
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

<script>
  (function() {
    const filter = document.getElementById('prod-filter');
    const grid = document.getElementById('featured-grid');
    if (!filter || !grid) return;
    const tabs = filter.querySelectorAll('a');
    const cards = grid.querySelectorAll('.prod-card');
    tabs.forEach(t => t.addEventListener('click', (e) => {
      e.preventDefault();
      const f = t.dataset.filter;
      tabs.forEach(x => x.classList.toggle('active', x === t));
      cards.forEach(c => {
        const match = (f === 'all') || (c.dataset.cat === f);
        c.style.display = match ? '' : 'none';
      });
    }));
  })();
</script>

</body>
</html>
