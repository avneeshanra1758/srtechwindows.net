<?php
declare(strict_types=1);
http_response_code(404);
require_once __DIR__ . '/includes/config.php';

$currentPage = '';
$seo = [
    'title' => 'Page Not Found | S.R TECH WINDOW',
    'description' => 'The page you requested could not be found on the S.R TECH WINDOW website.',
    'robots' => 'noindex, follow',
    'canonical' => rtrim(SITE_URL, '/') . '/404.php',
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--premium page-hero--compact" aria-label="404 hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/error-hero.jpg')) ?>"
            alt=""
            width="1600"
            height="900"
            fetchpriority="high"
            decoding="async"
        >
        <div class="page-hero__overlay"></div>
    </div>
    <div class="container page-hero__content page-hero__content--center">
        <span class="page-hero__badge">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            Error 404
        </span>
        <h1>Page <span>Not Found</span></h1>
        <p>The page you are looking for may have been moved or no longer exists.</p>
        <div class="page-hero__actions page-hero__actions--center">
            <a href="<?= e(page_url('index.php')) ?>" class="btn btn--primary btn--hero">Go to Homepage</a>
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--ghost-light btn--hero">Contact Us</a>
        </div>
    </div>
</section>

<section class="section section--white error-page error-page--premium">
    <div class="container">
        <div class="section__head">
            <span class="section__label">Helpful Links</span>
            <h2>Continue Exploring</h2>
        </div>
        <div class="contact-quick-grid">
            <a class="contact-quick" href="<?= e(page_url('services.php')) ?>">
                <span class="contact-quick__icon" aria-hidden="true"><i class="fa-solid fa-window-maximize"></i></span>
                <strong>Our Services</strong>
                <span>UPVC windows &amp; doors</span>
            </a>
            <a class="contact-quick" href="<?= e(page_url('gallery.php')) ?>">
                <span class="contact-quick__icon" aria-hidden="true"><i class="fa-solid fa-images"></i></span>
                <strong>Gallery</strong>
                <span>See our work styles</span>
            </a>
            <a class="contact-quick" href="<?= e(page_url('contact.php')) ?>">
                <span class="contact-quick__icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
                <strong>Contact</strong>
                <span>Get a free quote</span>
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
