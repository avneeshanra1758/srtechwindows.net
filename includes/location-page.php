<?php
/**
 * Homepage-structured template for local SEO / location keyword pages
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/locations-data.php';

if (empty($locationSlug)) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

$pageMeta = get_location_page($locationSlug);
if (!$pageMeta) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

$content = build_location_content($pageMeta);
$service = get_service($pageMeta['service_slug']);
$relatedPages = [];
foreach ($LOCATION_CATEGORIES as $cat) {
    if ($cat['key'] === $pageMeta['category_key']) {
        $relatedPages = $cat['pages'];
        break;
    }
}

$currentPage = 'locations';
$seo = [
    'title' => $content['seo_title'],
    'description' => $content['seo_description'],
    'canonical' => rtrim(SITE_URL, '/') . '/locations/' . $pageMeta['slug'] . '.php',
    'og_image' => 'assets/images/services/' . $pageMeta['image'],
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => rtrim(SITE_URL, '/') . '/'],
        ['name' => 'Locations', 'url' => rtrim(SITE_URL, '/') . '/locations.php'],
        ['name' => $pageMeta['title'], 'url' => rtrim(SITE_URL, '/') . '/locations/' . $pageMeta['slug'] . '.php'],
    ],
];

require __DIR__ . '/header.php';
global $SERVICES, $SERVICE_AREAS;

$benefitIcons = ['fa-comments', 'fa-ruler-combined', 'fa-shield-halved', 'fa-map-location-dot', 'fa-screwdriver-wrench', 'fa-handshake'];
$benefitDescs = [
    'We keep recommendations honest, useful and matched to your openings and locality needs.',
    'Clear discussion of sizes, glass, mesh and finishing before you decide.',
    'Practical advice without fake guarantees or rushed pressure.',
    'Local focus from Sultanpuri with support across nearby Delhi areas.',
    'Ask questions freely before you decide on supply, installation or repair work.',
    'Customer-first guidance for homes, apartments and renovation projects.',
];
$extraBenefits = [
    ['Easy WhatsApp support', 'fa-headset', 'Ask questions freely before you decide on supply, installation or repair work.', page_url('contact.php')],
    ['No fake guarantees', 'fa-handshake', 'Honest expectations with clear next steps for your space.', wa_link($content['wa'])],
];
$h1Parts = preg_split('/\s+/', $pageMeta['title'], -1, PREG_SPLIT_NO_EMPTY) ?: [$pageMeta['title']];
$h1Lead = implode(' ', array_slice($h1Parts, 0, max(count($h1Parts) - 1, 1)));
$h1Tail = count($h1Parts) > 1 ? end($h1Parts) : '';
$focusLabel = $pageMeta['focus'] === 'sultanpuri' ? 'Sultanpuri' : 'Delhi';
$heroImage = asset_url('assets/images/services/' . $pageMeta['image']);
?>

<section class="hero hero--home loc-home-hero" aria-label="Hero">
    <div class="hero__media" data-hero-media>
        <img
            class="hero__fallback"
            src="<?= e(asset_url('assets/images/hero/hero-video-poster.jpg')) ?>"
            alt="<?= e($pageMeta['title']) ?> – S.R TECH WINDOW"
            width="1280"
            height="720"
            fetchpriority="high"
            decoding="async"
        >
        <video
            class="hero__video"
            autoplay
            muted
            loop
            playsinline
            webkit-playsinline
            preload="auto"
            poster="<?= e(asset_url('assets/images/hero/hero-video-poster.jpg')) ?>"
            aria-label="Premium UPVC windows and doors showcase video"
        >
            <source src="<?= e(asset_url('assets/videos/hero-home.mp4')) ?>?v=5" type="video/mp4">
        </video>
        <div class="hero__overlay" aria-hidden="true"></div>
    </div>

    <div class="container hero__layout">
        <div class="hero__copy">
            <?php render_breadcrumbs([
                ['name' => 'Home', 'url' => page_url('index.php')],
                ['name' => 'Locations', 'url' => page_url('locations.php')],
                ['name' => $pageMeta['category'], 'url' => page_url('locations.php') . '#' . $pageMeta['category_key']],
                ['name' => $pageMeta['title']],
            ]); ?>
            <span class="hero__badge">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <?= e($pageMeta['category']) ?> · <?= e($focusLabel) ?>
            </span>
            <h1>
                <?= e($h1Lead) ?><?php if ($h1Tail !== ''): ?><br>
                <span class="hero__highlight"><?= e($h1Tail) ?></span><?php endif; ?>
            </h1>
            <p class="hero__sub"><?= e($content['subheading']) ?></p>
            <div class="hero__actions">
                <a href="#enquiry" class="btn btn--primary btn--hero">
                    Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="<?= e(wa_link($content['wa'])) ?>" class="btn btn--ghost-light btn--hero" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
                </a>
            </div>
        </div>

        <aside class="hero-quote-card" aria-label="Get free quote form">
            <div class="hero-quote-card__head">
                <div class="hero-quote-card__icon" aria-hidden="true">
                    <i class="fa-solid fa-house"></i>
                </div>
                <div>
                    <h2>Get Free Quote</h2>
                    <p>Ask about <?= e($pageMeta['title']) ?>.</p>
                </div>
            </div>
            <form class="hero-quote-form" id="hero-quote-form" action="<?= e(page_url('forms/contact-submit.php')) ?>" method="post" novalidate>
                <div class="hp-field" aria-hidden="true">
                    <label for="website_url_hero">Website</label>
                    <input type="text" name="website_url" id="website_url_hero" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="message" value="Enquiry for <?= e($pageMeta['title']) ?> from location page hero form.">
                <input type="hidden" name="email" value="">

                <label class="hero-field">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <input type="text" name="full_name" placeholder="Your Name" required autocomplete="name">
                </label>
                <label class="hero-field">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <input type="tel" name="mobile" placeholder="Phone Number" required inputmode="numeric" autocomplete="tel">
                </label>
                <label class="hero-field">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <input type="text" name="location" placeholder="Your Location" required autocomplete="address-level2">
                </label>
                <div class="premium-select" data-premium-select>
                    <input type="hidden" name="service" value="<?= e($pageMeta['category']) ?>" required>
                    <button type="button" class="hero-field premium-select__trigger" aria-haspopup="listbox" aria-expanded="false">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        <span class="premium-select__label"><?= e($pageMeta['category']) ?></span>
                        <i class="fa-solid fa-chevron-down premium-select__caret" aria-hidden="true"></i>
                    </button>
                    <div class="premium-select__menu" role="listbox" hidden>
                        <button type="button" class="premium-select__option" role="option" data-value="<?= e($pageMeta['category']) ?>" aria-selected="true">
                            <?= e($pageMeta['category']) ?>
                        </button>
                        <?php foreach ($SERVICES as $svc): ?>
                            <?php if ($svc['title'] !== $pageMeta['category']): ?>
                            <button type="button" class="premium-select__option" role="option" data-value="<?= e($svc['title']) ?>">
                                <?= e($svc['title']) ?>
                            </button>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button type="submit" class="btn btn--primary btn--full btn--hero-submit">
                    Request a Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </aside>
    </div>
</section>

<section class="hero-features" aria-label="Key benefits">
    <div class="container hero-features__inner">
        <div class="hero-feature">
            <div class="hero-feature__icon"><i class="fa-solid fa-gem" aria-hidden="true"></i></div>
            <div>
                <h3>Premium Quality</h3>
                <p>Long-Lasting Performance</p>
            </div>
        </div>
        <div class="hero-feature">
            <div class="hero-feature__icon"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i></div>
            <div>
                <h3>Local Guidance</h3>
                <p>Sultanpuri &amp; Delhi Focus</p>
            </div>
        </div>
        <div class="hero-feature">
            <div class="hero-feature__icon"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></div>
            <div>
                <h3>Expert Support</h3>
                <p>Repair &amp; Installation Help</p>
            </div>
        </div>
    </div>
</section>

<section class="section about-premium" id="about-intro" aria-labelledby="loc-intro-heading">
    <div class="about-premium__bg" aria-hidden="true"></div>
    <div class="container about-premium__inner">
        <div class="about-premium__grid">
            <div class="about-premium__media" data-animate>
                <div class="about-premium__blob about-premium__blob--tl" aria-hidden="true"></div>
                <div class="about-premium__blob about-premium__blob--bl" aria-hidden="true"></div>
                <figure class="about-premium__frame">
                    <img
                        src="<?= e($heroImage) ?>"
                        alt="<?= e($pageMeta['category']) ?> solutions in Delhi"
                        width="900"
                        height="675"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="about-premium__badge">
                        <span class="about-premium__badge-icon" aria-hidden="true">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <span>Local Delhi Guidance</span>
                    </figcaption>
                </figure>
            </div>

            <div class="about-premium__content" data-animate>
                <div class="about-premium__label">
                    <span><?= e($pageMeta['category']) ?></span>
                    <i aria-hidden="true"></i>
                </div>
                <h2 id="loc-intro-heading">
                    Practical Guidance for
                    <span class="about-premium__accent"><?= e($pageMeta['title']) ?></span>
                </h2>
                <?php foreach ($content['content'] as $i => $para): ?>
                    <?php if ($i === 0): ?>
                        <p class="about-premium__lead"><?= e($para) ?></p>
                    <?php else: ?>
                        <p><?= e($para) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
                <ul class="about-premium__points">
                    <?php foreach (array_slice($content['benefits'], 0, 3) as $i => $benefit): ?>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true">
                            <i class="fa-solid <?= e($benefitIcons[$i] ?? 'fa-check') ?>"></i>
                        </span>
                        <span><?= e($benefit) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="about-premium__actions">
                    <?php if ($service): ?>
                    <a href="<?= e(page_url('services/' . $service['slug'] . '.php')) ?>" class="btn btn--primary">
                        View <?= e($service['title']) ?> Details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <?php endif; ?>
                    <a href="<?= e(page_url('gallery.php')) ?>" class="btn btn--outline about-premium__story">
                        <i class="fa-solid fa-play" aria-hidden="true"></i> View Our Work
                    </a>
                </div>
            </div>
        </div>

        <div class="trust-bar trust-bar--square" data-animate aria-label="Key benefits">
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                <div class="trust-bar__text">
                    <strong>Premium Quality</strong>
                    <span>Built to Last</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-comments"></i></span>
                <div class="trust-bar__text">
                    <strong>Clear Guidance</strong>
                    <span>Honest Advice</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                <div class="trust-bar__text">
                    <strong>Local Support</strong>
                    <span>Delhi Service Focus</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section why-premium" id="why-us" aria-labelledby="loc-why-heading">
    <div class="why-premium__bg" aria-hidden="true"></div>
    <div class="why-premium__wave why-premium__wave--tl" aria-hidden="true"></div>
    <div class="why-premium__wave why-premium__wave--br" aria-hidden="true"></div>
    <div class="why-premium__leaf why-premium__leaf--tl" aria-hidden="true"></div>
    <div class="why-premium__leaf why-premium__leaf--bl" aria-hidden="true"></div>
    <div class="why-premium__leaf why-premium__leaf--tr" aria-hidden="true"></div>
    <p class="why-premium__script" aria-hidden="true">Local Support</p>
    <div class="container why-premium__inner">
        <div class="why-premium__head" data-animate>
            <span class="why-premium__badge"><i class="fa-solid fa-window-maximize" aria-hidden="true"></i> Why Choose Us</span>
            <h2 id="loc-why-heading">Why Discuss This With <span>S.R TECH WINDOW?</span></h2>
            <p>Clear local advice from Sultanpuri for customers comparing <?= e(strtolower($pageMeta['category'])) ?> options across Delhi.</p>
        </div>

        <div class="why-premium__grid">
            <?php foreach ($content['benefits'] as $i => $benefit): ?>
            <article class="why-card" data-animate>
                <div class="why-card__top">
                    <div class="why-card__icon" aria-hidden="true">
                        <i class="fa-solid <?= e($benefitIcons[$i] ?? 'fa-check') ?>"></i>
                    </div>
                    <div class="why-card__copy">
                        <h3><?= e($benefit) ?></h3>
                        <p><?= e($benefitDescs[$i] ?? $benefitDescs[0]) ?></p>
                    </div>
                </div>
                <a class="why-card__link" href="<?= e(page_url('contact.php')) ?>" aria-label="<?= e($benefit) ?> — enquire">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
            <?php endforeach; ?>
            <?php
            $extraNeeded = max(0, 6 - count($content['benefits']));
            for ($i = 0; $i < $extraNeeded; $i++):
                $extra = $extraBenefits[$i] ?? ['Customer-first approach', 'fa-handshake', 'Ask questions freely before you decide.', page_url('contact.php')];
            ?>
            <article class="why-card" data-animate>
                <div class="why-card__top">
                    <div class="why-card__icon" aria-hidden="true">
                        <i class="fa-solid <?= e($extra[1]) ?>"></i>
                    </div>
                    <div class="why-card__copy">
                        <h3><?= e($extra[0]) ?></h3>
                        <p><?= e($extra[2]) ?></p>
                    </div>
                </div>
                <a class="why-card__link" href="<?= e($extra[3]) ?>"<?= str_contains((string) $extra[3], 'wa.me') ? ' target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="<?= e($extra[0]) ?>">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
            <?php endfor; ?>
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

<section class="section section--white" id="services">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Our Services</span>
            <h2>Explore Our UPVC Window &amp; Door Solutions</h2>
            <p>Related solutions you can also discuss with S.R TECH WINDOW while exploring <?= e($pageMeta['title']) ?>.</p>
        </div>
        <div class="services-grid">
            <?php foreach ($SERVICES as $svcItem): ?>
            <article class="service-card" data-animate>
                <div class="service-card__media">
                    <img
                        src="<?= e(asset_url('assets/images/services/' . $svcItem['image'])) ?>"
                        alt="<?= e($svcItem['title']) ?> – S.R TECH WINDOW Delhi"
                        width="640"
                        height="480"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div class="service-card__body">
                    <h3><?= e($svcItem['title']) ?></h3>
                    <p><?= e($svcItem['short']) ?></p>
                    <div class="service-card__actions">
                        <a class="btn btn--outline btn--sm" href="<?= e(page_url('services/' . $svcItem['slug'] . '.php')) ?>">Learn More</a>
                        <a class="btn btn--whatsapp btn--sm" href="<?= e(wa_link($svcItem['wa'])) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <p style="text-align:center;margin-top:2rem;">
            <a href="<?= e(page_url('services.php')) ?>" class="btn btn--primary">View All Services</a>
        </p>
    </div>
</section>

<section class="section section--muted" id="related-local">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Related Searches</span>
            <h2>More <?= e($pageMeta['category']) ?> Pages</h2>
            <p>Explore related local searches customers often use around this topic.</p>
        </div>
        <div class="services-grid location-links-grid">
            <?php foreach ($relatedPages as $rel): ?>
            <article class="service-card service-card--text service-card--premium<?= $rel['slug'] === $pageMeta['slug'] ? ' is-current' : '' ?>" data-animate>
                <div class="service-card__body">
                    <h3><?= e($rel['title']) ?></h3>
                    <p>Local guidance page from S.R TECH WINDOW for <?= e(strtolower($pageMeta['category'])) ?> in Delhi.</p>
                    <div class="service-card__actions">
                        <?php if ($rel['slug'] === $pageMeta['slug']): ?>
                            <span class="btn btn--primary btn--sm" aria-current="page">Current Page</span>
                        <?php else: ?>
                            <a class="btn btn--outline btn--sm" href="<?= e(page_url('locations/' . $rel['slug'] . '.php')) ?>">Read More</a>
                        <?php endif; ?>
                        <a class="btn btn--whatsapp btn--sm" href="<?= e(wa_link('Hello, I want details about ' . $rel['title'])) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--muted gallery-premium" id="gallery" aria-labelledby="gallery-heading">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Our Work</span>
            <h2 id="gallery-heading">Discover Our Window &amp; Door Work</h2>
            <p>A look at UPVC window and door styles we commonly work with for Delhi homes and apartments.</p>
        </div>
    </div>

    <?php
    $galleryRowLeft = [
        ['gallery/gallery-sliding.jpg', 'UPVC Sliding Windows'],
        ['gallery/gallery-casement.jpg', 'UPVC Casement Windows'],
        ['gallery/gallery-glass.jpg', 'Modern Glass Windows'],
        ['gallery/gallery-sliding-doors.jpg', 'UPVC Sliding Doors'],
        ['gallery/gallery-french.jpg', 'French Doors'],
        ['gallery/gallery-residential.jpg', 'Residential Window Installations'],
    ];
    $galleryRowRight = [
        ['gallery/indian-couple-doors.jpg', 'Home Door Upgrade'],
        ['gallery/indian-family-window.jpg', 'Bright Living Spaces'],
        ['services/sliding-windows-v2.jpg', 'Premium Sliding Windows'],
        ['services/tilt-turn-windows-v2.jpg', 'Tilt & Turn Windows'],
        ['services/bay-windows-v2.jpg', 'Bay & Combination Windows'],
        ['services/fixed-glass-windows-v2.jpg', 'Fixed Glass Windows'],
    ];
    $galleryRows = [
        'left' => $galleryRowLeft,
        'right' => $galleryRowRight,
    ];
    ?>

    <div class="gallery-marquee" data-gallery-marquee aria-label="Project gallery slider">
        <div class="gallery-marquee__viewport">
            <?php foreach ($galleryRows as $direction => $items): ?>
            <div class="gallery-marquee__row gallery-marquee__row--<?= e($direction) ?>" data-marquee="<?= e($direction) ?>">
                <div class="gallery-marquee__track">
                    <?php for ($dup = 0; $dup < 2; $dup++): ?>
                    <div class="gallery-marquee__group"<?= $dup === 1 ? ' aria-hidden="true"' : '' ?>>
                        <?php foreach ($items as $g):
                            $src = asset_url('assets/images/' . $g[0]);
                        ?>
                        <button type="button" class="gallery-item gallery-marquee__item">
                            <img
                                src="<?= e($src) ?>"
                                data-full="<?= e($src) ?>"
                                alt="<?= e($g[1]) ?> by S.R TECH WINDOW"
                                width="640"
                                height="480"
                                loading="lazy"
                                decoding="async"
                                draggable="false"
                            >
                            <span class="gallery-item__overlay"><?= e($g[1]) ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container">
        <p class="gallery-premium__cta">
            <a href="<?= e(page_url('gallery.php')) ?>" class="btn btn--outline">Open Full Gallery</a>
        </p>
    </div>
</section>

<section class="section process-premium" id="process" aria-labelledby="process-heading">
    <div class="process-premium__bg" aria-hidden="true"></div>
    <div class="process-premium__wave" aria-hidden="true"></div>
    <div class="container process-premium__inner">
        <div class="process-premium__head" data-animate>
            <span class="process-premium__badge">How It Works</span>
            <h2 id="process-heading">From Enquiry to Service – A Simple <span class="process-premium__accent">Process</span></h2>
            <p>A clear path from your first conversation to finished work — without unnecessary complexity.</p>
        </div>

        <ol class="process-premium__track">
            <?php
            $steps = [
                ['01', 'fa-comments', 'Share Your Requirements', 'Tell us about the rooms, issues or window type you need.'],
                ['02', 'fa-pencil-ruler', 'Discuss Options', 'Compare suitable designs and practical repair or upgrade choices.'],
                ['03', 'fa-ruler-combined', 'Plan Details', 'Talk sizes, glass, mesh, sealing and site needs.'],
                ['04', 'fa-screwdriver-wrench', 'Installation / Service', 'Proceed with the agreed work plan.'],
                ['05', 'fa-shield-halved', 'Final Check', 'Review finishing and everyday operation.'],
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

        <div class="trust-bar trust-bar--pill" data-animate aria-label="Process benefits">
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

<section class="section testimonials-premium" id="testimonials" aria-labelledby="testimonials-heading">
    <div class="testimonials-premium__bg" aria-hidden="true"></div>
    <div class="container testimonials-premium__inner">
        <div class="testimonials-premium__head" data-animate>
            <span class="testimonials-premium__badge">Feedback</span>
            <h2 id="testimonials-heading">What Customers Say About <span>S.R TECH WINDOW</span></h2>
            <p>Real conversations start with clear guidance. These are demo testimonials — replace with verified customer feedback when ready.</p>
        </div>

        <div class="testimonials-premium__slider" data-animate>
            <button type="button" class="testimonials-premium__nav testimonials-premium__nav--prev" aria-label="Previous testimonial">
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="testimonials-premium__nav testimonials-premium__nav--next" aria-label="Next testimonial">
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>

            <div class="swiper testimonials-swiper">
                <div class="swiper-wrapper">
                    <?php
                    $demos = [
                        ['RS', 'Rahul Sharma', 'Sultanpuri', 'Homeowner', 'We discussed sliding window options for our flat and found the guidance clear and practical for our balcony and bedrooms.'],
                        ['PK', 'Priya Kapoor', 'Rohini', 'Apartment Owner', 'Helpful conversation about casement vs sliding designs. They explained which style suits smaller rooms better.'],
                        ['AV', 'Amit Verma', 'Nangloi', 'Local Enquiry', 'Asked about mosquito mesh and sealing for older windows. The response was simple, honest and easy to follow.'],
                        ['NS', 'Neha Singh', 'Mangolpuri', 'Renovation Project', 'Looking to upgrade French doors for more light. Got useful design options without pressure to buy immediately.'],
                        ['MK', 'Mohit Kumar', 'Kirari', 'New Installation', 'Wanted durable UPVC windows for a new floor. Clear talk about profiles, glass and installation steps.'],
                        ['SG', 'Sneha Gupta', 'Paschim Vihar', 'Noise Concern', 'Street noise was our main issue. They explained sound-focused window options in a way we could understand.'],
                    ];
                    foreach ($demos as $demo):
                    ?>
                    <div class="swiper-slide">
                        <article class="testimonial-card">
                            <div class="testimonial-card__top">
                                <div class="testimonial-card__stars" aria-label="5 star rating">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                            <blockquote>“<?= e($demo[4]) ?>”</blockquote>
                            <footer class="testimonial-card__foot">
                                <span class="testimonial-card__avatar" aria-hidden="true"><?= e($demo[0]) ?></span>
                                <div class="testimonial-card__meta">
                                    <cite><?= e($demo[1]) ?></cite>
                                    <span><?= e($demo[2]) ?> · <?= e($demo[3]) ?></span>
                                </div>
                            </footer>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="testimonials-premium__pagination swiper-pagination"></div>
        </div>
    </div>
</section>

<section class="section section--muted" id="faq">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">FAQ</span>
            <h2>Frequently Asked Questions</h2>
            <p>Straight answers about <?= e($pageMeta['title']) ?> and related local support.</p>
        </div>
        <div class="faq-list">
            <?php foreach ($content['faqs'] as $i => $faq): ?>
            <div class="faq-item<?= $i === 0 ? ' is-open' : '' ?>">
                <button type="button" class="faq-item__btn" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                    <?= e($faq[0]) ?>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="faq-item__panel">
                    <p><?= e($faq[1]) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--muted" id="service-areas">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Service Areas</span>
            <h2>UPVC Window Solutions Across Delhi</h2>
            <p>Based in Sultanpuri, we support enquiries across nearby localities and other Delhi areas.</p>
        </div>
        <div class="areas-grid areas-grid--premium">
            <?php foreach ($SERVICE_AREAS as $area): ?>
                <div class="area-card" data-animate><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span><?= e($area) ?></span></div>
            <?php endforeach; ?>
            <div class="area-card" data-animate><i class="fa-solid fa-map" aria-hidden="true"></i><span>Other areas of Delhi</span></div>
        </div>
    </div>
</section>

<section class="section section--navy cta-band cta-band--premium" id="final-cta">
    <div class="container" data-animate>
        <span class="cta-band__eyebrow"><i class="fa-solid fa-comments" aria-hidden="true"></i> Local Support</span>
        <h2>Need help with <?= e($pageMeta['title']) ?>?</h2>
        <p>Call or WhatsApp S.R TECH WINDOW for practical guidance from Sultanpuri, New Delhi.</p>
        <div class="cta-actions">
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--white"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call Now</a>
            <a href="<?= e(wa_link($content['wa'])) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<section class="section home-contact" id="enquiry" aria-labelledby="loc-contact-heading">
    <div class="home-contact__bg" aria-hidden="true"></div>
    <div class="container home-contact__inner">
        <div class="section__head" data-animate>
            <span class="section__label">Contact</span>
            <h2 id="loc-contact-heading">Let’s Talk About Your <span>Project</span></h2>
            <p>Mention “<?= e($pageMeta['title']) ?>” in your message for faster help during working hours.</p>
        </div>

        <div class="home-contact__grid">
            <aside class="home-contact__info" data-animate>
                <div class="home-contact__info-top">
                    <div class="home-contact__brand-icon" aria-hidden="true">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div>
                        <p class="home-contact__eyebrow">Visit / Reach Us</p>
                        <h3><?= e(SITE_NAME) ?></h3>
                    </div>
                </div>

                <ul class="home-contact__list">
                    <li>
                        <span class="home-contact__li-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong>Address</strong>
                            <span><?= e(BUSINESS_ADDRESS) ?></span>
                        </div>
                    </li>
                    <li>
                        <span class="home-contact__li-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                        <div>
                            <strong>Phone</strong>
                            <a href="<?= e(PHONE_URL) ?>"><?= e(BUSINESS_PHONE) ?></a>
                        </div>
                    </li>
                    <li>
                        <span class="home-contact__li-icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
                        <div>
                            <strong>Email</strong>
                            <a href="<?= e(EMAIL_URL) ?>"><?= e(BUSINESS_EMAIL) ?></a>
                        </div>
                    </li>
                    <li>
                        <span class="home-contact__li-icon" aria-hidden="true"><i class="fa-regular fa-clock"></i></span>
                        <div>
                            <strong>Working Hours</strong>
                            <span><?= e(BUSINESS_HOURS) ?></span>
                        </div>
                    </li>
                </ul>

                <div class="home-contact__info-actions">
                    <a class="btn btn--whatsapp btn--full" href="<?= e(wa_link($content['wa'])) ?>" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
                    </a>
                    <a class="btn btn--ghost-light btn--full home-contact__call" href="<?= e(PHONE_URL) ?>">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e(BUSINESS_PHONE) ?>
                    </a>
                </div>
            </aside>

            <div class="home-contact__form" data-animate>
                <div class="home-contact__form-head">
                    <div class="home-contact__form-icon" aria-hidden="true">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3>Get Free Quote</h3>
                        <p>Tell us about your project — we’ll guide you during working hours.</p>
                    </div>
                </div>

                <form class="home-contact-form" id="enquiry-form" action="<?= e(page_url('forms/contact-submit.php')) ?>" method="post" novalidate>
                    <div class="hp-field" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="home-contact-form__row">
                        <label class="hero-field">
                            <i class="fa-regular fa-user" aria-hidden="true"></i>
                            <input type="text" name="full_name" id="full_name" placeholder="Full Name *" required autocomplete="name">
                        </label>
                        <label class="hero-field">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <input type="tel" name="mobile" id="mobile" placeholder="Mobile Number *" required inputmode="numeric" autocomplete="tel">
                        </label>
                    </div>

                    <div class="home-contact-form__row">
                        <label class="hero-field">
                            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                            <input type="email" name="email" id="email" placeholder="Email Address (optional)" autocomplete="email">
                        </label>
                        <label class="hero-field">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <input type="text" name="location" id="location" placeholder="Your Location *" required autocomplete="address-level2">
                        </label>
                    </div>

                    <div class="premium-select" data-premium-select>
                        <input type="hidden" name="service" id="service" value="<?= e($pageMeta['category']) ?>" required>
                        <button type="button" class="hero-field premium-select__trigger" aria-haspopup="listbox" aria-expanded="false">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                            <span class="premium-select__label"><?= e($pageMeta['category']) ?></span>
                            <i class="fa-solid fa-chevron-down premium-select__caret" aria-hidden="true"></i>
                        </button>
                        <div class="premium-select__menu" role="listbox" hidden>
                            <button type="button" class="premium-select__option" role="option" data-value="<?= e($pageMeta['category']) ?>" aria-selected="true">
                                <?= e($pageMeta['category']) ?>
                            </button>
                            <?php foreach ($SERVICES as $svc): ?>
                                <?php if ($svc['title'] !== $pageMeta['category']): ?>
                                <button type="button" class="premium-select__option" role="option" data-value="<?= e($svc['title']) ?>">
                                    <?= e($svc['title']) ?>
                                </button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <label class="hero-field hero-field--textarea">
                        <i class="fa-regular fa-message" aria-hidden="true"></i>
                        <textarea name="message" id="message" placeholder="Tell us about your windows or doors requirement *" required rows="4">I am enquiring about <?= e($pageMeta['title']) ?>.</textarea>
                    </label>

                    <button type="submit" class="btn btn--primary btn--full btn--hero-submit">
                        Submit Enquiry <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                    <p class="home-contact-form__note">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        Your details stay private. We only use them to respond to your enquiry.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
