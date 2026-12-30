<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

$currentPage = 'gallery';
$seo = [
    'title' => 'UPVC Windows & Doors Gallery | S.R TECH WINDOW Delhi',
    'description' => 'View UPVC sliding windows, casement windows, glass windows, sliding doors and French doors work styles from S.R TECH WINDOW in New Delhi.',
    'canonical' => rtrim(SITE_URL, '/') . '/gallery.php',
    'og_image' => 'assets/images/hero/gallery-hero.jpg',
];
require __DIR__ . '/includes/header.php';

$gallery = [
    ['gallery-sliding.jpg', 'UPVC Sliding Windows', 'sliding', 'Smooth track operation for compact rooms'],
    ['gallery-casement.jpg', 'UPVC Casement Windows', 'casement', 'Wide opening and strong ventilation'],
    ['gallery-glass.jpg', 'Modern Glass Windows', 'glass', 'More natural light for living spaces'],
    ['gallery-sliding-doors.jpg', 'UPVC Sliding Doors', 'doors', 'Balcony and patio access with style'],
    ['gallery-french.jpg', 'French Doors', 'doors', 'Elegant dual-leaf doorway presence'],
    ['gallery-residential.jpg', 'Residential Installations', 'residential', 'Complete home window upgrades'],
    ['indian-couple-doors.jpg', 'Home Door Upgrade', 'doors', 'Modern entrances for Indian homes'],
    ['indian-family-window.jpg', 'Bright Living Spaces', 'residential', 'Comfortable, light-filled interiors'],
];
?>

<section class="page-hero page-hero--premium" aria-label="Gallery page hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/gallery-hero.jpg')) ?>"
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
            ['name' => 'Gallery'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-images" aria-hidden="true"></i>
            Project Gallery
        </span>
        <h1>Discover Our Window &amp; Door <span>Work</span></h1>
        <p>
            A visual look at UPVC window and door styles commonly used in Indian homes across Delhi.
        </p>
        <div class="page-hero__actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary btn--hero">
                Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="<?= e(page_url('services.php')) ?>" class="btn btn--ghost-light btn--hero">
                <i class="fa-solid fa-window-maximize" aria-hidden="true"></i> View Services
            </a>
        </div>
    </div>
</section>

<section class="section section--white gallery-page-premium">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Our Work</span>
            <h2>Browse by Style</h2>
            <p>Filter through sliding windows, casement designs, glass panels, doors and full residential looks.</p>
        </div>

        <div class="gallery-filters" role="tablist" aria-label="Gallery filters">
            <button type="button" class="filter-btn is-active" data-filter="all">All</button>
            <button type="button" class="filter-btn" data-filter="sliding">Sliding Windows</button>
            <button type="button" class="filter-btn" data-filter="casement">Casement</button>
            <button type="button" class="filter-btn" data-filter="glass">Glass Windows</button>
            <button type="button" class="filter-btn" data-filter="doors">Doors</button>
            <button type="button" class="filter-btn" data-filter="residential">Residential</button>
        </div>

        <div class="gallery-grid gallery-grid--premium">
            <?php foreach ($gallery as $g): ?>
            <button type="button" class="gallery-item gallery-item--premium" data-category="<?= e($g[2]) ?>" data-animate>
                <img
                    src="<?= e(asset_url('assets/images/gallery/' . $g[0])) ?>"
                    data-full="<?= e(asset_url('assets/images/gallery/' . $g[0])) ?>"
                    alt="<?= e($g[1]) ?>"
                    width="800"
                    height="600"
                    loading="lazy"
                    decoding="async"
                >
                <span class="gallery-item__overlay">
                    <strong><?= e($g[1]) ?></strong>
                    <small><?= e($g[3]) ?></small>
                </span>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--navy cta-band cta-band--premium">
    <div class="container" data-animate>
        <span class="cta-band__eyebrow"><i class="fa-solid fa-house" aria-hidden="true"></i> Inspired by Something?</span>
        <h2>Let’s plan a similar look for your home</h2>
        <p>Share your room photos or preferred styles and we will guide you on practical UPVC options.</p>
        <div class="cta-actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--white">Request a Quote</a>
            <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I saw your gallery and want a similar window/door design.')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
