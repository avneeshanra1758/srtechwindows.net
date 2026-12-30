<?php
declare(strict_types=1);
$currentPage = $currentPage ?? 'home';
?>
<header class="site-header" id="site-header">
    <?php
    $headerMarquee = [
        'Premium UPVC Windows & Doors',
        'Free Site Discussion Available',
        'Serving Sultanpuri & Delhi NCR',
        'Sliding • Casement • French Doors',
        'Expert Installation Support',
        'Call ' . BUSINESS_PHONE,
        'WhatsApp Enquiry Welcome',
        'Customized Window Solutions',
    ];
    ?>
    <div class="header-marquee" aria-label="Latest highlights">
        <div class="header-marquee__track">
            <?php for ($m = 0; $m < 2; $m++): ?>
            <div class="header-marquee__group"<?= $m === 1 ? ' aria-hidden="true"' : '' ?>>
                <?php foreach ($headerMarquee as $item): ?>
                <span class="header-marquee__item">
                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                    <?= e($item) ?>
                </span>
                <?php endforeach; ?>
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <nav class="navbar" id="navbar" aria-label="Primary">
        <div class="container navbar__inner">
            <a href="<?= e(page_url('index.php')) ?>" class="navbar__logo" aria-label="<?= e(SITE_NAME) ?> home">
                <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="<?= e(SITE_NAME) ?> – Glass Design Elegance" width="220" height="64" class="navbar__logo-img">
            </a>

            <button type="button" class="navbar__toggle" id="nav-toggle" aria-expanded="false" aria-controls="nav-menu" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>

            <div class="navbar__menu" id="nav-menu">
                <div class="navbar__menu-head">
                    <div class="navbar__menu-brand">
                        <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="" width="140" height="40" class="navbar__menu-logo">
                        <div>
                            <strong>S.R TECH WINDOW</strong>
                            <span>UPVC Windows &amp; Doors</span>
                        </div>
                    </div>
                    <button type="button" class="navbar__close" id="nav-close" aria-label="Close menu">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <p class="navbar__menu-label">Navigate</p>
                <ul class="navbar__links">
                    <li><a href="<?= e(page_url('index.php')) ?>" class="<?= $currentPage === 'home' ? 'is-active' : '' ?>"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a></li>
                    <li><a href="<?= e(page_url('about.php')) ?>" class="<?= $currentPage === 'about' ? 'is-active' : '' ?>"><i class="fa-solid fa-building" aria-hidden="true"></i> About Us</a></li>
                    <li><a href="<?= e(page_url('services.php')) ?>" class="<?= $currentPage === 'services' ? 'is-active' : '' ?>"><i class="fa-solid fa-window-maximize" aria-hidden="true"></i> Our Services</a></li>
                    <li><a href="<?= e(page_url('locations.php')) ?>" class="<?= $currentPage === 'locations' ? 'is-active' : '' ?>"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Locations</a></li>
                    <li><a href="<?= e(page_url('gallery.php')) ?>" class="<?= $currentPage === 'gallery' ? 'is-active' : '' ?>"><i class="fa-solid fa-images" aria-hidden="true"></i> Gallery</a></li>
                    <li><a href="<?= e(page_url('contact.php')) ?>" class="<?= $currentPage === 'contact' ? 'is-active' : '' ?>"><i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact Us</a></li>
                </ul>
                <div class="navbar__actions">
                    <a href="<?= e(PHONE_URL) ?>" class="navbar__call-btn"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e(BUSINESS_PHONE) ?></a>
                    <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I would like a free quote.')) ?>" class="navbar__wa-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
                    <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary btn--sm navbar__cta">Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </nav>
    <div class="nav-overlay" id="nav-overlay" hidden></div>
</header>
