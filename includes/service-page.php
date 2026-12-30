<?php
/**
 * Shared service detail page renderer.
 * Expects $servicePage array with unique content.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (empty($servicePage['slug'])) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

$serviceMeta = get_service($servicePage['slug']);
$title = $servicePage['title'] ?? ($serviceMeta['title'] ?? 'Service');
$image = $servicePage['image'] ?? ($serviceMeta['image'] ?? 'sliding-windows-v2.jpg');
$waMsg = $servicePage['wa'] ?? ($serviceMeta['wa'] ?? 'Hello, I want a quote from S.R TECH WINDOW.');

$currentPage = 'services';
$seo = [
    'title' => $servicePage['seo_title'],
    'description' => $servicePage['seo_description'],
    'canonical' => rtrim(SITE_URL, '/') . '/services/' . $servicePage['slug'] . '.php',
    'og_image' => 'assets/images/services/' . $image,
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => rtrim(SITE_URL, '/') . '/'],
        ['name' => 'Services', 'url' => rtrim(SITE_URL, '/') . '/services.php'],
        ['name' => $title, 'url' => rtrim(SITE_URL, '/') . '/services/' . $servicePage['slug'] . '.php'],
    ],
];

require dirname(__DIR__) . '/includes/header.php';

$crumbs = [
    ['name' => 'Home', 'url' => page_url('index.php')],
    ['name' => 'Services', 'url' => page_url('services.php')],
    ['name' => $title],
];
?>

<section class="page-hero page-hero--premium" aria-label="Service hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/services/' . $image)) ?>"
            alt=""
            width="1600"
            height="900"
            fetchpriority="high"
            decoding="async"
        >
        <div class="page-hero__overlay"></div>
    </div>
    <div class="container page-hero__content">
        <?php render_breadcrumbs($crumbs); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-window-maximize" aria-hidden="true"></i>
            Premium Service
        </span>
        <h1><?= e($servicePage['h1']) ?></h1>
        <p><?= e($servicePage['intro']) ?></p>
        <div class="page-hero__actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary btn--hero">
                Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="<?= e(wa_link($waMsg)) ?>" class="btn btn--ghost-light btn--hero" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
            </a>
        </div>
        <div class="hero__trust">
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Premium Quality</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Expert Guidance</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Delhi Service Focus</span>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container service-detail service-detail--premium">
        <div>
            <div class="service-detail__media" data-animate>
                <img
                    src="<?= e(asset_url('assets/images/services/' . $image)) ?>"
                    alt="<?= e($title) ?> in Delhi – S.R TECH WINDOW"
                    width="1000"
                    height="625"
                    loading="eager"
                    decoding="async"
                >
            </div>

            <div class="content-block content-block--premium" data-animate>
                <div class="content-block__label">Overview</div>
                <h2>About <?= e($title) ?></h2>
                <?php foreach ($servicePage['content'] as $para): ?>
                    <p><?= e($para) ?></p>
                <?php endforeach; ?>
            </div>

            <div class="content-block content-block--premium" data-animate>
                <div class="content-block__label">Benefits</div>
                <h2>Key Benefits</h2>
                <ul class="benefit-list">
                    <?php foreach ($servicePage['benefits'] as $b): ?>
                        <li>
                            <span class="benefit-list__icon" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                            <span><?= e($b) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="content-block content-block--premium" data-animate>
                <div class="content-block__label">Applications</div>
                <h2>Ideal Applications</h2>
                <ul class="benefit-list">
                    <?php foreach ($servicePage['applications'] as $a): ?>
                        <li>
                            <span class="benefit-list__icon" aria-hidden="true"><i class="fa-solid fa-house"></i></span>
                            <span><?= e($a) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="content-block content-block--premium" data-animate>
                <div class="content-block__label">FAQ</div>
                <h2>Frequently Asked Questions</h2>
                <div class="faq-list" style="max-width:none;">
                    <?php foreach ($servicePage['faqs'] as $i => $faq): ?>
                    <div class="faq-item<?= $i === 0 ? ' is-open' : '' ?>">
                        <button type="button" class="faq-item__btn" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                            <?= e($faq[0]) ?>
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="faq-item__panel"><p><?= e($faq[1]) ?></p></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="content-block content-block--premium" data-animate>
                <div class="content-block__label">Related</div>
                <h2>Related Solutions</h2>
                <p>You may also want to explore these options:</p>
                <div class="related-services">
                    <?php
                    global $SERVICES;
                    $related = array_filter($SERVICES, static fn($s) => $s['slug'] !== $servicePage['slug']);
                    $related = array_slice(array_values($related), 0, 3);
                    foreach ($related as $rel):
                    ?>
                    <a class="area-card" href="<?= e(page_url('services/' . $rel['slug'] . '.php')) ?>">
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        <span><?= e($rel['title']) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <aside>
            <div class="sidebar-cta sidebar-cta--premium">
                <div class="sidebar-cta__icon" aria-hidden="true">
                    <i class="fa-solid fa-house"></i>
                </div>
                <h3>Get a Free Quote</h3>
                <p>Tell us about your space in Sultanpuri or nearby Delhi areas and we will help you explore suitable options.</p>
                <a class="btn btn--white" href="<?= e(PHONE_URL) ?>"><i class="fa-solid fa-phone"></i> <?= e(BUSINESS_PHONE) ?></a>
                <a class="btn btn--whatsapp" href="<?= e(wa_link($waMsg)) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i> WhatsApp Enquiry</a>
                <a class="btn btn--ghost-light" href="<?= e(page_url('contact.php')) ?>">Enquiry Form</a>
            </div>
        </aside>
    </div>
</section>

<section class="section section--navy cta-band cta-band--premium">
    <div class="container" data-animate>
        <span class="cta-band__eyebrow"><i class="fa-solid fa-comments" aria-hidden="true"></i> Next Step</span>
        <h2>Ready to discuss <?= e($title) ?>?</h2>
        <p>Call or WhatsApp S.R TECH WINDOW — serving Sultanpuri and nearby New Delhi localities.</p>
        <div class="cta-actions">
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--white">Call Now</a>
            <a href="<?= e(wa_link($waMsg)) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
