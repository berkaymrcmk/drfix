<?php
require_once 'config.php';

$success = false;
$error = '';

$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

// İletişim Ayarları
$contact_hero_title = $settingsRaw['contact_hero_title'] ?? 'Bize Ulaşın';
$contact_hero_desc = $settingsRaw['contact_hero_desc'] ?? '';
$contact_address = $settingsRaw['contact_address'] ?? '';
$contact_phone = $settingsRaw['contact_phone'] ?? '';
$contact_hours = $settingsRaw['contact_hours'] ?? '';
$contact_map_text = $settingsRaw['contact_map_text'] ?? '';
$contact_emails = json_decode($settingsRaw['contact_emails_json'] ?? '[]', true) ?: [];
$contact_branches = json_decode($settingsRaw['contact_branches_json'] ?? '[]', true) ?: [];
$contact_subjects = json_decode($settingsRaw['contact_subjects_json'] ?? '[]', true) ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $company  = trim($_POST['company'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $subject  = trim($_POST['subject'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    if (empty($fullname) || empty($email) || empty($subject) || empty($message)) {
        $error = "Lütfen zorunlu alanları (*) doldurun.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Lütfen geçerli bir e-posta adresi girin.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (fullname, company, email, phone, subject, category, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$fullname, $company, $email, $phone, $subject, $category, $message])) {
            $success = true;
        } else {
            $error = "Mesajınız gönderilirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.";
        }
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>İletişim — Dr.Fix</title>
<link href="https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<script src="mobile-nav.js" defer></script>
</head>
<body data-screen-label="İletişim">

<div class="topbar">
  <div class="wrap">
    <div class="links"><a href="hakkimizda.php">Hakkımızda</a><a href="insan-kaynaklari.php">İnsan Kaynakları</a><a href="politikalar.php">Politikalar</a><a href="blog.php">Blog</a></div>
    <div class="meta"><div class="lang">
        <a href="#" class="active"><span class="flag flag-tr"></span>TR</a>
      </div><span>✉ info@drfix.com</span><span>☎ <?= htmlspecialchars(explode('<br>', $contact_phone)[0] ?? '') ?></span></div>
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
      <a href="iletisim.php" class="active">İletişim</a>
      <a href="iletisim.php" class="btn btn-primary cta">Teklif Al <span class="arrow">→</span></a>
    </nav>
  </div>
</header>

<section class="page-head">
  <div class="wrap">
    <div class="crumbs"><a href="index.php">Anasayfa</a><span class="sep">/</span><span>İletişim</span></div>
    <h1><?= $contact_hero_title ?></h1>
    <p class="lede"><?= htmlspecialchars($contact_hero_desc) ?></p>
  </div>
</section>

<section style="padding-top:64px">
  <div class="wrap contact-grid">
    <!-- LEFT: INFO -->
    <div class="contact-info">
      <div class="block">
        <div class="label">Merkez Ofis & Üretim</div>
        <div class="value"><?= $contact_address ?></div>
      </div>
      <div class="block">
        <div class="label">Telefon</div>
        <div class="value"><a href="tel:<?= htmlspecialchars(str_replace(' ', '', $contact_phone)) ?>"><?= htmlspecialchars($contact_phone) ?></a></div>
      </div>
      <div class="block">
        <div class="label">Bölüme göre e-posta</div>
        <div class="value" style="font-size:15px; line-height:1.9; font-family:var(--sans)">
          <?php foreach($contact_emails as $ce): ?>
          <strong style="color:var(--ink-muted); font-size:11px; text-transform:uppercase; letter-spacing:0.12em"><?= htmlspecialchars($ce['dept']) ?></strong><br>
          <a href="mailto:<?= htmlspecialchars($ce['email']) ?>"><?= htmlspecialchars($ce['email']) ?></a><br><br>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="block">
        <div class="label">Çalışma Saatleri</div>
        <div class="value" style="font-size:15px; font-family:var(--sans)"><?= $contact_hours ?></div>
      </div>
    </div>

    <!-- RIGHT: FORM -->
    <div>
        <?php if ($success): ?>
            <div style="background:#d4edda; color:#155724; padding:20px; border-radius:8px; border: 1px solid #c3e6cb; margin-bottom: 30px;">
                <h3 style="margin-top:0;">Mesajınız İletildi!</h3>
                <p style="margin-bottom:0;">En kısa sürede sizinle iletişime geçeceğiz. Teşekkür ederiz.</p>
            </div>
            <a href="iletisim.php" class="btn btn-primary">Yeni Bir Mesaj Gönder</a>
        <?php else: ?>
            <form class="contact-form" method="POST" action="iletisim.php">
              <h3 style="font-family:var(--serif); font-size:24px; color:var(--blue-darker); margin-bottom:8px">Bize yazın</h3>
              <p style="font-size:14px; margin-bottom:24px">Form yanıtları her iş günü saat 18:00'a kadar değerlendirilir.</p>
              
              <?php if (!empty($error)): ?>
                  <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:4px; margin-bottom:20px; font-size:14px;">
                      <?= htmlspecialchars($error) ?>
                  </div>
              <?php endif; ?>

              <div class="row">
                <div class="field"><label>Ad Soyad *</label><input type="text" name="fullname" required value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>"></div>
                <div class="field"><label>Firma</label><input type="text" name="company" value="<?= htmlspecialchars($_POST['company'] ?? '') ?>"></div>
              </div>
              <div class="row">
                <div class="field"><label>E-posta *</label><input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
                <div class="field"><label>Telefon</label><input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"></div>
              </div>
              <div class="row">
                <div class="field"><label>Konu *</label>
                  <select name="subject" required>
                    <?php foreach($contact_subjects as $subj): ?>
                        <option <?= (($_POST['subject']??'')==$subj) ? 'selected' : '' ?>><?= htmlspecialchars($subj) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="field"><label>İlgilendiğiniz Kategori</label>
                  <select name="category">
                    <option <?= (($_POST['category']??'')=='Tümü') ? 'selected' : '' ?>>Tümü</option>
                    <option <?= (($_POST['category']??'')=='İnşaat & Yapı Mastikleri') ? 'selected' : '' ?>>İnşaat & Yapı Mastikleri</option>
                    <option <?= (($_POST['category']??'')=='Cam & Cephe Sistemleri') ? 'selected' : '' ?>>Cam & Cephe Sistemleri</option>
                    <option <?= (($_POST['category']??'')=='Endüstriyel Yapıştırıcılar') ? 'selected' : '' ?>>Endüstriyel Yapıştırıcılar</option>
                    <option <?= (($_POST['category']??'')=='Denizcilik & Otomotiv') ? 'selected' : '' ?>>Denizcilik & Otomotiv</option>
                    <option <?= (($_POST['category']??'')=='Köpük & Sızdırmazlık') ? 'selected' : '' ?>>Köpük & Sızdırmazlık</option>
                  </select>
                </div>
              </div>
              <div class="row" style="grid-template-columns:1fr">
                <div class="field full"><label>Mesajınız *</label><textarea name="message" required placeholder="Projeniz, kullanım koşulları, miktar ve teslimat bilgileri vb."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
              </div>

              <div style="display:flex; gap:10px; align-items:flex-start; margin-top:12px; font-size:12px; color:var(--ink-muted); line-height:1.5">
                <input type="checkbox" required style="margin-top:3px">
                <label style="font-size:12px; text-transform:none; letter-spacing:0; color:var(--ink-muted); font-weight:400"><a href="politikalar.php" target="_blank">KVKK Aydınlatma Metnini</a> okudum, kişisel verilerimin ilgili amaçlar doğrultusunda işlenmesini kabul ediyorum.</label>
              </div>

              <div class="submit-row">
                <div class="note">Acil teknik destek için <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $contact_phone)) ?>"><?= htmlspecialchars($contact_phone) ?></a> dahili 3</div>
                <button class="btn btn-primary" type="submit">Mesajı Gönder <span class="arrow">→</span></button>
              </div>
            </form>
        <?php endif; ?>
    </div>
  </div>
</section>

<!-- MAP -->
<section style="padding-top:48px">
  <div class="wrap">
    <div class="map"><span><?= htmlspecialchars($contact_map_text) ?></span></div>
  </div>
</section>

<!-- BRANCHES -->
<?php if(!empty($contact_branches)): ?>
<section style="background:var(--bg-tint-soft)">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Bölge Ofisleri</span><h2>Sahaya yakın,<br>üç bölge ofisi.</h2></div></div>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1px; background:var(--line); border:1px solid var(--line)">
      <?php foreach($contact_branches as $br): ?>
      <div style="background:#fff; padding:32px">
          <div style="font-family:var(--mono); font-size:11px; color:var(--blue); letter-spacing:0.12em; margin-bottom:8px"><?= htmlspecialchars($br['label']) ?></div>
          <h3 style="font-family:var(--serif); font-size:22px; color:var(--blue-darker); margin-bottom:8px"><?= htmlspecialchars($br['title']) ?></h3>
          <p style="font-size:14px; margin:0"><?= nl2br(htmlspecialchars($br['address'])) ?><br><strong><?= htmlspecialchars($br['phone']) ?></strong></p>
      </div>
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

</body>
</html>
