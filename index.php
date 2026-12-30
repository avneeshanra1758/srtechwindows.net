<?php
declare(strict_types=1);

$currentPage = 'home';
$seo = [
    'title' => 'UPVC Windows in Sultanpuri | S.R TECH WINDOW New Delhi',
    'description' => 'S.R TECH WINDOW offers premium UPVC window and door solutions in Sultanpuri, New Delhi. Sliding windows, casement windows, UPVC doors, installation and maintenance across Delhi.',
    'canonical' => null,
    'og_image' => 'assets/images/hero/hero-home.jpg',
];

require_once __DIR__ . '/includes/config.php';
$seo['canonical'] = rtrim(SITE_URL, '/') . '/';
require __DIR__ . '/includes/header.php';
global $SERVICES;
?>

<section class="hero hero--home" aria-label="Hero">
    <div class="hero__media" data-hero-media>
        <img
            class="hero__fallback"
            src="<?= e(asset_url('assets/images/hero/hero-video-poster.jpg')) ?>"
            alt="Modern premium home with large UPVC windows and glass doors"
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
            <span class="hero__badge">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                Premium UPVC Solutions
            </span>
            <h1>
                Upgrade Your Home with<br>
                <span class="hero__highlight">Premium UPVC Windows &amp; Doors</span>
            </h1>
            <p class="hero__sub">
                Bring more comfort, natural light and modern style into your space with thoughtfully designed UPVC window and door solutions.
            </p>
            <div class="hero__actions">
                <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary btn--hero">
                    Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="<?= e(page_url('services.php')) ?>" class="btn btn--ghost-light btn--hero">
                    <i class="fa-solid fa-play" aria-hidden="true"></i> Explore Products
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
                    <p>Let’s bring your dream home to life.</p>
                </div>
            </div>
            <form class="hero-quote-form" id="hero-quote-form" action="<?= e(page_url('forms/contact-submit.php')) ?>" method="post" novalidate>
                <div class="hp-field" aria-hidden="true">
                    <label for="website_url_hero">Website</label>
                    <input type="text" name="website_url" id="website_url_hero" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="message" value="Homepage hero quote request for UPVC windows and doors.">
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
                    <input type="hidden" name="service" value="" required>
                    <button type="button" class="hero-field premium-select__trigger" aria-haspopup="listbox" aria-expanded="false">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        <span class="premium-select__label">Select Service</span>
                        <i class="fa-solid fa-chevron-down premium-select__caret" aria-hidden="true"></i>
                    </button>
                    <div class="premium-select__menu" role="listbox" hidden>
                        <?php foreach ($SERVICES as $service): ?>
                            <button type="button" class="premium-select__option" role="option" data-value="<?= e($service['title']) ?>">
                                <?= e($service['title']) ?>
                            </button>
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
            <div class="hero-feature__icon"><i class="fa-solid fa-volume-xmark" aria-hidden="true"></i></div>
            <div>
                <h3>Noise Reduction</h3>
                <p>Peaceful Living</p>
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

<section class="section about-premium" id="about-intro" aria-labelledby="about-intro-heading">
    <div class="about-premium__bg" aria-hidden="true"></div>
    <div class="container about-premium__inner">
        <div class="about-premium__grid">
            <div class="about-premium__media" data-animate>
                <div class="about-premium__blob about-premium__blob--tl" aria-hidden="true"></div>
                <div class="about-premium__blob about-premium__blob--bl" aria-hidden="true"></div>
                <figure class="about-premium__frame">
                    <img
                        src="<?= e(asset_url('assets/images/about/about-family-window.jpg')) ?>"
                        alt="Happy Indian family looking out through a premium UPVC window in a bright modern home"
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
                    <span>About S.R TECH WINDOW</span>
                    <i aria-hidden="true"></i>
                </div>
                <h2 id="about-intro-heading">
                    Modern Window Solutions Designed Around
                    <span class="about-premium__accent">Your Space</span>
                </h2>
                <p class="about-premium__lead">
                    At S.R TECH WINDOW, we believe windows and doors shape how your home looks, feels and functions — so every solution is planned around your space, light and lifestyle.
                </p>
                <ul class="about-premium__points">
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-house-chimney"></i></span>
                        <span>UPVC window and door solutions for modern homes, apartments and commercial spaces.</span>
                    </li>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-gem"></i></span>
                        <span>From stylish sliding windows to customized glass — designs matched to your requirements.</span>
                    </li>
                    <li>
                        <span class="about-premium__point-icon" aria-hidden="true"><i class="fa-solid fa-handshake"></i></span>
                        <span>Support for new installations or upgrades to your existing windows and doors.</span>
                    </li>
                </ul>
                <div class="about-premium__actions">
                    <a href="<?= e(page_url('about.php')) ?>" class="btn btn--primary">
                        Know More About Us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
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
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-volume-xmark"></i></span>
                <div class="trust-bar__text">
                    <strong>Noise Reduction</strong>
                    <span>Peaceful Living</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <span class="trust-bar__icon" aria-hidden="true"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                <div class="trust-bar__text">
                    <strong>Expert Installation</strong>
                    <span>Professional Service</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section why-premium" id="why-us" aria-labelledby="why-us-heading">
    <div class="why-premium__bg" aria-hidden="true"></div>
    <div class="why-premium__wave why-premium__wave--tl" aria-hidden="true"></div>
    <div class="why-premium__wave why-premium__wave--br" aria-hidden="true"></div>
    <div class="why-premium__leaf why-premium__leaf--tl" aria-hidden="true"></div>
    <div class="why-premium__leaf why-premium__leaf--bl" aria-hidden="true"></div>
    <div class="why-premium__leaf why-premium__leaf--tr" aria-hidden="true"></div>
    <p class="why-premium__script" aria-hidden="true">Premium UPVC</p>
    <div class="container why-premium__inner">
        <div class="why-premium__head" data-animate>
            <span class="why-premium__badge"><i class="fa-solid fa-window-maximize" aria-hidden="true"></i> Why Choose Us</span>
            <h2 id="why-us-heading">Why Choose <span>S.R TECH WINDOW?</span></h2>
            <p>Premium quality, innovative design, and expert installation — built around what you need for a better, brighter and more comfortable home.</p>
        </div>

        <div class="why-premium__grid">
            <?php
            $why = [
                ['fa-gem', 'Modern Designs', 'Stylish and contemporary designs that complement your space.', page_url('services.php')],
                ['fa-gears', 'Customized Solutions', 'Tailor-made window and door solutions for your specific needs.', page_url('contact.php')],
                ['fa-shield-halved', 'Premium Quality Materials', 'Carefully selected UPVC profiles and components.', page_url('about.php')],
                ['fa-helmet-safety', 'Professional Installation', 'Expert installation support for a perfect finish.', page_url('services/upvc-window-installation.php')],
                ['fa-headset', 'Customer-Focused Approach', 'Your satisfaction is our priority with dedicated support.', page_url('contact.php')],
                ['fa-border-all', 'Complete Window Solutions', 'Explore a full range of windows, doors, glass and maintenance solutions.', page_url('services.php')],
            ];
            foreach ($why as $item):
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

<section class="section section--white" id="services">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Our Services</span>
            <h2>Explore Our UPVC Window &amp; Door Solutions</h2>
            <p>From sliding and casement windows to doors, mesh fittings, installation and care — browse the solutions we offer in Delhi.</p>
        </div>
        <div class="services-grid">
            <?php foreach ($SERVICES as $service): ?>
            <article class="service-card">
                <div class="service-card__media">
                    <img
                        src="<?= e(asset_url('assets/images/services/' . $service['image'])) ?>"
                        alt="<?= e($service['title']) ?> – S.R TECH WINDOW Delhi"
                        width="640"
                        height="480"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div class="service-card__body">
                    <h3><?= e($service['title']) ?></h3>
                    <p><?= e($service['short']) ?></p>
                    <div class="service-card__actions">
                        <a class="btn btn--outline btn--sm" href="<?= e(page_url('services/' . $service['slug'] . '.php')) ?>">Learn More</a>
                        <a class="btn btn--whatsapp btn--sm" href="<?= e(wa_link($service['wa'])) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a>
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
            <h2 id="process-heading">From Enquiry to Installation – A Simple <span class="process-premium__accent">Process</span></h2>
            <p>A clear path from your first conversation to finished windows — without unnecessary complexity.</p>
        </div>

        <ol class="process-premium__track">
            <?php
            $steps = [
                ['01', 'fa-comments', 'Share Your Requirements', 'Tell us about your space and window requirements.'],
                ['02', 'fa-pencil-ruler', 'Discuss Design Options', 'Explore suitable window and door designs.'],
                ['03', 'fa-ruler-combined', 'Measurements & Planning', 'Discuss dimensions and project requirements.'],
                ['04', 'fa-screwdriver-wrench', 'Installation', 'Professional installation by our expert team.'],
                ['05', 'fa-shield-halved', 'Final Inspection', 'Review the completed work and ensure 100% satisfaction.'],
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
            <p>Straight answers to common questions about UPVC windows and doors in Delhi.</p>
        </div>
        <div class="faq-list">
            <?php
            $faqs = [
                ['What are UPVC windows?', 'UPVC windows are made from unplasticised polyvinyl chloride frames paired with glass panels. They are widely used in Indian homes because they are durable, low-maintenance and available in many modern designs.'],
                ['What are the benefits of UPVC sliding windows?', 'Sliding windows save swing space, open smoothly along a track and work well in apartments where rooms are compact. They also pair nicely with mosquito mesh options.'],
                ['Which UPVC window design is suitable for my home?', 'It depends on your opening size, ventilation needs, privacy and facade style. Sliding, casement, tilt & turn and fixed glass each suit different rooms — we help you compare options before you decide.'],
                ['Are UPVC windows suitable for Delhi weather?', 'Yes, quality UPVC systems are commonly chosen for Delhi homes because they handle heat, dust and monsoon conditions well when correctly installed and sealed.'],
                ['Do you provide customized UPVC windows?', 'Yes. We discuss measurements, profile options, glass type and finish so the windows can be tailored to your openings and preferences.'],
                ['Do you provide UPVC window installation?', 'Yes. Installation support is available so frames are fitted neatly and hardware works as intended.'],
                ['Can existing UPVC windows be repaired?', 'Often yes. Issues like rollers, locks, hinges or alignment can usually be assessed and repaired depending on the condition of the existing system.'],
                ['Do you provide mosquito mesh windows?', 'Yes. Mosquito mesh can be added with many window and door designs to help keep insects out while allowing airflow.'],
                ['What is the difference between double glazed and single glazed windows?', 'Single glazing uses one glass pane. Double glazing uses two panes with a gap between them, which can help with comfort and reducing outside noise compared with single glass.'],
                ['How can I request a quotation?', 'Call us, message on WhatsApp, or fill the enquiry form with your service interest and location. We will discuss requirements and share suitable options.'],
            ];
            foreach ($faqs as $i => $faq):
            ?>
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

<section class="section section--navy cta-band" id="final-cta">
    <div class="container" data-animate>
        <h2>Planning to Upgrade Your Windows?</h2>
        <p>Let's discuss your requirements and explore the right UPVC window and door solutions for your space.</p>
        <div class="cta-actions">
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--white"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call Now</a>
            <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I am planning to upgrade my windows and would like a free quote.')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<section class="section home-contact" id="contact" aria-labelledby="home-contact-heading">
    <div class="home-contact__bg" aria-hidden="true"></div>
    <div class="container home-contact__inner">
        <div class="section__head" data-animate>
            <span class="section__label">Contact</span>
            <h2 id="home-contact-heading">Let’s Talk About Your <span>Project</span></h2>
            <p>Share a few details or message us directly — we’ll help you explore the right UPVC window and door options.</p>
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
                    <a class="btn btn--whatsapp btn--full" href="<?= e(wa_link('Hello, I would like to discuss my UPVC window project.')) ?>" target="_blank" rel="noopener noreferrer">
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
                        <input type="hidden" name="service" id="service" value="" required>
                        <button type="button" class="hero-field premium-select__trigger" aria-haspopup="listbox" aria-expanded="false">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                            <span class="premium-select__label">Select Service *</span>
                            <i class="fa-solid fa-chevron-down premium-select__caret" aria-hidden="true"></i>
                        </button>
                        <div class="premium-select__menu" role="listbox" hidden>
                            <?php foreach ($SERVICES as $service): ?>
                                <button type="button" class="premium-select__option" role="option" data-value="<?= e($service['title']) ?>">
                                    <?= e($service['title']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <label class="hero-field hero-field--textarea">
                        <i class="fa-regular fa-message" aria-hidden="true"></i>
                        <textarea name="message" id="message" placeholder="Tell us about your windows or doors requirement *" required rows="4"></textarea>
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

<?php require __DIR__ . '/includes/footer.php'; ?>
