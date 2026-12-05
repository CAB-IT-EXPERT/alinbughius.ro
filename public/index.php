<?php
define('PUBLIC_ADS_MEASUREMENT', true);
require __DIR__ . '/_bootstrap.php';
if (!in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/index.php'], true)) {
    http_response_code(404);
    exit('Pagina nu a fost găsită.');
}
$reviewsUrl = 'https://maps.app.goo.gl/6DYJuahdJBCoshC68?g_st=aw';
require_once APP_ROOT . '/app/icons.php';
require_once APP_ROOT . '/app/seo.php';
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php seoHead('Masaj la domiciliu București și Ilfov | Alin Bughiuș', 'Masaj terapeutic, de relaxare, Deep Tissue, drenaj limfatic și reflexoterapie la domiciliu în București și Ilfov. Vezi prețurile și programează-te cu Alin Bughiuș.', '/'); ?>
  <meta name="theme-color" content="#164d40">
  <link rel="icon" type="image/svg+xml" href="/assets/logo-mark.svg">
  <link rel="preload" href="/assets/fonts/dm-sans-400.ttf" as="font" type="font/ttf" crossorigin>
  <link rel="stylesheet" href="/assets/style.css?v=2">
  <link rel="stylesheet" href="/assets/refined.css?v=2">
  <link rel="stylesheet" href="/assets/experience.css?v=1">
  <link rel="stylesheet" href="/assets/footer.css?v=1">
  <link rel="stylesheet" href="/assets/details.css?v=12">
  <link rel="stylesheet" href="/assets/motion.css?v=1">
  <link rel="stylesheet" href="/assets/hero-botanical.css?v=6">
  <link rel="stylesheet" href="/assets/botanical-palette.css?v=6">
  <link rel="stylesheet" href="/assets/hero-cream.css?v=4">
  <link rel="stylesheet" href="/assets/hero-spa-update.css?v=7">
  <link rel="stylesheet" href="/assets/seo.css?v=1">
  <script src="/assets/site.js?v=8" defer></script>
  <script src="/assets/video.js?v=1" defer></script>
  <script src="/assets/carousel.js?v=3" defer></script>
  <script src="/assets/measurement.js?v=7" defer></script>
  <?php renderStructuredData($services); ?>
</head>
<body class="home-page cream-home spa-home">
<a class="skip-link" href="#continut">Sari la conținut</a>
<header class="header">
  <div class="container header-inner">
    <a class="brand" href="/" aria-label="Alin Bughiuș — acasă"><img src="/assets/logo-botanical.svg" alt="" width="90" height="78"><span>Alin Bughiuș<small>MASAJ &amp; STARE DE BINE</small></span></a>
    <button class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Deschide meniul"><span></span><span></span><span></span></button>
    <nav id="main-nav" aria-label="Meniu principal"><p class="nav-mobile-heading">O PAUZĂ BUNĂ ÎNCEPE AICI</p><a href="#continut"><span class="nav-order" aria-hidden="true">01</span>Acasă<?= icon('diagonal', 'nav-arrow') ?></a><a href="#despre"><span class="nav-order" aria-hidden="true">02</span>Despre mine<?= icon('diagonal', 'nav-arrow') ?></a><a href="#servicii"><span class="nav-order" aria-hidden="true">03</span>Servicii<?= icon('chevron', 'nav-services-chevron') ?><?= icon('diagonal', 'nav-arrow') ?></a><a href="#recenzii"><span class="nav-order" aria-hidden="true">04</span>Recenzii<?= icon('diagonal', 'nav-arrow') ?></a><a href="#intrebari"><span class="nav-order" aria-hidden="true">05</span>Întrebări<?= icon('diagonal', 'nav-arrow') ?></a><a href="#contact"><span class="nav-order" aria-hidden="true">06</span>Contact<?= icon('diagonal', 'nav-arrow') ?></a><div class="nav-mobile-footer"><button class="button button-dark" data-book>Alege momentul tău <?= icon('arrow') ?></button><span><?= icon('pin') ?> Masaj la domiciliu · București & Ilfov</span></div></nav>
    <button class="button button-dark header-book" data-book><?= icon('calendar') ?> Programează-te acum</button>
  </div>
</header>
<button class="menu-backdrop" type="button" tabindex="-1" aria-hidden="true" aria-label="Închide meniul"></button>
<main id="continut">
  <section class="hero hero--reference hero--cream hero--spa">
    <div class="hero-visual">
      <figure class="hero-photo hero-static-photo"><picture><source media="(max-width:700px)" srcset="/assets/images/hero-spa-mobile-v2.webp" width="853" height="1844"><img src="/assets/images/hero-spa-desktop-v2.webp" alt="Atmosferă relaxantă cu plante, prosoape, pietre de masaj și lumânare" width="1774" height="887" fetchpriority="high"></picture></figure>
    </div>
    <div class="topline"><div class="container"><span><?= icon('pin-solid') ?> Masaj la domiciliu • București și Ilfov</span></div></div>
    <div class="container hero-grid">
      <div class="hero-copy">
        <p class="hero-mobile-eyebrow">RELAXARE <i>•</i> ECHILIBRU <i>•</i> SĂNĂTATE</p>
        <h1 class="hero-title"><span>Masaj terapeutic</span> <span class="hero-title-accent">și de relaxare</span> <span>la domiciliu</span></h1>
        <p class="hero-service-intro"><span>Alege un masaj profesional, adaptat nevoilor tale,</span> <span>și bucură-te de o stare reală de bine,</span> <span>la tine acasă, în <em>București și Ilfov.</em></span></p>
        <ul class="hero-mobile-benefits" aria-label="Beneficiile masajului">
          <li><span><?= icon('lotus') ?></span><strong>Reduci<br>stresul</strong></li>
          <li><span><?= icon('stones') ?></span><strong>Ameliorezi<br>tensiunile</strong></li>
          <li><span><?= icon('leaf-outline') ?></span><strong>Îți recapeți<br>energia</strong></li>
        </ul>
        <div class="hero-wellbeing" role="region" aria-labelledby="hero-services-title">
          <span class="hero-wellbeing-leaf" aria-hidden="true"><?= icon('leaf-outline') ?></span>
          <h2 id="hero-services-title">Servicii de masaj</h2>
          <ul class="hero-service-icons">
            <li><?= icon('spine') ?><span>Masaj<br>terapeutic</span></li>
            <li><?= icon('massage-lotus') ?><span>Masaj de<br>relaxare</span></li>
            <li><?= icon('massage-stones') ?><span>Deep<br>Tissue</span></li>
            <li><?= icon('droplet') ?><span>Drenaj<br>limfatic</span></li>
            <li><?= icon('body-outline') ?><span>Anticelulitic</span></li>
            <li><?= icon('footprints') ?><span>Reflexo-<br>terapie</span></li>
          </ul>
          <a class="hero-services-button" href="#servicii" data-all-services>Vezi serviciile <?= icon('arrow') ?></a>
        </div>
      </div>
      <div class="hero-details" aria-label="Preț, durată și beneficii">
        <div class="hero-facts">
          <div class="hero-fact hero-fact-location"><?= icon('pin-solid') ?><span>București<br>și Ilfov</span></div>
          <div class="hero-fact hero-fact-price"><strong>200 lei</strong><span>de la</span></div>
          <div class="hero-fact hero-fact-duration"><?= icon('clock') ?><strong>60 de minute</strong></div>
        </div>
        <ul class="hero-benefits">
          <li><span class="hero-benefit-check"><?= icon('check') ?></span><span>Masă de masaj profesională și uleiuri de calitate.</span></li>
          <li><span class="hero-benefit-check"><?= icon('check') ?></span><span><strong>Relaxare, echilibru și stare de bine la tine acasă.</strong></span></li>
        </ul>
      </div>
      <div class="hero-conversion">
        <div class="hero-review-row">
          <a href="<?= e($reviewsUrl) ?>" class="hero-social-proof" target="_blank" rel="noopener noreferrer"><span class="google-proof-icon"><img src="/assets/google-g.png" alt="Google" width="76" height="76"></span><span class="proof-copy"><span class="proof-rating"><strong>5/5</strong><span class="stars" aria-label="5 stele">★★★★★</span></span><span class="proof-label">Peste <strong>75</strong> de recenzii pe Google</span></span></a>
          <a class="hero-reviews-button" href="<?= e($reviewsUrl) ?>" target="_blank" rel="noopener noreferrer"><?= icon('review') ?><span>Vezi recenziile<br>clienților</span><?= icon('chevron') ?></a>
        </div>
        <div class="hero-contact-actions" aria-label="Contact și programări">
          <button class="button hero-booking-button" data-book="terapeutic"><?= icon('calendar') ?><span>Programează-te acum</span><?= icon('arrow') ?></button>
          <a class="hero-call" href="tel:+40773919071"><?= icon('phone') ?><span>Sună</span></a>
          <a class="hero-whatsapp" href="https://wa.me/40773919071" target="_blank" rel="noopener noreferrer"><img src="/assets/whatsapp-logo.svg" alt="" width="90" height="90"><span>WhatsApp</span></a>
        </div>
      </div>
    </div>
  </section>
  <section class="therapist-gallery-section" aria-label="Fotografii cu Alin în timpul ședințelor de masaj">
    <svg class="hero-gallery-curve" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H1000Q500 200 0 0Z"/></svg>
    <div class="container therapist-gallery-layout">
      <p class="eyebrow therapist-gallery-heading">MASAJ TERAPEUTIC LA DOMICILIU</p>
      <div class="therapist-gallery-intro"><h2>Grijă, în fiecare <em>atingere.</em></h2><p>Alin Bughiuș, în timpul ședințelor de masaj.</p></div>
      <div class="hero-photo hero-gallery therapist-gallery" data-hero-gallery role="region" aria-roledescription="carusel" aria-label="Alin Bughiuș în timpul ședințelor de masaj">
        <div class="hero-gallery-track" data-hero-track>
          <figure class="hero-gallery-slide hero-gallery-slide--profile is-active" data-hero-slide aria-hidden="false"><img src="/assets/images/alin.jpg" alt="Alin Bughiuș, terapeutul care vine la tine acasă" width="1086" height="1448" loading="lazy" draggable="false"></figure>
          <figure class="hero-gallery-slide" data-hero-slide aria-hidden="true"><img src="/assets/images/hero-masaj-1.webp" alt="Ședință de masaj terapeutic realizată de Alin Bughiuș" width="1086" height="1448" loading="lazy" draggable="false"></figure>
          <figure class="hero-gallery-slide" data-hero-slide aria-hidden="true"><img src="/assets/images/hero-masaj-2.webp" alt="Mobilizare asistată în timpul unei ședințe de masaj" width="1087" height="1447" loading="lazy" draggable="false"></figure>
          <figure class="hero-gallery-slide" data-hero-slide aria-hidden="true"><img src="/assets/images/hero-masaj-3.webp" alt="Alin Bughiuș în timpul unui masaj de relaxare" width="1086" height="1448" loading="lazy" draggable="false"></figure>
          <figure class="hero-gallery-slide" data-hero-slide aria-hidden="true"><img src="/assets/images/hero-masaj-4.webp" alt="Masaj terapeutic pentru zona cervicală" width="1086" height="1448" loading="lazy" draggable="false"></figure>
          <figure class="hero-gallery-slide" data-hero-slide aria-hidden="true"><img src="/assets/images/hero-masaj-5.webp" alt="Ședință de reflexoterapie realizată de Alin Bughiuș" width="1152" height="2048" loading="lazy" draggable="false"></figure>
          <figure class="hero-gallery-slide" data-hero-slide aria-hidden="true"><img src="/assets/images/hero-masaj-6.webp" alt="Masaj de relaxare la domiciliu realizat de Alin Bughiuș" width="1152" height="2048" loading="lazy" draggable="false"></figure>
        </div>
        <button class="hero-gallery-arrow hero-gallery-prev" type="button" data-hero-prev aria-label="Fotografia precedentă"><?= icon('arrow') ?></button>
        <button class="hero-gallery-arrow hero-gallery-next" type="button" data-hero-next aria-label="Fotografia următoare"><?= icon('arrow') ?></button>
        <div class="hero-gallery-dots" role="group" aria-label="Alege fotografia"><?php for ($photo = 1; $photo <= 7; $photo++): ?><button type="button" data-hero-dot="<?= $photo - 1 ?>" aria-label="Fotografia <?= $photo ?> din 7" aria-current="<?= $photo === 1 ? 'true' : 'false' ?>"><span></span></button><?php endfor; ?></div>
        <span class="hero-gallery-count" aria-hidden="true"><b data-hero-current>01</b><i></i>07</span>
        <div class="hero-portrait-caption"><span><small>TERAPEUTUL TĂU</small><strong>Alin Bughiuș</strong><span>Cu grijă pentru oameni, din 2018.</span></span><a class="portrait-video-link" href="#in-miscare"><span>▶</span>Vezi cum lucrez</a></div>
        <p class="sr-only" data-hero-status aria-live="polite">Fotografia 1 din 7</p>
      </div>
    </div>
  </section>
  <section class="trust-strip" aria-label="Grijă pentru tine, la fiecare ședință"><div class="container">
    <div class="trust-item"><span class="trust-icon"><?= icon('award') ?></span><div><h3>Masaj profesional</h3><p>Pregătire de specialitate și practică profesională.</p></div></div>
    <div class="trust-item"><span class="trust-icon"><?= icon('home-heart') ?></span><div><h3>Echipament inclus</h3><p>Vin cu masa profesională, uleiuri și tot ce este necesar.</p></div></div>
    <div class="trust-item"><span class="trust-icon"><?= icon('calendar-check') ?></span><div><h3>Peste 8 ani de experiență</h3><p>Zeci de clienți care au ales să revină.</p></div></div>
    <div class="trust-item"><span class="trust-icon"><?= icon('pin') ?></span><div><h3>În București și Ilfov</h3><p>Servicii de masaj la domiciliu, rapid și în siguranță.</p></div></div>
  </div><div class="container experience-intro"><h2>Experiență și <em>Profesionalism</em></h2><p>Masajul terapeutic și de relaxare este o experiență personalizată, în care combin tehnici profesionale pentru reducerea tensiunilor musculare, relaxare și recăpătarea stării de bine.</p><p>Cu <strong>peste 8 ani de experiență</strong>, ofer fiecărei persoane atenție, profesionalism și o abordare adaptată nevoilor sale, direct în confortul casei.</p></div></section>

  <section class="reviews-section section" id="recenzii">
    <div class="container">
      <div class="section-heading compact"><div><p class="eyebrow">RECENZII DE LA CLIENȚII MEI</p><h2>Descoperă experiențele<br><em>clienților mei.</em></h2><p>Află direct de la clienții mei cum i-a ajutat masajul terapeutic și de relaxare, la domiciliu.</p></div><a class="google-review-link" href="<?= e($reviewsUrl) ?>" target="_blank" rel="noopener noreferrer"><img src="/assets/google-g.png" alt="Google" width="23" height="23"><span>Citește recenziile Google</span><?= icon('diagonal') ?></a></div>
      <div class="reviews-carousel" role="region" aria-roledescription="carusel" aria-label="Părerile clienților">
      <div class="reviews-grid" id="reviews-track" tabindex="0" aria-label="Recenzii Google. Glisează sau folosește săgețile pentru a le explora.">
        <?php foreach ([
          ['Ion Mai Antal', 'IA', 'Sunt foarte mulțumit de ședințele făcute în ultmii 2 ani. Felicitări încă o dată!'],
          ['Ana Vaduva', 'AV', 'Mă simt de fiecare dată cu forțe proaspete după un ritual de relaxare și detensionare. Recomand cu drag!'],
          ['Alina Lapanja', 'AL', 'Masajul pentru relaxare făcut ca la carte, mi-a dat stare de bine. Recomand cu căldură!'],
          ['Lavinia Gheorghiu', 'LG', 'Recomand să încercați o terapie cu Alin! Tehnicile pe care le cunoaște sunt foarte diferite față de ceea ce am mai încercat și a meritat pe deplin. Recomand'],
          ['Mitrofan Laura', 'ML', 'Am avut o experiență foarte plăcută. A venit punctual, a creat o atmosferă relaxantă și profesionistă iar masajul a fost exact ce aveam nevoie pentru durerile de spate de la birou. După ședință m-am simțit relaxată si revigorata. Recomand cu încredere!'],
          ['Alina Necula', 'AN', 'Am fost foarte mulțumita de serviciile oferite. Maseurul a demonstrat profesionalism, atenție și o bună cunoaștere a tehnicilor de masaj. Ședința a fost relaxantă și eficientă. Recomand cu încredere. Chiar aveam nevoie de un astfel de masaj!'],
          ['Ana-Maria Iordache', 'AI', 'O experienta excelenta. Masajul propriu-zis a fost exact ce aveam nevoie, o combinație perfectă între presiune fermă și mișcări relaxante. Alin a lucrat în mod special pe zona spatelui și a umerilor, unde acumulam cel mai mult stres. Daca suferi de dureri de spate, cervicale recomand cu incredere.'],
          ['IULIA LOREDANA Ganceanu', 'IG', 'O experiență excelentă de la început până la final. Masajul a fost exact ce aveam nevoie – realizat cu atenție, tehnică foarte bună și multă grijă pentru client. Recomand cu încredere tuturor celor care vor să se relaxeze cu adevărat.'],
        ] as $review): ?>
        <figure class="review"><div class="review-top"><div class="stars" aria-label="5 din 5 stele">★★★★★</div><img src="/assets/google-g.png" alt="Google" width="24" height="24"></div><blockquote>„<?= e($review[2]) ?>”</blockquote><figcaption><span class="review-avatar"><?= e($review[1]) ?></span><span><?= e($review[0]) ?><small>Recenzie de la client</small></span><?= icon('check') ?></figcaption></figure>
        <?php endforeach; ?>
      </div>
      <div class="reviews-controls" hidden><span class="reviews-counter"><strong>01</strong><span>/ 08</span></span><div class="reviews-dots" aria-label="Alege pagina de recenzii"></div><div class="reviews-arrows"><button type="button" data-review-prev aria-label="Recenzia precedentă" aria-controls="reviews-track"><?= icon('arrow') ?></button><button type="button" data-review-next aria-label="Recenzia următoare" aria-controls="reviews-track"><?= icon('arrow') ?></button></div></div>
      </div>
    </div>
  </section>

  <?php require APP_ROOT . '/app/sections/reels.php'; ?>

  <section class="services-section section" id="servicii">
    <div class="container">
      <div class="section-heading"><div><p class="eyebrow">ALEGE CE ÎȚI FACE BINE</p><h2>Masaj la domiciliu în <em>București și Ilfov</em></h2><p>Descoperă servicii de masaj adaptate nevoilor tale, pentru relaxare, detensionare și stare de bine, chiar la tine acasă.</p></div><div class="pricing-toggle" role="group" aria-label="Tipul de tarif"><button class="active" data-pricing="single" aria-pressed="true">O ședință</button><button data-pricing="package" aria-pressed="false">Abonament <span>−10%</span></button></div></div>
      <div class="services-grid">
      <?php $idx = 0; foreach ($services as $key => $service): $extra = $idx++ >= 6; ?>
        <article class="service-card<?= $extra ? ' extra-service' : '' ?>"<?= $extra ? ' hidden' : '' ?>>
          <div class="service-image"><img src="/assets/images/<?= e($service['image']) ?>" alt="Ședință de <?= e(strtolower($service['name'])) ?>" width="720" height="480" loading="lazy"><?php if ($key === 'terapeutic'): ?><span class="service-badge">Pentru corpul tău, cu grijă</span><?php endif; ?><span class="duration"><?= icon('clock') ?> <?= e($service['duration']) ?></span></div>
          <div class="service-body"><p class="service-tag"><?= e($service['tag']) ?></p><h3><a href="<?= e(servicePath($service)) ?>"><?= e($service['name']) ?></a></h3><p class="service-description"><?= e($service['description']) ?></p><?php if (!empty($service['benefits'])): ?><details class="service-more"><summary><?= !empty($service['pillars']) ? 'Vezi metoda și beneficiile' : 'Vezi beneficiile' ?> <span>+</span></summary><div class="service-more-content"><?php if (!empty($service['method_intro'])): ?><p><?= e($service['method_intro']) ?></p><?php endif; ?><?php if (!empty($service['pillars'])): ?><ul><?php foreach ($service['pillars'] as [$title, $text]): ?><li><strong><?= e($title) ?>:</strong> <?= e($text) ?></li><?php endforeach; ?></ul><h4>Ce obții?</h4><?php else: ?><h4>Beneficii</h4><?php endif; ?><ul><?php foreach ($service['benefits'] as $benefit): ?><li><?php if (is_array($benefit)): ?><strong><?= e($benefit[0]) ?>:</strong> <?= e($benefit[1]) ?><?php else: ?><?= e($benefit) ?><?php endif; ?></li><?php endforeach; ?></ul><?php if (!empty($service['closing'])): ?><p class="service-closing"><?= e($service['closing']) ?></p><?php endif; ?></div></details><?php endif; ?><a class="service-page-link" href="<?= e(servicePath($service)) ?>">Despre <?= e(strtolower($service['name'])) ?></a><div class="service-bottom"><div class="service-price"><strong data-single="<?= e($service['price']) ?>" data-package="<?= e($service['package']) ?>"><?= e($service['price']) ?></strong><span> lei<small data-session-count="<?= e($service['sessions']) ?>">/ ședință</small></span></div><button class="round-button" data-book="<?= e($key) ?>" aria-label="Programează <?= e($service['name']) ?>"><?= icon('diagonal') ?></button></div><p class="package-saving" hidden><?= e($service['sessions']) ?> ședințe · <s><?= e($service['price'] * $service['sessions']) ?> lei</s> · economisești <?= e($service['price'] * $service['sessions'] - $service['package']) ?> lei</p></div>
        </article>
      <?php endforeach; ?>
      </div>
      <div class="services-footer"><button class="button button-outline" id="show-services" aria-expanded="false">Vezi toate cele 8 tipuri de masaj <span>+</span></button><p><?= icon('pin') ?> Deplasare: +30 lei / vizită în sectoarele 1, 4, 5, 6 și Ilfov.<br>Fără taxă de deplasare în sectoarele 2 și 3.</p></div>
      <nav class="service-directory" aria-label="Pagini despre fiecare serviciu"><?php foreach ($services as $item): ?><a href="<?= e(servicePath($item)) ?>"><?= e($item['name']) ?></a><?php endforeach; ?></nav>
      <div class="subscription-banner"><div class="subscription-number">−10<span>%</span></div><div><p class="eyebrow">MAI MULT TIMP PENTRU STAREA TA DE BINE</p><h3>Grija pentru tine merită continuitate.</h3><p>Alege un abonament de 4 ședințe sau 6 ședințe pentru masaj anticelulitic.<br>Ai 10% reducere față de prețul ședințelor individuale.</p></div><button class="text-link" data-show-packages>Descoperă abonamentele <?= icon('arrow') ?></button></div>
    </div>
  </section>

  <?php require APP_ROOT . '/app/sections/home-experience.php'; ?>

  <section class="about-section section" id="despre" aria-label="Despre Alin Bughiuș"><div class="container about-grid">
    <div class="about-photo"><img src="/assets/images/alin.jpg" alt="Alin Bughiuș, terapeut maseur, în spațiul de lucru" width="1086" height="1448" loading="lazy"><div class="experience-badge"><span>Din 2018</span><small>cu grijă pentru oameni</small></div></div>
    <div class="about-copy"><p class="eyebrow">UN OM, ÎNAINTE DE TOATE</p><p>Sunt născut pe 7 septembrie 1989 în județul Vaslui. Am început călătoria mea profesională în masaj în 2018, după o perioadă de explorare și dezvoltare personală. Am absolvit Școala de Masaj Cristiana, iar de atunci fiecare sesiune de masaj mi-a întărit convingerea că aceasta este calea mea.</p><p>Consider că meseria de maseur este un dar primit de la Dumnezeu, iar prin munca mea mă conectez profund cu energia celor din jur. Îmi place să creez un spațiu de armonie și relaxare, iar fiecare sesiune este un proces unic în care mă las ghidat de flow-ul momentului.</p><div class="signature">Alin Bughiuș</div><div class="diplomas"><p><?= icon('award') ?> Pregătire pe care poți conta</p><div><?php foreach (['terapeutic' => 'Masaj terapeutic', 'deep-tissue' => 'Deep Tissue', 'lomi-lomi' => 'Lomi-Lomi'] as $slug => $label): ?><a href="/assets/images/diploma-<?= e($slug) ?>.jpg" class="diploma-link" data-lightbox data-caption="<?= e($label) ?>" target="_blank" rel="noopener"><img src="/assets/images/diploma-<?= e($slug) ?>.jpg" alt="Diplomă <?= e($label) ?>" width="180" height="120" loading="lazy"><span><?= e($label) ?> <?= icon('diagonal') ?></span></a><?php endforeach; ?></div></div></div>
  </div></section>

  <section class="how-section section"><div class="container"><div class="section-heading centered"><p class="eyebrow">SIMPLU, DE LA PRIMUL PAS</p><h2>Tu alegi momentul.<br><em>Eu vin la tine.</em></h2></div><div class="steps"><div><span class="step-number">01</span><?= icon('calendar') ?><h3>Alegi un interval liber</h3><p>Selectezi masajul, una sau mai multe sesiuni consecutive, apoi o zi și o oră disponibile în timp real.</p></div><div><span class="step-number">02</span><?= icon('chat') ?><h3>Primești confirmarea</h3><p>Intervalul este reținut imediat. Primești cererea pe e-mail, apoi confirmarea finală de la Alin.</p></div><div><span class="step-number">03</span><?= icon('home') ?><h3>Te bucuri de pauza ta</h3><p>Vin cu masa de masaj și materialele necesare. Tu pregătești un spațiu liniștit, în care te simți bine.</p></div></div></div></section>

  <section class="gift-section"><div class="container gift-inner"><span class="gift-icon"><?= icon('gift') ?></span><div><p class="eyebrow">UN CADOU CARE SE SIMTE</p><h2>Oferă cuiva drag <em>o pauză.</em></h2><p>Un voucher de masaj, un moment doar pentru el. Alegem împreună serviciul și valoarea.</p></div><a class="button button-dark" href="https://wa.me/40773919071?text=Bun%C4%83%2C%20Alin!%20A%C8%99%20dori%20un%20voucher%20cadou%20pentru%20masaj." target="_blank" rel="noopener noreferrer">Vreau un voucher cadou <?= icon('diagonal') ?></a></div></section>

  <?php require APP_ROOT . '/app/sections/session-guide.php'; ?>

  <section class="faq-section section" id="intrebari"><div class="container faq-grid"><div><p class="eyebrow">CÂTEVA LUCRURI BINE DE ȘTIUT</p><h2>Ai întrebări?<br><em>E firesc.</em></h2><p>Îți răspund cu drag și personal.</p><a class="text-link" href="https://wa.me/40773919071" target="_blank" rel="noopener noreferrer">Scrie-mi pe WhatsApp <?= icon('arrow') ?></a></div><div class="faq-list">
    <?php foreach (require APP_ROOT . '/app/faqs.php' as $question => $answer): ?><details><summary><?= e($question) ?><span>+</span></summary><p><?= e($answer) ?></p></details><?php endforeach; ?>
  </div></div></section>

</main>
<footer class="footer" id="contact">
  <div class="container">
    <div class="footer-invitation">
      <div><p class="eyebrow"><span></span> STAREA DE BINE ÎNCEPE CU TINE</p><h2>Mai lasă lumea să aștepte.<br><em>Acum e timpul tău.</em></h2></div>
      <div class="footer-booking"><button class="button button-mint" data-book>Alege momentul tău <?= icon('arrow') ?></button><span>Un masaj bun. În confortul casei tale.</span></div>
    </div>
    <div class="footer-main">
      <div class="footer-brand-column">
        <a class="brand" href="/" aria-label="Alin Bughiuș — pagina principală"><img src="/assets/logo-mark.svg" alt="" width="53" height="53"><span>Alin Bughiuș<small>MASAJ & STARE DE BINE</small></span></a>
        <p>Grijă, atenție și un moment de liniște.<br>Masaj la domiciliu, în ritmul tău.</p>
        <span class="footer-area"><?= icon('pin') ?> București & Ilfov</span>
        <a class="footer-instagram" href="https://www.instagram.com/terapeut.alinbughius" target="_blank" rel="noopener noreferrer" aria-label="Urmărește-l pe Alin pe Instagram"><?= icon('instagram') ?><span>Ne vedem și pe Instagram</span><?= icon('diagonal') ?></a>
      </div>
      <nav class="footer-navigation" aria-label="Navigare în subsol"><h3>Descoperă</h3><a href="#servicii">Servicii & prețuri <?= icon('diagonal') ?></a><a href="#despre">Omul din spatele masajului <?= icon('diagonal') ?></a><a href="#recenzii">Poveștile clienților <?= icon('diagonal') ?></a><button data-book>Solicită o programare <?= icon('diagonal') ?></button></nav>
      <div class="footer-contact-column"><h3>Hai să vorbim</h3><a class="footer-phone" href="tel:+40773919071">0773 919 071 <?= icon('diagonal') ?></a><a class="footer-email" href="mailto:contact@alinbughius.ro">contact@alinbughius.ro</a><a class="footer-whatsapp" href="https://wa.me/40773919071" target="_blank" rel="noopener noreferrer"><span class="footer-chat-icon"><?= icon('chat') ?></span><span><strong>Mai simplu, pe WhatsApp</strong><small>Îmi spui ce ai nevoie. Găsim momentul.</small></span><?= icon('arrow') ?></a></div>
    </div>
    <div class="footer-bottom"><span>© <?= date('Y') ?> Alin Bughiuș. Toate drepturile rezervate.</span><a href="/confidentialitate.php">Confidențialitate & cookies</a></div>
  </div>
  <div class="agency-signature"><a href="https://cab-it.ro/" target="_blank" rel="noopener noreferrer" aria-label="Designed by CAB-IT — cab-it.ro"><span>Designed by</span><img src="/assets/cab-it-symbol.webp" alt="" width="32" height="32" loading="lazy"><strong>cab-it.ro</strong></a></div>
</footer>
<div class="mobile-actions"><a class="mobile-call" href="tel:+40773919071"><?= icon('phone') ?><span>Sună</span></a><a class="mobile-whatsapp" href="https://wa.me/40773919071" target="_blank" rel="noopener noreferrer"><img src="/assets/whatsapp-logo.svg" alt="" width="37" height="37"><span>WhatsApp</span></a><button class="button button-dark" data-book>Programează-te <?= icon('calendar') ?></button></div>

<?php require APP_ROOT . '/app/sections/booking-dialog.php'; ?>
<dialog id="image-dialog" class="image-dialog" aria-label="Diplomă profesională"><button class="close-button" data-close aria-label="Închide diploma">×</button><img id="diploma-image" alt="Diplomă profesională"><p id="diploma-caption"></p></dialog>
</body>
</html>
