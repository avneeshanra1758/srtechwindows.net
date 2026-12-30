<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
global $SERVICES;

$currentPage = 'services';
$seo = [
    'title' => 'UPVC Window & Door Services in Delhi | S.R TECH WINDOW',
    'description' => 'Explore UPVC sliding windows, casement windows, doors, mosquito mesh, installation, repair and maintenance from S.R TECH WINDOW in Sultanpuri, New Delhi.',
    'canonical' => rtrim(SITE_URL, '/') . '/services.php',
    'og_image' => 'assets/images/hero/services-hero.jpg',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => rtrim(SITE_URL, '/') . '/'],
        ['name' => 'Services', 'url' => rtrim(SITE_URL, '/') . '/services.php'],
    ],
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--premium" aria-label="Services page hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/services-hero.jpg')) ?>"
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
            ['name' => 'Our Services'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-window-maximize" aria-hidden="true"></i>
            Complete UPVC Range
        </span>
        <h1>Premium UPVC Window &amp; Door <span>Solutions in Delhi</span></h1>
        <p>
            Browse our complete range of UPVC windows, doors, glass options, installation and care services for homes and commercial spaces.
        </p>
        <div class="page-hero__actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary btn--hero">
                Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I want to explore your UPVC window services.')) ?>" class="btn btn--ghost-light btn--hero" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
            </a>
        </div>
        <div class="hero__trust">
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> <?= count($SERVICES) ?>+ Solutions</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Custom Designs</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Expert Installation</span>
        </div>
    </div>
</section>

<section class="section hero-features hero-features--page" aria-label="Service highlights">
    <div class="container hero-features__inner">
        <div class="hero-feature">
            <div class="hero-feature__icon"><i class="fa-solid fa-gem" aria-hidden="true"></i></div>
            <div>
                <h3>Premium Quality</h3>
                <p>Long-Lasting Performance</p>
            </div>
        </div>
        <div class="hero-feature">
            <div class="hero-feature__icon"><i class="fa-solid fa-pen-ruler" aria-hidden="true"></i></div>
            <div>
                <h3>Custom Options</h3>
                <p>Matched to Your Openings</p>
            </div>
        </div>
        <div class="hero-feature">
            <div class="hero-feature__icon"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></div>
            <div>
                <h3>Expert Installation</h3>
                <p>Professional Service</p>
            </div>
        </div>
    </div>
</section>

<section class="section section--muted services-premium-page" id="all-services">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Our Services</span>
            <h2>Explore Our UPVC Window &amp; Door Solutions</h2>
            <p>From sliding and casement windows to doors, mesh fittings, installation and care — browse the solutions we offer in Delhi.</p>
        </div>
        <div class="services-grid services-grid--premium">
            <?php foreach ($SERVICES as $service): ?>
            <article class="service-card service-card--premium" data-animate>
                <div class="service-card__media">
                    <img
                        src="<?= e(asset_url('assets/images/services/' . $service['image'])) ?>"
                        alt="<?= e($service['title']) ?> – Delhi"
                        width="640"
                        height="480"
                        loading="lazy"
                        decoding="async"
                    >
                    <span class="service-card__chip"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Premium</span>
                </div>
                <div class="service-card__body">
                    <h2><?= e($service['title']) ?></h2>
                    <p><?= e($service['short']) ?></p>
                    <div class="service-card__actions">
                        <a class="btn btn--outline btn--sm" href="<?= e(page_url('services/' . $service['slug'] . '.php')) ?>">Learn More</a>
                        <a class="btn btn--whatsapp btn--sm" href="<?= e(wa_link($service['wa'])) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--navy cta-band cta-band--premium">
    <div class="container" data-animate>
        <span class="cta-band__eyebrow"><i class="fa-solid fa-comments" aria-hidden="true"></i> Need Help Choosing?</span>
        <h2>Not sure which window design fits your home?</h2>
        <p>Tell us about your rooms, openings and priorities — we will help you compare practical options.</p>
        <div class="cta-actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--white">Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--ghost-light"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e(BUSINESS_PHONE) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
