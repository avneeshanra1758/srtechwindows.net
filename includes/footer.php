<?php
declare(strict_types=1);
global $SERVICES, $SOCIAL_LINKS, $SERVICE_AREAS, $LOCATION_CATEGORIES;
require_once __DIR__ . '/locations-data.php';
?>
</main>

<footer class="site-footer">
    <div class="footer__cta-strip">
        <div class="container footer__cta-inner">
            <div>
                <p class="footer__cta-label">Ready to upgrade your windows?</p>
                <h2>Talk to S.R TECH WINDOW today</h2>
            </div>
            <div class="footer__cta-actions">
                <a href="<?= e(PHONE_URL) ?>" class="btn btn--white"><i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e(BUSINESS_PHONE) ?></a>
                <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I would like a free quote for UPVC windows.')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
            </div>
        </div>
    </div>

    <div class="container footer__grid">
        <div class="footer__brand">
            <a href="<?= e(page_url('index.php')) ?>" class="footer__logo">
                <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="<?= e(SITE_NAME) ?>" width="200" height="58">
            </a>
            <p class="footer__tag">
                <?= e(SITE_TAGLINE) ?>
            </p>
            <p>
                Premium UPVC window and door solutions for homes and commercial spaces in Sultanpuri and across New Delhi.
            </p>
            <div class="footer__social">
                <a href="<?= e($SOCIAL_LINKS['facebook']) ?>" aria-label="Facebook (placeholder)" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="<?= e($SOCIAL_LINKS['instagram']) ?>" aria-label="Instagram (placeholder)" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
                <a href="<?= e($SOCIAL_LINKS['youtube']) ?>" aria-label="YouTube (placeholder)" rel="noopener"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer__col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="<?= e(page_url('index.php')) ?>">Home</a></li>
                <li><a href="<?= e(page_url('about.php')) ?>">About Us</a></li>
                <li><a href="<?= e(page_url('services.php')) ?>">Our Services</a></li>
                <li><a href="<?= e(page_url('locations.php')) ?>">Locations</a></li>
                <li><a href="<?= e(page_url('gallery.php')) ?>">Gallery</a></li>
                <li><a href="<?= e(page_url('contact.php')) ?>">Contact Us</a></li>
                <li><a href="<?= e(page_url('privacy-policy.php')) ?>">Privacy Policy</a></li>
                <li><a href="<?= e(page_url('terms-and-conditions.php')) ?>">Terms &amp; Conditions</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h3>Our Services</h3>
            <ul>
                <?php foreach (array_slice($SERVICES, 0, 8) as $svc): ?>
                    <li><a href="<?= e(page_url('services/' . $svc['slug'] . '.php')) ?>"><?= e($svc['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer__col footer__contact">
            <h3>Get in Touch</h3>
            <ul>
                <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <span><?= e(BUSINESS_ADDRESS) ?></span></li>
                <li><a href="<?= e(PHONE_URL) ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i> <span><?= e(BUSINESS_PHONE) ?></span></a></li>
                <li><a href="<?= e(EMAIL_URL) ?>"><i class="fa-solid fa-envelope" aria-hidden="true"></i> <span><?= e(BUSINESS_EMAIL) ?></span></a></li>
                <li><i class="fa-regular fa-clock" aria-hidden="true"></i> <span><?= e(BUSINESS_HOURS) ?></span></li>
            </ul>
        </div>
    </div>

    <div class="footer__locations">
        <div class="container">
            <div class="footer__locations-head">
                <div>
                    <p class="footer__locations-label">Service Areas</p>
                    <h3>UPVC Windows &amp; Doors Across Delhi</h3>
                </div>
                <a href="<?= e(page_url('locations.php')) ?>" class="footer__locations-all">
                    View All Locations <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="footer__area-chips" aria-label="Primary service areas">
                <?php foreach ($SERVICE_AREAS as $area): ?>
                <a class="footer__area-chip" href="<?= e(page_url('locations.php')) ?>">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <?= e($area) ?>
                </a>
                <?php endforeach; ?>
                <a class="footer__area-chip footer__area-chip--more" href="<?= e(page_url('locations.php')) ?>">
                    <i class="fa-solid fa-map" aria-hidden="true"></i>
                    Other Delhi Areas
                </a>
            </div>

            <div class="footer__loc-grid">
                <?php foreach ($LOCATION_CATEGORIES as $cat): ?>
                <div class="footer__loc-group">
                    <h4>
                        <i class="fa-solid fa-window-maximize" aria-hidden="true"></i>
                        <?= e($cat['title']) ?>
                    </h4>
                    <ul>
                        <?php foreach ($cat['pages'] as $locPage): ?>
                        <li>
                            <a href="<?= e(page_url('locations/' . $locPage['slug'] . '.php')) ?>">
                                <?= e($locPage['title']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
            <div class="footer__bottom-links">
                <a href="<?= e(page_url('privacy-policy.php')) ?>">Privacy</a>
                <a href="<?= e(page_url('terms-and-conditions.php')) ?>">Terms</a>
                <a href="<?= e(page_url('contact.php')) ?>">Enquiry</a>
            </div>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/whatsapp.php'; ?>

<button type="button" class="back-to-top" id="back-to-top" aria-label="Back to top">
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
<script src="<?= e(asset_url('assets/js/main.js')) ?>?v=23" defer></script>
<script src="<?= e(asset_url('assets/js/animations.js')) ?>?v=23" defer></script>
</body>
</html>
