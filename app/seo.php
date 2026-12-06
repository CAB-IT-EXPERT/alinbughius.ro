<?php
declare(strict_types=1);

const PUBLIC_SITE_URL = 'https://alinbughius.ro';

function servicePath(array $service): string {
    return '/servicii/' . $service['slug'] . '/';
}

function renderPresentationStyles(string $page): void {
    $assets = require __DIR__ . '/asset-manifest.php';
    echo '<link rel="stylesheet" href="' . e($assets[$page]) . '">' . "\n";
}

function seoHead(string $title, string $description, string $path, string $image = '/assets/images/hero-spa-desktop-v2.webp', string $imageAlt = 'Atmosferă relaxantă cu plante, prosoape, pietre de masaj și lumânare'): void {
    $url = PUBLIC_SITE_URL . $path;
    echo '<title>' . e($title) . '</title>' . "\n";
    foreach ([
        ['name', 'description', $description],
        ['name', 'robots', 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'],
        ['property', 'og:title', $title], ['property', 'og:description', $description],
        ['property', 'og:type', 'website'], ['property', 'og:locale', 'ro_RO'],
        ['property', 'og:site_name', 'Alin Bughiuș — Masaj & stare de bine'],
        ['property', 'og:url', $url], ['property', 'og:image', PUBLIC_SITE_URL . $image],
        ['property', 'og:image:alt', $imageAlt],
        ['name', 'twitter:card', 'summary_large_image'],
        ['name', 'twitter:title', $title], ['name', 'twitter:description', $description],
        ['name', 'twitter:image', PUBLIC_SITE_URL . $image],
        ['name', 'twitter:image:alt', $imageAlt],
    ] as [$attribute, $name, $value]) {
        echo '<meta ' . $attribute . '="' . e($name) . '" content="' . e($value) . '">' . "\n";
    }
    echo '<link rel="canonical" href="' . e($url) . '">' . "\n";
    echo '<link rel="alternate" type="text/plain" href="/llms.txt" title="Informații despre servicii">' . "\n";
}

function structuredData(array $catalog, ?string $serviceKey = null): array {
    $base = PUBLIC_SITE_URL;
    $areas = [['@type' => 'City', 'name' => 'București'], ['@type' => 'AdministrativeArea', 'name' => 'Ilfov']];
    // A mobile service, not a walk-in clinic: do not invent a street address,
    // medical credentials, opening hours, or self-serving review markup.
    $organization = [
        '@type' => 'Organization', '@id' => $base . '/#organization',
        'name' => 'Alin Bughiuș — Masaj & stare de bine', 'url' => $base . '/',
        'description' => 'Servicii de masaj la domiciliu în București și Ilfov, oferite de Alin Bughiuș.',
        'logo' => $base . '/assets/logo-botanical.svg',
        'image' => $base . '/assets/images/alin.jpg',
        'telephone' => '+40773919071', 'email' => 'contact@alinbughius.ro',
        'areaServed' => $areas,
        'sameAs' => ['https://www.instagram.com/terapeut.alinbughius', 'https://maps.app.goo.gl/6DYJuahdJBCoshC68'],
        'contactPoint' => ['@type' => 'ContactPoint', 'telephone' => '+40773919071', 'contactType' => 'programări', 'availableLanguage' => 'Romanian', 'areaServed' => $areas],
        'hasOfferCatalog' => ['@id' => $base . '/#catalog'],
    ];
    $person = [
        '@type' => 'Person', '@id' => $base . '/#alin-bughius', 'name' => 'Alin Bughiuș',
        'jobTitle' => 'Terapeut maseur', 'url' => $base . '/#despre',
        'image' => $base . '/assets/images/alin.jpg',
        'worksFor' => ['@id' => $base . '/#organization'],
        'alumniOf' => ['@type' => 'EducationalOrganization', 'name' => 'Școala de Masaj Cristiana'],
    ];
    $website = ['@type' => 'WebSite', '@id' => $base . '/#website', 'url' => $base . '/', 'name' => 'Alin Bughiuș', 'inLanguage' => 'ro-RO', 'publisher' => ['@id' => $base . '/#organization']];
    $serviceNodes = [];
    $offers = [];
    foreach ($catalog as $key => $service) {
        $url = $base . servicePath($service);
        $offer = ['@type' => 'Offer', 'url' => $url, 'priceCurrency' => 'RON', 'price' => (string) $service['price'], 'description' => $service['duration'] . '. Deplasare inclusă în sectoarele 2 și 3; +30 lei/vizită în sectoarele 1, 4, 5, 6 și Ilfov.', 'itemOffered' => ['@id' => $url . '#service']];
        $offers[] = $offer;
        $serviceNodes[$key] = [
            '@type' => 'Service', '@id' => $url . '#service', 'url' => $url,
            'name' => $service['heading'], 'serviceType' => $service['name'],
            'description' => $service['description'], 'image' => $base . '/assets/images/' . $service['image'],
            'provider' => ['@id' => $base . '/#organization'], 'areaServed' => $areas,
            'offers' => $offer,
            'availableChannel' => ['@type' => 'ServiceChannel', 'serviceUrl' => $url, 'servicePhone' => ['@type' => 'ContactPoint', 'telephone' => '+40773919071', 'availableLanguage' => 'Romanian']],
        ];
    }
    $catalogNode = ['@type' => 'OfferCatalog', '@id' => $base . '/#catalog', 'name' => 'Servicii de masaj la domiciliu', 'itemListElement' => $offers];
    $path = $serviceKey === null ? '/' : servicePath($catalog[$serviceKey]);
    $page = ['@type' => 'WebPage', '@id' => $base . $path . '#webpage', 'url' => $base . $path,
        'name' => $serviceKey === null ? 'Masaj la domiciliu în București și Ilfov | Alin Bughiuș' : $catalog[$serviceKey]['heading'],
        'description' => $serviceKey === null ? 'Descoperă servicii de masaj adaptate nevoilor tale, pentru relaxare, detensionare și stare de bine, chiar la tine acasă.' : $catalog[$serviceKey]['meta_description'],
        'inLanguage' => 'ro-RO', 'isPartOf' => ['@id' => $base . '/#website'], 'about' => ['@id' => $base . '/#organization'],
        'author' => ['@id' => $base . '/#alin-bughius'],
        'mainEntity' => ['@id' => $serviceKey === null ? $base . '/#catalog' : $base . $path . '#service'],
    ];
    if ($serviceKey !== null) $page['breadcrumb'] = ['@id' => $base . $path . '#breadcrumbs'];
    $faq = [];
    foreach (require __DIR__ . '/faqs.php' as $question => $answer) {
        $faq[] = ['@type' => 'Question', 'name' => $question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
    }
    $visibleServices = $serviceKey === null ? array_values($serviceNodes) : [$serviceNodes[$serviceKey]];
    $graph = [$organization, $person, $website, $page, $catalogNode, ...$visibleServices, ['@type' => 'FAQPage', '@id' => $base . $path . '#faq', 'mainEntity' => $faq]];
    if ($serviceKey !== null) {
        $graph[] = ['@type' => 'BreadcrumbList', '@id' => $base . $path . '#breadcrumbs', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Acasă', 'item' => $base . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Servicii de masaj', 'item' => $base . '/#servicii'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $catalog[$serviceKey]['name'], 'item' => $base . $path],
        ]];
    }
    return ['@context' => 'https://schema.org', '@graph' => $graph];
}

function renderStructuredData(array $catalog, ?string $serviceKey = null): void {
    echo '<script type="application/ld+json">' . json_encode(structuredData($catalog, $serviceKey), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) . '</script>' . "\n";
}
