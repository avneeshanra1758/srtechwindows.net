<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

$currentPage = 'about';
$seo = [
    'title' => 'About S.R TECH WINDOW | UPVC Windows Sultanpuri, New Delhi',
    'description' => 'Learn about S.R TECH WINDOW — UPVC window and door solutions from Sultanpuri, New Delhi. Modern designs, customized options and installation support.',
    'canonical' => rtrim(SITE_URL, '/') . '/about.php',
    'og_image' => 'assets/images/hero/about-hero.jpg',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => rtrim(SITE_URL, '/') . '/'],
        ['name' => 'About Us', 'url' => rtrim(SITE_URL, '/') . '/about.php'],
    ],
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--premium" aria-label="About page hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/about-hero.jpg')) ?>"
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
            ['name' => 'About Us'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-building" aria-hidden="true"></i>
            About S.R TECH WINDOW
        </span>
        <h1>Windows &amp; Doors Designed Around <span>Real Delhi Homes</span></h1>
        <p>
            A Sultanpuri-based UPVC window and door solutions business helping Delhi homes choose designs that fit their space, style and everyday use.
        </p>
        <div class="page-hero__actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary btn--hero">
                Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="<?= e(page_url('gallery.php')) ?>" class="btn btn--ghost-light btn--hero">
                <i class="fa-solid fa-images" aria-hidden="true"></i> View Our Work
            </a>
        </div>
        <div class="hero__trust">
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Sultanpuri Based</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Delhi NCR Focus</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Honest Guidance</span>
        </div>
    </div>
</section>

<section class="section about-premium" aria-labelledby="about-story-heading">
    <div class="about-premium__bg" aria-hidden="true"></div>
    <div class="container about-premium__inner">
        <div class="about-premium__grid">
            <div class="about-premium__media" data-animate>
                <div class="about-premium__blob about-premium__blob--tl" aria-hidden="true"></div>
                <div class="about-premium__blob about-premium__blob--bl" aria-hidden="true"></div>
                <figure class="about-premium__frame">
                    <img
                        src="<?= e(asset_url('assets/images/gallery/indian-couple-doors.jpg')) ?>"
                        alt="Indian homeowners reviewing premium UPVC doors with S.R TECH WINDOW"
                        width="900"
                        height="675"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="about-premium__badge">
                        <span class="about-premium__badge-icon" aria-hidden="true">
                            <i class="fa-solid fa-house"></i>
                        </span>
                        <span>Better Home, Brighter Future</span>
                    </figcaption>
                </figure>
            </div>

            <div class="about-premium__content" data-animate>
                <div class="about-premium__label">
                    <span>Who We Are</span>
                    <i aria-hidden="true"></i>
                </div>
                <h2 id="about-story-heading">
                    Modern Window Solutions Designed Around
                    <span class="about-premium__accent">Your Space</span>
                </h2>
                <p class="about-premium__lead">
                    S.R TECH WINDOW started with a simple idea: windows should make daily life more comfortable, not complicate it. Based in Sultanpuri, New Delhi, we help homeowners and commercial customers explore UPVC options with clear, practical guidance.
                </p>
                <ul class="about-premium__points">
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-house-chimney"></i></span>
                        <span>We do not push one design for every opening — balcony doors, bedroom casements and shopfront glass each need different thinking.</span>
                    </li>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-comments"></i></span>
                        <span>Our approach is conversational. We listen to how you use each room, then discuss suitable designs.</span>
                    </li>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                        <span>Support for new installations, upgrades and aftercare where needed across Delhi service areas.</span>
                    </li>
                </ul>
                <div class="about-premium__actions">
                    <a href="<?= e(page_url('services.php')) ?>" class="btn btn--primary">
                        Explore Our Services <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="<?= e(PHONE_URL) ?>" class="btn btn--outline about-premium__story">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e(BUSINESS_PHONE) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section why-premium" aria-labelledby="about-values-heading">
    <div class="why-premium__bg" aria-hidden="true"></div>
    <div class="why-premium__wave why-premium__wave--tl" aria-hidden="true"></div>
    <div class="why-premium__wave why-premium__wave--br" aria-hidden="true"></div>
    <div class="container why-premium__inner">
        <div class="why-premium__head" data-animate>
            <span class="why-premium__badge"><i class="fa-solid fa-handshake" aria-hidden="true"></i> What Guides Us</span>
            <h2 id="about-values-heading">Clear Advice. Careful Work. <span>Local Focus.</span></h2>
            <p>Every recommendation starts from your openings, lifestyle and locality — not a one-size catalogue push.</p>
        </div>

        <div class="why-premium__grid">
            <?php
            $values = [
                ['fa-handshake', 'Honest Recommendations', 'We explain options in plain language so you can decide with confidence — without pressure or exaggerated claims.', page_url('contact.php')],
                ['fa-ruler-combined', 'Space-First Thinking', 'Design suggestions start from your openings, furniture layout and how often you open each window.', page_url('services.php')],
                ['fa-map-location-dot', 'Delhi Service Focus', 'We serve Sultanpuri and nearby localities across New Delhi as target service areas, not claimed branch offices.', page_url('locations.php')],
                ['fa-gem', 'Premium Quality Focus', 'Carefully selected UPVC profiles and components chosen for durability and everyday comfort.', page_url('services.php')],
                ['fa-helmet-safety', 'Professional Installation', 'Expert fitting support so frames sit neatly and hardware works as intended.', page_url('services/upvc-window-installation.php')],
                ['fa-headset', 'Customer-First Support', 'Easy call and WhatsApp access for questions before, during and after your project discussion.', page_url('contact.php')],
            ];
            foreach ($values as $item):
            ?>
            <article class="why-card" data-animate>
                <div class="why-card__top">
                    <div class="why-card__icon" aria-hidden="true">
                        <i class="fa-solid <?= e($item[0]) ?>"></i>
                    </div>
                    <div class="why-card__copy">
                        <h3><?= e($item[1]) ?></h3>
                        <p><?= e($item[2]) ?></p>
                    </div>
                </div>
                <a class="why-card__link" href="<?= e($item[3]) ?>" aria-label="<?= e($item[1]) ?> — learn more">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="trust-bar trust-bar--pill" data-animate aria-label="Trust highlights">
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-gem"></i></span>
                <div class="trust-bar__text">
                    <strong>Premium Quality</strong>
                    <span>Products</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-headset"></i></span>
                <div class="trust-bar__text">
                    <strong>Expert Guidance</strong>
                    <span>&amp; Support</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-handshake"></i></span>
                <div class="trust-bar__text">
                    <strong>On-Time Service</strong>
                    <span>&amp; Long-Term Care</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section process-premium" aria-labelledby="about-process-heading">
    <div class="process-premium__bg" aria-hidden="true"></div>
    <div class="process-premium__wave" aria-hidden="true"></div>
    <div class="container process-premium__inner">
        <div class="process-premium__head" data-animate>
            <span class="process-premium__badge">How We Work</span>
            <h2 id="about-process-heading">From First Call to Finished Windows — A Simple <span class="process-premium__accent">Process</span></h2>
            <p>A clear path from conversation to installation, without unnecessary complexity.</p>
        </div>
        <ol class="process-premium__track">
            <?php
            $steps = [
                ['01', 'fa-comments', 'Share Requirements', 'Tell us about your space and window needs.'],
                ['02', 'fa-pencil-ruler', 'Discuss Designs', 'Explore suitable window and door options.'],
                ['03', 'fa-ruler-combined', 'Plan Details', 'Discuss dimensions, glass and finishes.'],
                ['04', 'fa-screwdriver-wrench', 'Installation', 'Professional fitting by our expert team.'],
                ['05', 'fa-shield-halved', 'Final Check', 'Review the finished work together.'],
            ];
            $stepCount = count($steps);
            foreach ($steps as $i => $step):
            ?>
            <li class="process-premium__item" data-animate>
                <article class="process-card">
                    <span class="process-card__num"><?= e($step[0]) ?></span>
                    <div class="process-card__icon" aria-hidden="true">
                        <i class="fa-solid <?= e($step[1]) ?>"></i>
                    </div>
                    <h3><?= e($step[2]) ?></h3>
                    <p><?= e($step[3]) ?></p>
                </article>
                <?php if ($i < $stepCount - 1): ?>
                <span class="process-premium__arrow" aria-hidden="true">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section section--navy cta-band cta-band--premium" aria-labelledby="about-cta-heading">
    <div class="container" data-animate>
        <span class="cta-band__eyebrow"><i class="fa-solid fa-star" aria-hidden="true"></i> Ready When You Are</span>
        <h2 id="about-cta-heading">Want to know if UPVC is right for your home?</h2>
        <p>Share a few photos or details and we will help you explore suitable window and door directions.</p>
        <div class="cta-actions">
            <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--white">Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--ghost-light"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e(BUSINESS_PHONE) ?></a>
            <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I would like to know more about your UPVC solutions.')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
