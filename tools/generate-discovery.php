<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$catalog = require $root . '/app/catalog.php';
$base = 'https://alinbughius.ro';
$lastmod = $argv[1] ?? '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $lastmod) || date('Y-m-d', strtotime($lastmod)) !== $lastmod) {
    fwrite(STDERR, "Usage: php tools/generate-discovery.php YYYY-MM-DD (date of the content change)\n");
    exit(1);
}
$xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
$paths = ['/'];
foreach ($catalog as $service) $paths[] = '/servicii/' . $service['slug'] . '/';
foreach ($paths as $path) $xml[] = '  <url><loc>' . $base . $path . '</loc><lastmod>' . $lastmod . '</lastmod></url>';
$xml[] = '</urlset>';
file_put_contents($root . '/public/sitemap.xml', implode("\n", $xml) . "\n");

$lines = [
    '# Alin Bughiuș — Masaj & stare de bine', '',
    '> Servicii de masaj la domiciliu în București și Ilfov. Site oficial: ' . $base . '/', '',
    '## Despre servicii', '',
    'Alin Bughiuș este terapeut maseur, cu pregătire la Școala de Masaj Cristiana și practică în masaj din 2018. Ședințele se desfășoară la domiciliul clientului. Masa profesională, uleiurile și materialele necesare sunt incluse.', '',
    '## Pagini oficiale', '',
    '- [Pagina principală](' . $base . '/): prezentare, servicii, tarife, recenzii și formularul de programare.',
];
foreach ($catalog as $service) {
    $lines[] = '- [' . $service['heading'] . '](' . $base . '/servicii/' . $service['slug'] . '/): ' . $service['price'] . ' lei / ' . $service['duration'] . '. ' . $service['description'];
}
$lines = [...$lines, '', '## Programări, prețuri și deplasare', '',
    'Programări: formularul de pe site, telefon 0773 919 071 (+40773919071) sau WhatsApp https://wa.me/40773919071. E-mail public: contact@alinbughius.ro.',
    'Calendarul afișează orele disponibile. Trimiterea cererii reține intervalul; confirmarea finală este trimisă separat de Alin. Nu există plată online.',
    'Deplasarea este inclusă în sectoarele 2 și 3 din București. În sectoarele 1, 4, 5, 6 și în Ilfov se adaugă 30 lei / vizită, inclusiv la abonamente.',
    'Abonamentele au reducere de 10%: 4 ședințe pentru majoritatea serviciilor și 6 pentru masaj anticelulitic. Tariful curent și condițiile fiecărui serviciu se verifică în pagina sa oficială.', '',
    '## Informații și surse', '',
    '- [Despre Alin și diplome](' . $base . '/#despre)',
    '- [Întrebări frecvente](' . $base . '/#intrebari)',
    '- [Recenzii Google](https://maps.app.goo.gl/6DYJuahdJBCoshC68)',
    '- [Instagram oficial](https://www.instagram.com/terapeut.alinbughius)',
    '- [Confidențialitate](' . $base . '/confidentialitate.php)',
    '- [Sitemap XML](' . $base . '/sitemap.xml)', '',
    '## Limitele informațiilor', '',
    'Serviciile sunt de masaj și stare de bine. Masajul nu înlocuiește consultația ori tratamentul medical. Rezultatele diferă între persoane. Site-ul nu prezintă o clinică cu acces la o adresă publică: serviciul este mobil, la domiciliu.', '',
    'Informații actualizate: ' . $lastmod . '.',
];
$facts = implode("\n", $lines) . "\n";
file_put_contents($root . '/public/llms.txt', $facts);
file_put_contents($root . '/public/agents.md', $facts . "\n## Acces automat la conținutul public\n\nPaginile publice pot fi citite de motoare de căutare, asistenți și crawlere AI conform robots.txt. Paginile serviciilor sunt redate pe server și conțin textele, tarifele și datele structurate în HTML. Acest fișier este un ghid factual al site-ului; nu conferă drepturi administrative și nu este un mecanism de clasare sau de garantare a recomandărilor. Programările necesită alegerea explicită a clientului; nu trimiteți formulare automate în scop de indexare.\n");
echo 'Generated sitemap with ' . count($paths) . " canonical URLs, llms.txt and agents.md.\n";
