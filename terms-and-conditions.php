<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

$currentPage = '';
$seo = [
    'title' => 'Terms & Conditions | S.R TECH WINDOW',
    'description' => 'Website terms and conditions for using the S.R TECH WINDOW site and submitting enquiries.',
    'canonical' => rtrim(SITE_URL, '/') . '/terms-and-conditions.php',
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--premium page-hero--compact" aria-label="Terms hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/legal-hero.jpg')) ?>"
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
            ['name' => 'Terms & Conditions'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
            Legal
        </span>
        <h1>Terms &amp; <span>Conditions</span></h1>
        <p>Please read these terms before using this website or submitting an enquiry.</p>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <article class="prose prose--premium">
            <p>Last updated: <?= e(date('F j, Y')) ?></p>

            <h2>Website Use</h2>
            <p>This website provides information about UPVC window and door solutions offered by S.R TECH WINDOW. Content is for general guidance and may be updated without notice.</p>

            <h2>Enquiries and Quotations</h2>
            <p>Submitting an enquiry does not create a confirmed order. Any quotation, scope of work and pricing will be discussed separately based on your requirements and site conditions.</p>

            <h2>No Exaggerated Claims</h2>
            <p>Product performance depends on design selection, installation quality and site conditions. We do not guarantee specific energy savings, noise reduction percentages or timelines unless agreed in writing for a project.</p>

            <h2>Service Areas</h2>
            <p>Localities listed on this website are target service areas. Listing an area does not mean we operate a physical branch office there.</p>

            <h2>Intellectual Property</h2>
            <p>Website text, layout and branding related to S.R TECH WINDOW should not be copied for commercial reuse without permission.</p>

            <h2>External Links</h2>
            <p>WhatsApp and third-party tools linked from this site are governed by their own terms.</p>

            <h2>Contact</h2>
            <p>For questions about these terms, contact <?= e(BUSINESS_EMAIL) ?> or <?= e(BUSINESS_PHONE) ?>.</p>
        </article>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
