<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

$currentPage = '';
$seo = [
    'title' => 'Privacy Policy | S.R TECH WINDOW',
    'description' => 'Privacy policy for S.R TECH WINDOW website enquiries and contact information handling.',
    'canonical' => rtrim(SITE_URL, '/') . '/privacy-policy.php',
    'robots' => 'index, follow',
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--premium page-hero--compact" aria-label="Privacy policy hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/privacy-hero.jpg')) ?>"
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
            ['name' => 'Privacy Policy'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            Legal
        </span>
        <h1>Privacy <span>Policy</span></h1>
        <p>How S.R TECH WINDOW handles information shared through this website.</p>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <article class="prose prose--premium">
            <p>Last updated: <?= e(date('F j, Y')) ?></p>
            <p>S.R TECH WINDOW (“we”, “us”) respects your privacy. This page explains what information we collect through the website and how we use it.</p>

            <h2>Information We Collect</h2>
            <p>When you submit the enquiry form, we may collect your name, mobile number, email address, location, selected service and message content.</p>

            <h2>How We Use Information</h2>
            <ul>
                <li>To respond to your enquiry about UPVC windows and doors</li>
                <li>To contact you by phone, WhatsApp or email regarding your request</li>
                <li>To improve how we handle customer communication</li>
            </ul>

            <h2>Sharing of Information</h2>
            <p>We do not sell your personal information. Details shared with us are used for business communication related to your enquiry.</p>

            <h2>WhatsApp and Phone Contact</h2>
            <p>If you contact us through WhatsApp or phone, that conversation is handled directly on those platforms according to their own policies.</p>

            <h2>Data Security</h2>
            <p>We take reasonable care to protect enquiry information. No method of transmission over the internet is completely secure.</p>

            <h2>Your Choices</h2>
            <p>You may request updates or ask us not to contact you further by emailing <?= e(BUSINESS_EMAIL) ?> or calling <?= e(BUSINESS_PHONE) ?>.</p>

            <h2>Contact</h2>
            <p>S.R TECH WINDOW<br><?= e(BUSINESS_ADDRESS) ?><br><?= e(BUSINESS_EMAIL) ?><br><?= e(BUSINESS_PHONE) ?></p>
        </article>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
