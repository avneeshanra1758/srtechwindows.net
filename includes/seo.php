<?php
/**
 * SEO helpers – meta tags, Open Graph, Twitter, JSON-LD
 */
declare(strict_types=1);

if (!defined('SR_TECH_INIT')) {
    require_once __DIR__ . '/config.php';
}

/**
 * Absolute URL for an asset path relative to site root.
 */
function absolute_url(string $path): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Render common head SEO tags.
 *
 * @param array{
 *   title?: string,
 *   description?: string,
 *   canonical?: string,
 *   robots?: string,
 *   og_image?: string,
 *   og_type?: string,
 *   breadcrumbs?: array<int, array{name: string, url: string}>
 * } $seo
 */
function render_seo(array $seo = []): void
{
    $title = $seo['title'] ?? SITE_NAME . ' | UPVC Windows in Sultanpuri, New Delhi';
    $description = $seo['description'] ?? SITE_DESCRIPTION;
    $canonical = $seo['canonical'] ?? absolute_url($_SERVER['REQUEST_URI'] ?? '/');
    $canonical = strtok($canonical, '?') ?: $canonical;
    $robots = $seo['robots'] ?? 'index, follow';
    $ogImage = absolute_url($seo['og_image'] ?? 'assets/images/hero/hero-home.jpg');
    $ogType = $seo['og_type'] ?? 'website';

    echo '<title>' . e($title) . '</title>' . "\n";
    echo '<meta name="description" content="' . e($description) . '">' . "\n";
    echo '<meta name="robots" content="' . e($robots) . '">' . "\n";
    echo '<link rel="canonical" href="' . e($canonical) . '">' . "\n";

    echo '<meta property="og:type" content="' . e($ogType) . '">' . "\n";
    echo '<meta property="og:title" content="' . e($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . e($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . e($canonical) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . e(SITE_NAME) . '">' . "\n";
    echo '<meta property="og:image" content="' . e($ogImage) . '">' . "\n";
    echo '<meta property="og:locale" content="en_IN">' . "\n";

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . e($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . e($description) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . e($ogImage) . '">' . "\n";

    global $SERVICE_AREAS;
    $localBusiness = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => SITE_NAME,
        'description' => SITE_DESCRIPTION,
        'url' => rtrim(SITE_URL, '/') . '/',
        'telephone' => BUSINESS_PHONE_TEL,
        'email' => BUSINESS_EMAIL,
        'image' => absolute_url('assets/images/logo.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => BUSINESS_LOCALITY,
            'addressRegion' => BUSINESS_REGION,
            'addressCountry' => BUSINESS_COUNTRY,
        ],
        'openingHours' => BUSINESS_HOURS_SCHEMA,
        'areaServed' => array_map(static function ($area) {
            return ['@type' => 'Place', 'name' => $area . ', New Delhi'];
        }, $SERVICE_AREAS ?? []),
        'priceRange' => '$$',
    ];

    echo '<script type="application/ld+json">' . json_encode($localBusiness, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";

    if (!empty($seo['breadcrumbs'])) {
        $items = [];
        foreach ($seo['breadcrumbs'] as $i => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ];
        }
        $breadcrumbLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
        echo '<script type="application/ld+json">' . json_encode($breadcrumbLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}

/**
 * Render breadcrumb HTML.
 *
 * @param array<int, array{name: string, url?: string}> $crumbs
 */
function render_breadcrumbs(array $crumbs): void
{
    if (empty($crumbs)) {
        return;
    }
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>';
    $last = count($crumbs) - 1;
    foreach ($crumbs as $i => $crumb) {
        $name = e($crumb['name']);
        if ($i === $last || empty($crumb['url'])) {
            echo '<li aria-current="page">' . $name . '</li>';
        } else {
            echo '<li><a href="' . e($crumb['url']) . '">' . $name . '</a></li>';
        }
    }
    echo '</ol></nav>';
}
