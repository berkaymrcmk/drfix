<?php
require_once 'config.php';

// Ayarları Çek
$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'about_%'")->fetchAll();
$s = [];
foreach ($settingsRaw as $row) {
    $s[$row['setting_key']] = $row['setting_value'];
}

$stats = json_decode($s['about_stats_json'] ?? '[]', true);
$values = json_decode($s['about_values_json'] ?? '[]', true);
$timeline = json_decode($s['about_timeline_json'] ?? '[]', true);
$team = json_decode($s['about_team_json'] ?? '[]', true);
$certs = json_decode($s['about_certs_json'] ?? '[]', true);

if (!is_array($stats)) $stats = [];
if (!is_array($values)) $values = [];
if (!is_array($timeline)) $timeline = [];
if (!is_array($team)) $team = [];
if (!is_array($certs)) $certs = [];
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hakkımızda — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="Hakkımızda">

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
      <a href="hakkimizda.php" class="active">Hakkımızda</a>
      <a href="blog.php">Blog</a>
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><span>Hakkımızda</span></div>
    <h1><?= $s['about_hero_title'] ?? '' ?></h1>
    <p class="lede"><?= htmlspecialchars($s['about_hero_desc'] ?? '') ?></p>
  </div>
</section>

<!-- INTRO + VISUAL -->
<section>
  <div class="wrap" style="display:grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center;">
    <div>
      <span class="eyebrow"><?= htmlspecialchars($s['about_intro_eyebrow'] ?? '') ?></span>
      <h2><?= $s['about_intro_title'] ?? '' ?></h2>
      <p style="font-size:17px"><?= htmlspecialchars($s['about_intro_desc1'] ?? '') ?></p>
      <p style="font-size:17px"><?= htmlspecialchars($s['about_intro_desc2'] ?? '') ?></p>
      <p style="font-size:17px"><?= htmlspecialchars($s['about_intro_desc3'] ?? '') ?></p>
    </div>
    <div style="aspect-ratio: 5/6; background: #000; position:relative; overflow:hidden;">
      <img src="<?= htmlspecialchars($s['about_intro_image'] ?? 'assets/photo-workshop.jpeg') ?>" alt="" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.95;">
      <div style="position:absolute; bottom:24px; left:24px; right:24px; background:#fff; padding:24px;">
        <div style="font-family:var(--mono); font-size:11px; color:var(--blue); letter-spacing:0.12em; margin-bottom:6px"><?= htmlspecialchars($s['about_intro_badge_tag'] ?? '') ?></div>
        <div style="font-family:var(--serif); font-size:22px; color:var(--blue-darker)"><?= $s['about_intro_badge_text'] ?? '' ?></div>
      </div>
    </div>
  </div>
</section>

<!-- STATS BAND -->
<?php if(!empty($stats)): ?>
<section style="background: var(--bg-tint); padding: 64px 0;">
  <div class="wrap" style="display:grid; grid-template-columns: repeat(4, 1fr); gap: 32px;">
    <?php foreach($stats as $st): ?>
    <div><div style="font-family:var(--serif); font-size:56px; color:var(--blue-darker); line-height:1"><?= htmlspecialchars($st['num']) ?><sub style="font-size:22px; color:var(--blue); vertical-align:super; margin-left:4px"><?= htmlspecialchars($st['unit']) ?></sub></div><div style="margin-top:8px; font-size:13px; text-transform:uppercase; letter-spacing:0.1em; color:var(--ink-muted)"><?= htmlspecialchars($st['label']) ?></div></div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- VALUES -->
<?php if(!empty($values)): ?>
<section>
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Değerlerimiz</span><h2>Her formülasyonun arkasındaki<br>temel ilkeler.</h2></div></div>
    <div class="values-grid">
      <?php foreach($values as $v): ?>
      <div class="value-card">
        <div class="n"><?= htmlspecialchars($v['num']) ?></div>
        <h3><?= htmlspecialchars($v['title']) ?></h3>
        <p><?= htmlspecialchars($v['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- TIMELINE -->
<?php if(!empty($timeline)): ?>
<section style="background: var(--bg-tint-soft)">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Yolculuğumuz</span><h2>Geçmişten Günümüze.</h2></div></div>
    <div>
      <?php foreach($timeline as $t): ?>
      <div class="timeline">
        <div class="year"><?= htmlspecialchars($t['year']) ?></div>
        <div>
          <h3><?= htmlspecialchars($t['title']) ?></h3>
          <p><?= htmlspecialchars($t['desc']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- LEADERSHIP -->
<?php if(!empty($team)): ?>
<section>
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Liderlik Ekibi</span><h2>Sahayı tanıyan,<br>kimyayı seven mühendisler.</h2></div></div>
    <div class="team-grid">
      <?php foreach($team as $tm): ?>
      <div class="team-card">
        <?php if (!empty($tm['image'])): ?>
            <div class="img" style="background-image: url('<?= htmlspecialchars($tm['image']) ?>'); background-size: cover; background-position: center; color:transparent; border:1px solid #eee;"></div>
        <?php else: ?>
            <div class="img"><?= htmlspecialchars($tm['initials']) ?></div>
        <?php endif; ?>
        <h4><?= htmlspecialchars($tm['name']) ?></h4>
        <div class="role"><?= htmlspecialchars($tm['role']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CERTIFICATES -->
<?php if(!empty($certs)): ?>
<section style="background: var(--bg-tint)">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Sertifikalar & Belgeler</span><h2>Standartlar konuşur.</h2></div></div>
    <div class="cert-grid">
      <?php foreach($certs as $c): ?>
      <div class="cert"><?= htmlspecialchars($c['title']) ?><br><?= htmlspecialchars($c['desc']) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta-band tight">
  <div class="wrap">
    <div><span class="eyebrow">Birlikte Çalışalım</span><h2>Distribütör ağımız 42 ülke.<br>Bir tane daha eklemek ister misiniz?</h2></div>
    <div class="actions"><a href="iletisim.php" class="btn btn-primary">İletişime Geç <span class="arrow">→</span></a><a href="urunler.php" class="btn btn-outline">Kataloğu Gör</a></div>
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
