<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/locations-data.php';

$currentPage = 'locations';
$seo = [
    'title' => 'UPVC Windows Location Pages in Delhi | S.R TECH WINDOW Sultanpuri',
    'description' => 'Explore local SEO pages for UPVC sliding windows, casement windows, doors, installation, repair and more across Delhi and Sultanpuri from S.R TECH WINDOW.',
    'canonical' => rtrim(SITE_URL, '/') . '/locations.php',
    'og_image' => 'assets/images/hero/locations-hero.jpg',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => rtrim(SITE_URL, '/') . '/'],
        ['name' => 'Locations', 'url' => rtrim(SITE_URL, '/') . '/locations.php'],
    ],
];
require __DIR__ . '/includes/header.php';
global $SERVICE_AREAS;
?>

<section class="page-hero page-hero--premium" aria-label="Locations hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/locations-hero.jpg')) ?>"
            alt=""
            width="1600"
            height="900"
            fetchpriority="high"
            decoding="async"
        >
        <div class="page-hero__overlay"></div>
    </div>
    <div class="container page-hero__content">
        <?php render_breadcrumbs([
            ['name' => 'Home', 'url' => page_url('index.php')],
            ['name' => 'Locations'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
            Local SEO Pages · Sultanpuri &amp; Delhi
        </span>
        <h1>UPVC Window &amp; Door Location Pages <span>Across Delhi</span></h1>
        <p>
            Browse focused pages for UPVC sliding windows, casement windows, doors, mosquito mesh, installation, repair and sealing searches across Delhi and Sultanpuri.
        </p>
        <div class="page-hero__actions">
            <a href="#location-groups" class="btn btn--primary btn--hero">Explore Location Pages</a>
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--ghost-light btn--hero">Get Free Quote</a>
        </div>
        <div class="hero__trust">
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> 75 Local Pages</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Delhi + Sultanpuri Focus</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Human-Written Guidance</span>
        </div>
    </div>
</section>

<section class="section about-premium" aria-labelledby="locations-intro-heading">
    <div class="about-premium__bg" aria-hidden="true"></div>
    <div class="container about-premium__inner">
        <div class="about-premium__grid">
            <div class="about-premium__media" data-animate>
                <div class="about-premium__blob about-premium__blob--tl" aria-hidden="true"></div>
                <div class="about-premium__blob about-premium__blob--bl" aria-hidden="true"></div>
                <figure class="about-premium__frame">
                    <img
                        src="<?= e(asset_url('assets/images/locations/locations-side.jpg')) ?>"
                        alt="Delhi residential areas with UPVC window installations"
                        width="900"
                        height="675"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="about-premium__badge">
                        <span class="about-premium__badge-icon" aria-hidden="true">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </span>
                        <span>Local Guidance That Helps</span>
                    </figcaption>
                </figure>
            </div>
            <div class="about-premium__content" data-animate>
                <div class="about-premium__label">
                    <span>Why These Pages</span>
                    <i aria-hidden="true"></i>
                </div>
                <h2 id="locations-intro-heading">
                    Local Searches Deserve Clear,
                    <span class="about-premium__accent">Useful Answers</span>
                </h2>
                <p class="about-premium__lead">
                    People searching for UPVC windows in Delhi or a supplier in Sultanpuri usually want practical guidance — not copied filler text. These location pages explain options in plain language and connect you directly to S.R TECH WINDOW.
                </p>
                <ul class="about-premium__points">
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                        <span>Based in Sultanpuri, we serve nearby localities as target service areas.</span>
                    </li>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-building"></i></span>
                        <span>Listing an area does not mean we claim a branch office there.</span>
                    </li>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-comments"></i></span>
                        <span>Each page is written to help you understand options before you enquire.</span>
                    </li>
                </ul>
                <div class="about-premium__actions">
                    <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary">
                        Talk About Your Project <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--white">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Service Areas</span>
            <h2>Where We Commonly Support Enquiries</h2>
            <p>Primary localities around Sultanpuri and wider Delhi where customers often reach out.</p>
        </div>
        <div class="areas-grid areas-grid--premium">
            <?php foreach ($SERVICE_AREAS as $area): ?>
                <div class="area-card" data-animate>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span><?= e($area) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="area-card" data-animate>
                <i class="fa-solid fa-map" aria-hidden="true"></i>
                <span>Other areas of Delhi</span>
            </div>
        </div>
    </div>
</section>

<section class="section section--muted" id="location-groups">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">All Location Pages</span>
            <h2>Browse by UPVC Window &amp; Door Topic</h2>
            <p>75 focused pages grouped under 15 service categories for faster discovery and better local relevance.</p>
        </div>

        <?php foreach ($LOCATION_CATEGORIES as $cat): ?>
        <div class="location-group location-group--premium" id="<?= e($cat['key']) ?>" data-animate>
            <div class="location-group__head">
                <div>
                    <span class="location-group__label"><?= e($cat['title']) ?></span>
                    <h2><?= e($cat['title']) ?></h2>
                    <p><a href="<?= e(page_url('services/' . $cat['service_slug'] . '.php')) ?>">View main service page <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
                </div>
                <div class="location-group__thumb">
                    <img src="<?= e(asset_url('assets/images/services/' . $cat['image'])) ?>" alt="<?= e($cat['title']) ?>" width="160" height="120" loading="lazy">
                </div>
            </div>
            <div class="location-page-list">
                <?php foreach ($cat['pages'] as $i => $page): ?>
                <a class="location-page-link" href="<?= e(page_url('locations/' . $page['slug'] . '.php')) ?>">
                    <span class="location-page-link__num"><?= e((string) ($i + 1)) ?></span>
                    <span class="location-page-link__text">
                        <strong><?= e($page['title']) ?></strong>
                        <small>Open detailed local page</small>
                    </span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--navy cta-band cta-band--premium">
    <div class="container" data-animate>
        <span class="cta-band__eyebrow"><i class="fa-solid fa-map" aria-hidden="true"></i> Serving Delhi Homes</span>
        <h2>Ready to discuss your window requirement?</h2>
        <p>Call or WhatsApp S.R TECH WINDOW for practical guidance from Sultanpuri, New Delhi.</p>
        <div class="cta-actions">
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--white">Call <?= e(BUSINESS_PHONE) ?></a>
            <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I found your location pages and want a quote.')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
