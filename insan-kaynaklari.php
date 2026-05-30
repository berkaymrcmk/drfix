<?php
require_once 'config.php';

$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

// JSON Parse
$jobs = json_decode($settingsRaw['hr_jobs_json'] ?? '[]', true) ?: [];
$perks = json_decode($settingsRaw['hr_perks_json'] ?? '[]', true) ?: [];
$process = json_decode($settingsRaw['hr_process_json'] ?? '[]', true) ?: [];

// Fetch Categories from jobs
$categories = [];
foreach ($jobs as $j) {
    if (!empty($j['category']) && !in_array($j['category'], $categories)) {
        $categories[] = $j['category'];
    }
}
sort($categories);
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>İnsan Kaynakları — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="İnsan Kaynakları">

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
      <a href="blog.php">Blog</a>
      <a href="insan-kaynaklari.php" class="active">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><span>İnsan Kaynakları</span></div>
    <h1>Kimyayı seven, sahayı tanıyan<br>insanlarla büyüyoruz.</h1>
    <p class="lede">Dr.Fix'te her formülasyonun arkasında bir mühendis, her ihracat sevkiyatının arkasında bir lojistik uzmanı, her saha ziyaretinin arkasında bir teknik servis vardır. Aramıza katılmak ister misiniz?</p>
  </div>
</section>

<!-- WHY US -->
<section>
  <div class="wrap hr-hero">
    <div>
      <span class="eyebrow">Neden Dr.Fix?</span>
      <h2><?= $settingsRaw['hr_hero_title'] ?? '' ?></h2>
      <p style="font-size:17px"><?= nl2br(htmlspecialchars($settingsRaw['hr_hero_desc1'] ?? '')) ?></p>
      <p style="font-size:17px"><?= nl2br(htmlspecialchars($settingsRaw['hr_hero_desc2'] ?? '')) ?></p>
    </div>
    <div style="aspect-ratio: 1; background: #000; position:relative; overflow:hidden;">
      <img src="<?= htmlspecialchars($settingsRaw['hr_hero_image'] ?? 'assets/photo-pu-mastik.jpeg') ?>" alt="" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.95;">
      <div style="position:absolute; bottom:20px; left:20px; background:rgba(10,42,82,0.85); color:#fff; padding:16px 20px; max-width:240px">
        <div style="font-family:var(--mono); font-size:10px; letter-spacing:0.15em; color:var(--blue-light); margin-bottom:6px"><?= htmlspecialchars($settingsRaw['hr_hero_box_label'] ?? '') ?></div>
        <div style="font-family:var(--serif); font-size:18px"><?= $settingsRaw['hr_hero_box_text'] ?? '' ?></div>
      </div>
    </div>
  </div>
</section>

<!-- PERKS -->
<section style="background: var(--bg-tint-soft)">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Yan Haklar & Gelişim</span><h2>Çalışmanın ötesinde,<br>bir kariyer.</h2></div></div>
    <div class="hr-perks">
      <?php foreach($perks as $p): ?>
      <div class="hr-perk">
        <div class="ico"><?= $p['icon'] ?></div>
        <h4><?= htmlspecialchars($p['title']) ?></h4>
        <p><?= htmlspecialchars($p['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CULTURE QUOTE -->
<section style="padding: 56px 0; background: var(--blue-darker); color:#fff;">
  <div class="wrap" style="max-width: 880px; text-align: center;">
    <div style="font-family:var(--serif); font-size:32px; line-height:1.4; color:#fff; font-style:italic">
      <?= nl2br(htmlspecialchars($settingsRaw['hr_quote_text'] ?? '')) ?>
    </div>
    <div style="margin-top:32px; font-family:var(--sans); font-size:14px; color:var(--blue-light); letter-spacing:0.12em; text-transform:uppercase;">
      <?= htmlspecialchars($settingsRaw['hr_quote_author'] ?? '') ?>
    </div>
  </div>
</section>

<!-- OPEN POSITIONS -->
<section id="openings">
  <div class="wrap">
    <div class="section-head">
      <div><span class="eyebrow">Açık Pozisyonlar</span><h2>Şu anda <?= count($jobs) ?> farklı rol için<br>aktif arayış.</h2></div>
      <div class="right">
        <p class="lede">Aradığın pozisyonu bulamadıysan da olur — <a href="iletisim.php" style="color:var(--blue); font-weight:600">genel başvuru</a> yapabilirsin.</p>
      </div>
    </div>

    <!-- FILTER BUTTONS -->
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid var(--line)">
      <button class="btn btn-primary filter-btn" data-cat="all" style="padding:8px 14px; font-size:12px">Tümü <span style="opacity:.7">·<?= count($jobs) ?></span></button>
      <?php foreach($categories as $cat): ?>
          <button class="btn btn-outline filter-btn" data-cat="<?= htmlspecialchars($cat) ?>" style="padding:8px 14px; font-size:12px"><?= htmlspecialchars($cat) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="openings">
      <?php foreach($jobs as $j): ?>
      <div class="opening job-item" data-cat="<?= htmlspecialchars($j['category'] ?? '') ?>">
          <div><h4><?= htmlspecialchars($j['title']) ?></h4></div>
          <div class="dept"><span class="label">Departman</span><span class="val"><?= htmlspecialchars($j['dept']) ?></span></div>
          <div class="loc"><span class="label">Lokasyon</span><span class="val"><?= htmlspecialchars($j['loc']) ?></span></div>
          <a href="<?= htmlspecialchars($j['link'] ?: 'iletisim.php') ?>" class="btn btn-primary">Başvur <span class="arrow">→</span></a>
      </div>
      <?php endforeach; ?>
      <?php if(empty($jobs)): ?>
          <p style="padding:40px; text-align:center; color:var(--text-muted); background:var(--bg-tint-soft); border-radius:8px;">Şu anda açık pozisyon bulunmamaktadır.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- HIRING PROCESS -->
<section style="background: var(--bg-tint)">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Süreç</span><h2>Aramıza katılma yolun.</h2></div></div>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 32px;">
      <?php foreach($process as $pr): ?>
      <div>
        <div style="font-family:var(--mono); font-size:13px; color:var(--blue); margin-bottom:14px; letter-spacing:0.1em"><?= htmlspecialchars($pr['step']) ?></div>
        <h3 style="font-family:var(--serif); font-size:20px; color:var(--blue-darker); margin-bottom:10px"><?= htmlspecialchars($pr['title']) ?></h3>
        <p style="font-size:14px"><?= nl2br(htmlspecialchars($pr['desc'])) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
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

<script>
// Basit JS Filtreleme
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Buton stillerini güncelle
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline');
        });
        this.classList.remove('btn-outline');
        this.classList.add('btn-primary');
        
        // Elemanları filtrele
        const cat = this.getAttribute('data-cat');
        document.querySelectorAll('.job-item').forEach(item => {
            if (cat === 'all' || item.getAttribute('data-cat') === cat) {
                item.style.display = 'grid';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>

</body>
</html>
