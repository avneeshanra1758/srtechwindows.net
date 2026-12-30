<?php
/**
 * Dynamic XML sitemap including services + location SEO pages
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/locations-data.php';
global $SERVICES;

header('Content-Type: application/xml; charset=UTF-8');

$pages = [
    ['/', 'weekly', '1.0'],
    ['/about.php', 'monthly', '0.8'],
    ['/services.php', 'weekly', '0.9'],
    ['/locations.php', 'weekly', '0.9'],
    ['/gallery.php', 'monthly', '0.7'],
    ['/contact.php', 'monthly', '0.8'],
    ['/privacy-policy.php', 'yearly', '0.3'],
    ['/terms-and-conditions.php', 'yearly', '0.3'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as [$path, $freq, $pri]) {
    if ($path === '/') {
        $loc = rtrim(SITE_URL, '/') . '/';
    } else {
        $loc = rtrim(SITE_URL, '/') . $path;
    }
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc><changefreq>' . $freq . '</changefreq><priority>' . $pri . '</priority></url>' . "\n";
}

foreach ($SERVICES as $service) {
    $loc = rtrim(SITE_URL, '/') . '/services/' . $service['slug'] . '.php';
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>' . "\n";
}

foreach (get_all_location_pages() as $page) {
    $loc = rtrim(SITE_URL, '/') . '/locations/' . $page['slug'] . '.php';
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc><changefreq>weekly</changefreq><priority>0.7</priority></url>' . "\n";
}

echo '</urlset>';
