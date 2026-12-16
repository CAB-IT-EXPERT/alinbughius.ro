<?php
declare(strict_types=1);
if (!isset($serviceKey, $services[$serviceKey])) {
    http_response_code(404);
    exit('Pagina nu a fost găsită.');
}
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/seo.php';
$service = $services[$serviceKey];
$pagePath = servicePath($service);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? $pagePath, PHP_URL_PATH);
if (!in_array($requestPath, [$pagePath, $pagePath . 'index.php'], true)) {
    http_response_code(404);
    header('X-Robots-Tag: noindex, nofollow');
    exit('Pagina nu a fost găsită.');
}
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php seoHead($service['heading'] . ' | Alin Bughiuș', $service['meta_description'], $pagePath, '/assets/images/' . $service['image'], 'Ședință de ' . strtolower($service['name'])); ?>
  <meta name="theme-color" content="#164d40">
  <link rel="icon" type="image/svg+xml" href="/assets/logo-mark.svg">
  <link rel="preload" href="/assets/fonts/dm-sans-400.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/dm-serif.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/images/<?= e($service['image']) ?>" as="image" fetchpriority="high">
  <?php renderPresentationStyles('service'); ?>
  <script src="/assets/site.js?v=9" defer></script>
  <script src="/assets/measurement.js?v=8" defer></script>
  <?php renderStructuredData($services, $serviceKey); ?>
</head>
<body class="home-page cream-home spa-home service-page has-reference-hero">
<a class="skip-link" href="#continut">Sari la conținut</a>
<header class="header"><div class="container header-inner">
  <a class="brand" href="/" aria-label="Alin Bughiuș — acasă"><img src="/assets/logo-botanical.svg" alt="" width="90" height="78"><span>Alin Bughiuș<small>MASAJ &amp; STARE DE BINE</small></span></a>
  <button class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Deschide meniul"><span></span><span></span><span></span></button>
  <nav id="main-nav" aria-label="Meniu principal"><p class="nav-mobile-heading">MASAJ LA DOMICILIU</p><a href="/">Acasă</a><a href="/#despre">Despre mine</a><a href="/#servicii">Servicii</a><a href="/#recenzii">Recenzii</a><a href="#intrebari">Întrebări</a><a href="#contact">Contact</a><div class="nav-mobile-footer"><button class="button button-dark" data-book="<?= e($serviceKey) ?>">Alege momentul tău <?= icon('arrow') ?></button><span>București & Ilfov</span></div></nav>
  <button class="button button-dark header-book" data-book="<?= e($serviceKey) ?>"><?= icon('calendar') ?> Programează-te</button>
</div></header>
<div class="menu-backdrop" aria-hidden="true"></div>
<main id="continut">
  <section class="service-main"><div class="container">
    <nav class="breadcrumbs" aria-label="Traseu de navigare"><a href="/">Acasă</a><span aria-hidden="true">/</span><a href="/#servicii">Servicii de masaj</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($service['name']) ?></span></nav>
    <div class="service-detail-grid">
      <div class="service-detail-copy">
        <p class="eyebrow">ALIN BUGHIUȘ · MASAJ & STARE DE BINE</p>
        <h1><?= e($service['heading']) ?></h1>
        <p class="service-detail-description"><?= e($service['description']) ?></p>
        <h2>Beneficiile <?= $serviceKey === 'lomi-lomi' ? 'masajului Lomi-Lomi' : 'ședinței de masaj' ?></h2>
        <ul><?php foreach ($service['benefits'] as $benefit): ?><li><?php if (is_array($benefit)): ?><strong><?= e($benefit[0]) ?>:</strong> <?= e($benefit[1]) ?><?php else: ?><?= e($benefit) ?><?php endif; ?></li><?php endforeach; ?></ul>
        <?php if (!empty($service['closing'])): ?><p class="service-closing"><?= e($service['closing']) ?></p><?php endif; ?>
        <h2>Cum decurge ședința la domiciliu?</h2>
        <p class="service-detail-description">Discutăm înainte despre preferințele tale, zonele solicitate și presiunea confortabilă pentru tine. Pregătești un spațiu liniștit în care încape masa de masaj; Alin vine cu masa profesională, uleiurile și materialele necesare.</p>
        <p class="service-detail-description">Ședința se desfășoară la adresa stabilită, în București sau Ilfov. Pentru recomandări medicale sau restricții, discută înainte cu medicul și anunță terapeutul. Masajul nu înlocuiește consultația ori tratamentul medical.</p>
      </div>
      <aside class="service-detail-aside" aria-label="Preț și programare">
        <img src="/assets/images/<?= e($service['image']) ?>" alt="Ședință de <?= e(strtolower($service['name'])) ?>" width="720" height="480" fetchpriority="high">
        <div>
          <div class="service-detail-price"><strong><?= (int) $service['price'] ?> lei</strong><span><?= e($service['duration']) ?> / ședință</span></div>
          <p>Masă de masaj profesională și uleiuri de calitate incluse.</p>
          <p>Deplasare inclusă în sectoarele 2 și 3. În sectoarele 1, 4, 5, 6 și în Ilfov: +30 lei / vizită.</p>
          <p>Abonament: <?= (int) $service['sessions'] ?> ședințe · <?= (int) $service['package'] ?> lei, cu 10% reducere. Deplasarea, dacă se aplică, se adaugă la fiecare vizită.</p>
          <button class="button button-dark" data-book="<?= e($serviceKey) ?>">Programează-te <?= icon('calendar') ?></button>
          <div class="service-detail-contact"><a href="tel:+40773919071">Sună</a><a href="https://wa.me/40773919071" target="_blank" rel="noopener noreferrer">WhatsApp</a></div>
        </div>
      </aside>
    </div>
  </div></section>
  <section class="service-related"><div class="container"><h2>Descoperă și celelalte servicii</h2><nav class="service-related-grid" aria-label="Alte servicii de masaj">
    <?php foreach ($services as $key => $other): if ($key === $serviceKey) continue; ?>
      <a href="<?= e(servicePath($other)) ?>"><strong><?= e($other['name']) ?></strong><span><?= (int) $other['price'] ?> lei · <?= e($other['duration']) ?></span></a>
    <?php endforeach; ?>
  </nav></div></section>
  <section class="faq-section section" id="intrebari"><div class="container faq-grid"><div><p class="eyebrow">ÎNAINTE DE PROGRAMARE</p><h2>Întrebări despre masajul la domiciliu</h2><p>Alin Bughiuș, terapeut maseur. Pregătire la Școala de Masaj Cristiana și practică în masaj din 2018.</p><a class="text-link" href="/#despre">Despre Alin și pregătirea sa</a></div><div class="faq-list">
    <?php foreach (require __DIR__ . '/faqs.php' as $question => $answer): ?><details><summary><?= e($question) ?><span>+</span></summary><p><?= e($answer) ?></p></details><?php endforeach; ?>
  </div></div></section>
</main>
<footer class="service-page-footer" id="contact"><div class="container"><p><strong>Alin Bughiuș · Masaj & stare de bine</strong><br>Masaj la domiciliu în București și Ilfov.</p><p><a href="tel:+40773919071">0773 919 071</a><br><a href="mailto:contact@alinbughius.ro">contact@alinbughius.ro</a></p><p><a href="/">Pagina principală</a><br><a href="/confidentialitate.php">Confidențialitate & cookies</a></p></div></footer>
<div class="mobile-actions"><a class="mobile-call" href="tel:+40773919071"><?= icon('phone') ?><span>Sună</span></a><a class="mobile-whatsapp" href="https://wa.me/40773919071" target="_blank" rel="noopener noreferrer"><img src="/assets/whatsapp-logo.svg" alt="" width="37" height="37"><span>WhatsApp</span></a><button class="button button-dark" data-book="<?= e($serviceKey) ?>">Programează-te <?= icon('calendar') ?></button></div>
<?php require __DIR__ . '/sections/booking-dialog.php'; ?>
<?php require __DIR__ . '/sections/cab-ai-widget.php'; ?>
</body>
</html>
