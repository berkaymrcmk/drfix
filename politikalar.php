<?php
require_once 'config.php';

// Fetch Policies
$policies = $pdo->query("SELECT * FROM policies ORDER BY order_num ASC")->fetchAll();

// Fetch Certs & Settings
$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('certifications_json', 'policy_pdf_link')")->fetchAll(PDO::FETCH_KEY_PAIR);
$certs = json_decode($settingsRaw['certifications_json'] ?? '[]', true) ?: [];
$pdf_link = $settingsRaw['policy_pdf_link'] ?? '#';

// Handle active policy (e.g., from query string)
$active_id = $_GET['id'] ?? ($policies[0]['id'] ?? null);
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Politikalar & Sertifikalar — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="mobile-nav.js" defer></script>
<style>
    /* Smooth scroll margin for anchors */
    html { scroll-behavior: smooth; }
    .policy-section { scroll-margin-top: 100px; }
</style>
</head>
<body data-screen-label="Politikalar">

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
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><span>Politikalar</span></div>
    <h1>Kurumsal Politikalar<br>& Sertifikalar.</h1>
    <p class="lede">Üretimden ihracata, çalışan haklarından kişisel veri korumasına kadar her süreçte tanımlı politikalarımız var. Tümü düzenli olarak gözden geçirilir ve dış denetimlerle doğrulanır.</p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="policy-layout">
      <!-- POLICY NAV -->
      <aside class="policy-nav" style="position: sticky; top: 100px; max-height: calc(100vh - 120px); overflow-y: auto;">
        <h5>Politikalar</h5>
        <ul>
          <?php foreach($policies as $p): ?>
            <li><a href="#policy-<?= $p['id'] ?>" style="color:inherit; text-decoration:none;"><?= htmlspecialchars($p['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>

        <h5 style="margin-top:32px">Sertifikalar</h5>
        <ul>
          <li>ISO Belgeleri (9001/14001/45001)</li>
          <li>EN & CE Standartları</li>
          <li>REACH & EAC Beyanları</li>
        </ul>
      </aside>

      <!-- POLICY BODY -->
      <div class="policy-body">
        
        <?php foreach($policies as $index => $p): ?>
        <div id="policy-<?= $p['id'] ?>" class="policy-section">
            <span class="eyebrow"><?= sprintf("%02d", $index + 1) ?> / <?= htmlspecialchars(explode(' ', $p['title'])[0]) ?></span>
            <h2 style="margin-top:8px"><?= htmlspecialchars($p['title']) ?></h2>
            <div class="ql-editor" style="padding: 0; overflow: visible; font-family: inherit; font-size: inherit; color: inherit;">
                <?= $p['content'] ?>
            </div>
        </div>
        <hr style="border:none; border-top:1px solid var(--line); margin:40px 0;">
        <?php endforeach; ?>

        <h2 id="sertifikalar">Sertifikalar & Belgeler</h2>
        <div class="cert-grid">
          <?php foreach($certs as $c): ?>
            <div class="cert"><?= $c ?></div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:48px; padding:32px; background:var(--bg-tint-soft); border:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:24px; flex-wrap:wrap">
          <div>
            <h3 style="margin:0 0 6px">Politika dokümanlarını indir</h3>
            <p style="margin:0; font-size:14px">Tüm sertifika ve politika belgelerini PDF olarak indirebilirsiniz.</p>
          </div>
          <div style="display:flex; gap:10px">
            <a href="<?= htmlspecialchars($pdf_link) ?>" class="btn btn-primary" <?= $pdf_link !== '#' ? 'target="_blank"' : '' ?>>PDF İndir <span class="arrow">→</span></a>
            <a href="iletisim.php" class="btn btn-outline">İletişim</a>
          </div>
        </div>

        <p style="font-size:12px; color:var(--ink-muted); margin-top:48px; padding-top:16px; border-top:1px solid var(--line)">Son güncelleme: <?= date('d F Y') ?> · Doküman Sürümü: Dinamik · Sahibi: Kurumsal Kalite Müdürlüğü</p>
      </div>
    </div>
  </div>
</section>

<?php 
// Instead of writing the full footer, let's include it from index.php or we can just use the output of the fix_footers equivalent.
// Since all PHP files have the footer inline, I will use the actual footer content.
// Better: I'll read the footer from an existing file later, or I'll just put the standard footer here.
?>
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
    // Intersection Observer to highlight active policy in sidebar
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.id;
                document.querySelectorAll('.policy-nav a').forEach(a => {
                    if(a.getAttribute('href') === '#' + id) {
                        a.parentElement.classList.add('active');
                    } else {
                        a.parentElement.classList.remove('active');
                    }
                });
            }
        });
    }, { rootMargin: '-20% 0px -80% 0px' });

    document.querySelectorAll('.policy-section').forEach(section => {
        observer.observe(section);
    });
</script>

</body>
</html>
