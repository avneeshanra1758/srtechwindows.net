<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
global $SERVICES;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$formStatus = $_SESSION['form_status'] ?? '';
$formMessage = $_SESSION['form_message'] ?? '';
unset($_SESSION['form_status'], $_SESSION['form_message']);

$currentPage = 'contact';
$seo = [
    'title' => 'Contact S.R TECH WINDOW | UPVC Windows Sultanpuri Delhi',
    'description' => 'Contact S.R TECH WINDOW in Sultanpuri, New Delhi for UPVC window quotes. Call +91 8743091067 or WhatsApp. Working hours 9 AM – 8 PM.',
    'canonical' => rtrim(SITE_URL, '/') . '/contact.php',
    'og_image' => 'assets/images/hero/contact-hero.jpg',
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--premium page-hero--contact" aria-label="Contact page hero">
    <div class="page-hero__media" aria-hidden="true">
        <img
            src="<?= e(asset_url('assets/images/hero/contact-hero.jpg')) ?>"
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
            ['name' => 'Contact Us'],
        ]); ?>
        <span class="page-hero__badge">
            <i class="fa-solid fa-comments" aria-hidden="true"></i>
            Free Quote Discussion
        </span>
        <h1>Let’s Talk About Your <span>Project</span></h1>
        <p>
            Reach out for UPVC window and door enquiries across Sultanpuri and nearby New Delhi areas.
        </p>
        <div class="page-hero__actions">
            <a href="<?= e(PHONE_URL) ?>" class="btn btn--primary btn--hero">
                <i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e(BUSINESS_PHONE) ?>
            </a>
            <a href="<?= e(wa_link('Hello S.R TECH WINDOW, I would like a free quote for UPVC windows.')) ?>" class="btn btn--ghost-light btn--hero" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
            </a>
        </div>
        <div class="hero__trust">
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> <?= e(BUSINESS_HOURS) ?></span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Free Quote Discussion</span>
            <span class="hero__trust-item"><i class="fa-solid fa-check" aria-hidden="true"></i> Sultanpuri, New Delhi</span>
        </div>
    </div>
</section>

<section class="section contact-premium-page contact-premium-page--lift" aria-labelledby="contact-enquiry-heading">
    <div class="contact-premium-page__bg" aria-hidden="true"></div>
    <div class="container contact-shell">
        <div class="contact-shell__head" data-animate>
            <span class="section__label">Get in Touch</span>
            <h2 id="contact-enquiry-heading">Send Your Enquiry — We’ll Guide You Clearly</h2>
            <p>Share a few details about your space. Prefer a faster chat? Call or WhatsApp anytime during working hours.</p>
        </div>

        <div class="contact-grid contact-grid--shell">
            <aside class="contact-info contact-info--shell" data-animate>
                <div class="contact-info__banner">
                    <img
                        src="<?= e(asset_url('assets/images/contact/contact-side.jpg')) ?>"
                        alt="Customers reviewing UPVC window options with S.R TECH WINDOW"
                        width="640"
                        height="360"
                        loading="lazy"
                        decoding="async"
                    >
                    <div class="contact-info__banner-copy">
                        <span>S.R TECH WINDOW</span>
                        <strong>Sultanpuri, New Delhi</strong>
                    </div>
                </div>

                <div class="contact-info__body">
                    <p class="contact-info__eyebrow">Visit / Reach Us</p>
                    <h3><?= e(SITE_NAME) ?></h3>
                    <ul>
                        <li>
                            <span class="contact-info__li-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                            <div>
                                <strong>Address</strong>
                                <span><?= e(BUSINESS_ADDRESS) ?></span>
                            </div>
                        </li>
                        <li>
                            <span class="contact-info__li-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                            <div>
                                <strong>Phone</strong>
                                <a href="<?= e(PHONE_URL) ?>"><?= e(BUSINESS_PHONE) ?></a>
                            </div>
                        </li>
                        <li>
                            <span class="contact-info__li-icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
                            <div>
                                <strong>Email</strong>
                                <a href="<?= e(EMAIL_URL) ?>"><?= e(BUSINESS_EMAIL) ?></a>
                            </div>
                        </li>
                        <li>
                            <span class="contact-info__li-icon" aria-hidden="true"><i class="fa-regular fa-clock"></i></span>
                            <div>
                                <strong>Working Hours</strong>
                                <span><?= e(BUSINESS_HOURS) ?></span>
                            </div>
                        </li>
                    </ul>

                    <div class="contact-info__actions">
                        <a class="btn btn--whatsapp btn--full" href="<?= e(wa_link('Hello S.R TECH WINDOW, I would like a free quote for UPVC windows.')) ?>" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
                        </a>
                        <a class="btn btn--outline btn--full" href="<?= e(PHONE_URL) ?>">
                            <i class="fa-solid fa-phone"></i> Click to Call
                        </a>
                    </div>
                </div>
            </aside>

            <div class="contact-form contact-form--shell" id="enquiry-form-wrap" data-animate>
                <div class="contact-form__head">
                    <div class="contact-form__icon" aria-hidden="true">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div>
                        <h3>Get Free Quote</h3>
                        <p>Tell us about your project — we’ll guide you.</p>
                    </div>
                </div>

                <?php if ($formStatus === 'success'): ?>
                    <div class="form-alert form-alert--success" role="status"><?= e($formMessage) ?></div>
                <?php elseif ($formStatus === 'error'): ?>
                    <div class="form-alert form-alert--error" role="alert">
                        <?= e($formMessage) ?>
                        <br><a href="<?= e(wa_link('Hello, my website enquiry form failed. Please help with a quote.')) ?>" target="_blank" rel="noopener noreferrer">Message us on WhatsApp instead</a>
                    </div>
                <?php endif; ?>

                <form class="contact-shell-form" id="enquiry-form" action="<?= e(page_url('forms/contact-submit.php')) ?>" method="post" novalidate>
                    <div class="hp-field" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="contact-shell-form__row">
                        <label class="hero-field">
                            <i class="fa-regular fa-user" aria-hidden="true"></i>
                            <input type="text" name="full_name" id="full_name" placeholder="Full Name *" required autocomplete="name">
                        </label>
                        <label class="hero-field">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <input type="tel" name="mobile" id="mobile" placeholder="Mobile Number *" required inputmode="numeric" autocomplete="tel">
                        </label>
                    </div>

                    <div class="contact-shell-form__row">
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
                    <p class="contact-shell-form__note">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        Your details stay private. We only use them to respond to your enquiry.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section section--white contact-quick-section">
    <div class="container">
        <div class="section__head" data-animate>
            <span class="section__label">Quick Help</span>
            <h2>Prefer a Faster Conversation?</h2>
            <p>Choose the channel that suits you best — we are happy to guide you either way.</p>
        </div>
        <div class="contact-quick-grid">
            <a class="contact-quick" href="<?= e(PHONE_URL) ?>" data-animate>
                <span class="contact-quick__icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                <strong>Call Us</strong>
                <span><?= e(BUSINESS_PHONE) ?></span>
            </a>
            <a class="contact-quick" href="<?= e(wa_link('Hello S.R TECH WINDOW, I would like a free quote.')) ?>" target="_blank" rel="noopener noreferrer" data-animate>
                <span class="contact-quick__icon contact-quick__icon--wa" aria-hidden="true"><i class="fa-brands fa-whatsapp"></i></span>
                <strong>WhatsApp</strong>
                <span>Quick message support</span>
            </a>
            <a class="contact-quick" href="<?= e(EMAIL_URL) ?>" data-animate>
                <span class="contact-quick__icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
                <strong>Email</strong>
                <span><?= e(BUSINESS_EMAIL) ?></span>
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
