<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Ürün bulunamadı.");
}

$details = json_decode($product['details_json'], true);
if (!is_array($details)) {
    $details = []; // Fallback
}

$catLabel = ucfirst($product['category']);
if ($product['category'] == 'kopuk') $catLabel = 'Köpük';
if ($product['category'] == 'yapistirici') $catLabel = 'Yapıştırıcı';
if ($product['category'] == 'sprey') $catLabel = 'Sprey Boya';
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($product['code'] . ' ' . $product['title']) ?> — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="Ürün Detay">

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
      <a href="urunler.php" class="active">Ürünler</a>
      <a href="hakkimizda.php">Hakkımızda</a>
      <a href="blog.php">Blog</a>
      <a href="insan-kaynaklari.php">İnsan Kaynakları</a>
      <a href="iletisim.php">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head" style="padding-bottom:24px">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><a href="urunler.php">Ürünler</a><span class="sep">/</span><a href="urunler.php?cat=<?= htmlspecialchars($product['category']) ?>"><?= htmlspecialchars($catLabel) ?></a><span class="sep">/</span><span><?= htmlspecialchars($product['code']) ?></span></div>
  </div>
</section>

<section style="padding-top:48px">
  <div class="wrap">
    <div class="pd-grid">
      <div class="pd-gallery">
        <div class="main"><img id="mainGalleryImage" src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>" style="width:100%; object-fit:cover; aspect-ratio:1;"></div>
        <?php 
        $allImages = [$product['image']];
        if(!empty($details['gallery'])) {
            $allImages = array_merge($allImages, $details['gallery']);
        }
        if(count($allImages) > 1): 
        ?>
        <div class="thumbnails" style="display:grid; grid-template-columns: repeat(4, 1fr); gap:10px; margin-top:10px;">
            <?php foreach($allImages as $idx => $img): ?>
            <div class="thumb" onclick="document.getElementById('mainGalleryImage').src='<?= htmlspecialchars($img) ?>'; document.querySelectorAll('.pd-gallery .thumb').forEach(el=>el.style.borderColor='var(--line)'); this.style.borderColor='var(--accent)';" style="cursor:pointer; border:2px solid <?= $idx === 0 ? 'var(--accent)' : 'var(--line)' ?>; border-radius:4px; overflow:hidden; aspect-ratio:1;">
                <img src="<?= htmlspecialchars($img) ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="pd-info">
        <div class="code"><?= htmlspecialchars($product['code']) ?> — <?= htmlspecialchars($catLabel) ?></div>
        <h1><?= htmlspecialchars($product['title']) ?><br><em style="font-style:italic; color:var(--blue); font-weight:400"><?= htmlspecialchars($product['subtitle']) ?></em></h1>
        <p class="lede"><?= htmlspecialchars($product['description']) ?></p>

        <div class="pd-attrs">
            <?php if(!empty($details['attributes'])): foreach($details['attributes'] as $k => $v): if(trim($v)): ?>
                <div class="pd-attr"><span class="k"><?= htmlspecialchars($k) ?></span><span class="v"><?= htmlspecialchars($v) ?></span></div>
            <?php endif; endforeach; endif; ?>
        </div>

        <div class="pd-actions">
          <a href="iletisim.php" class="btn btn-primary">Teklif İste <span class="arrow">→</span></a>
          <?php if(!empty($details['docs']['tds'])): ?>
            <a href="<?= htmlspecialchars($details['docs']['tds']) ?>" target="_blank" class="btn btn-outline">TDS İndir (PDF)</a>
          <?php endif; ?>
          <?php if(!empty($details['docs']['msds'])): ?>
            <a href="<?= htmlspecialchars($details['docs']['msds']) ?>" target="_blank" class="btn btn-outline">MSDS İndir</a>
          <?php endif; ?>
        </div>

        <div class="pd-perks">
            <?php if(!empty($details['perks'])): foreach($details['perks'] as $perk): if(trim($perk['title']) || trim($perk['desc'])): ?>
            <div class="perk">
                <span class="ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
                <div><strong><?= htmlspecialchars($perk['title']) ?></strong> <?= htmlspecialchars($perk['desc']) ?></div>
            </div>
            <?php endif; endforeach; endif; ?>
        </div>
      </div>
    </div>

    <!-- TABS -->
    <div class="pd-tabs">
      <div class="tab-head">
        <div class="tab active" data-tab="desc">Açıklama</div>
        <div class="tab" data-tab="specs">Teknik Veriler</div>
        <div class="tab" data-tab="apply">Uygulama</div>
        <?php if(!empty($details['certs'])): ?>
        <div class="tab" data-tab="cert">Sertifikalar</div>
        <?php endif; ?>
        <div class="tab" data-tab="docs">Dökümanlar</div>
      </div>

      <div class="tab-panel active" id="tab-desc">
        <div style="display:grid; grid-template-columns: 1fr; gap: 64px;">
          <div>
             <!-- Quill'den gelen HTML içeriği olduğu için nl2br vb yapmıyoruz, direkt basıyoruz -->
             <?= $details['long_desc'] ?? '' ?>
          </div>
        </div>
      </div>

      <div class="tab-panel" id="tab-specs">
        <h3 style="font-family:var(--serif); font-size:22px; margin-bottom:24px; color:var(--blue-darker)">Teknik Veri Sayfası</h3>
        <div class="specs-grid">
            <?php if(!empty($details['specs'])): foreach($details['specs'] as $spec): ?>
                <div class="row"><span class="k"><?= htmlspecialchars($spec['k']) ?></span><span class="v"><?= htmlspecialchars($spec['v']) ?></span></div>
            <?php endforeach; endif; ?>
        </div>
      </div>

      <div class="tab-panel" id="tab-apply">
        <h3 style="font-family:var(--serif); font-size:22px; margin-bottom:24px; color:var(--blue-darker)">Uygulama Talimatları</h3>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 40px;">
            <?php if(!empty($details['apply_steps'])): foreach($details['apply_steps'] as $index => $step): ?>
            <div>
                <div style="font-family:var(--mono); font-size:11px; color:var(--blue); letter-spacing:0.12em; margin-bottom:10px"><?= sprintf('%02d', $index+1) ?> / Adım</div>
                <h4 style="font-family:var(--serif); font-size:17px; color:var(--blue-darker); margin-bottom:8px"><?= htmlspecialchars($step['title']) ?></h4>
                <p style="font-size:14px; margin:0"><?= htmlspecialchars($step['desc']) ?></p>
            </div>
            <?php endforeach; endif; ?>
        </div>
        
        <?php if(!empty($details['apply_conditions'])): ?>
        <div style="background:var(--bg-tint-soft); border:1px solid var(--line); padding:24px;">
          <strong style="font-family:var(--serif); color:var(--blue-darker); font-size:16px; display:block; margin-bottom:8px">Uygulama Koşulları</strong>
          <p style="font-size:14px; margin:0"><?= nl2br(htmlspecialchars($details['apply_conditions'])) ?></p>
        </div>
        <?php endif; ?>
      </div>

      <?php if(!empty($details['certs'])): ?>
      <div class="tab-panel" id="tab-cert">
        <h3 style="font-family:var(--serif); font-size:22px; margin-bottom:24px; color:var(--blue-darker)">Sertifika &amp; Uyumluluk</h3>
        <div class="cert-grid">
            <?php foreach($details['certs'] as $cert): ?>
            <div class="cert" style="font-weight:bold;"><?= htmlspecialchars($cert) ?></div>
            <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <div class="tab-panel" id="tab-docs">
        <h3 style="font-family:var(--serif); font-size:22px; margin-bottom:24px; color:var(--blue-darker)">İndirilebilir Dökümanlar</h3>
        <div style="display:flex; flex-direction:column; max-width: 720px;">
            
          <?php if(!empty($details['docs']['tds'])): ?>
          <a href="<?= htmlspecialchars($details['docs']['tds']) ?>" target="_blank" style="display:flex; justify-content:space-between; align-items:center; padding:20px 0; border-top:1px solid var(--line); color:var(--ink);">
            <div><strong style="font-family:var(--serif); font-size:17px; color:var(--blue-darker)">Teknik Veri Sayfası (TDS)</strong></div>
            <span style="font-size:12px; font-weight:600; color:var(--blue); text-transform:uppercase; letter-spacing:0.08em">İndir ↓</span>
          </a>
          <?php endif; ?>
          
          <?php if(!empty($details['docs']['msds'])): ?>
          <a href="<?= htmlspecialchars($details['docs']['msds']) ?>" target="_blank" style="display:flex; justify-content:space-between; align-items:center; padding:20px 0; border-top:1px solid var(--line); color:var(--ink);">
            <div><strong style="font-family:var(--serif); font-size:17px; color:var(--blue-darker)">Güvenlik Bilgi Formu (MSDS)</strong></div>
            <span style="font-size:12px; font-weight:600; color:var(--blue); text-transform:uppercase; letter-spacing:0.08em">İndir ↓</span>
          </a>
          <?php endif; ?>
          
          <?php if(!empty($details['docs']['dop'])): ?>
          <a href="<?= htmlspecialchars($details['docs']['dop']) ?>" target="_blank" style="display:flex; justify-content:space-between; align-items:center; padding:20px 0; border-top:1px solid var(--line); color:var(--ink);">
            <div><strong style="font-family:var(--serif); font-size:17px; color:var(--blue-darker)">Performans Beyanı (DoP)</strong></div>
            <span style="font-size:12px; font-weight:600; color:var(--blue); text-transform:uppercase; letter-spacing:0.08em">İndir ↓</span>
          </a>
          <?php endif; ?>
          
          <?php if(!empty($details['docs']['guide'])): ?>
          <a href="<?= htmlspecialchars($details['docs']['guide']) ?>" target="_blank" style="display:flex; justify-content:space-between; align-items:center; padding:20px 0; border-top:1px solid var(--line); color:var(--ink);">
            <div><strong style="font-family:var(--serif); font-size:17px; color:var(--blue-darker)">Uygulama Kılavuzu</strong></div>
            <span style="font-size:12px; font-weight:600; color:var(--blue); text-transform:uppercase; letter-spacing:0.08em">İndir ↓</span>
          </a>
          <?php endif; ?>
          
        </div>
      </div>
    </div>
  </div>
</section>

<section style="background-color: #f8f9fa; padding: 80px 0; border-top: 1px solid var(--line);">
  <div class="wrap">
    <!-- RELATED -->
    <div style="text-align: center; margin-bottom: 48px;">
        <span style="font-size: 12px; font-weight: 600; color: var(--accent); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; display: block;">Benzer Ürünler</span>
        <h3 style="font-family:var(--serif); font-size:32px; color:var(--blue-darker); margin:0;">Aynı Kategorideki Diğer Ürünler</h3>
    </div>
    
    <div class="prod-grid">
      <?php
      $related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? ORDER BY id DESC LIMIT 4");
      $related->execute([$product['category'], $id]);
      foreach($related as $r):
      ?>
      <a href="urun-detay.php?id=<?= $r['id'] ?>" class="prod-card" style="background:white;">
          <div class="prod-thumb"><img src="<?= htmlspecialchars($r['image']) ?>" alt=""><span class="cat-tag"><?= htmlspecialchars($catLabel) ?></span></div>
          <div class="prod-body">
              <span class="code"><?= htmlspecialchars($r['code']) ?></span>
              <h4><?= htmlspecialchars($r['title']) ?></h4>
              <p class="desc"><?= htmlspecialchars($r['description']) ?></p>
              <div class="foot"><span class="more">Detay →</span><span class="tds">TDS · MSDS</span></div>
          </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-band tight">
  <div class="wrap">
    <div><span class="eyebrow"><?= htmlspecialchars($product['code']) ?> İçin</span><h2>Numune veya saha demosu<br>talep edebilirsiniz.</h2></div>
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

<script>
  (function() {
    const tabs = document.querySelectorAll('.pd-tabs .tab');
    const panels = document.querySelectorAll('.pd-tabs .tab-panel');
    tabs.forEach(t => t.addEventListener('click', () => {
      const key = t.dataset.tab;
      tabs.forEach(x => x.classList.toggle('active', x === t));
      panels.forEach(p => p.classList.toggle('active', p.id === 'tab-' + key));
      // smooth scroll-to-tabs if scrolled
      const tabsTop = document.querySelector('.pd-tabs').getBoundingClientRect().top;
      if (tabsTop < 0 || tabsTop > 200) {
        window.scrollTo({ top: window.scrollY + tabsTop - 100, behavior: 'smooth' });
      }
    }));
  })();
</script>

</body>
</html>
