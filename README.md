# S.R TECH WINDOW — Premium Static PHP Website

Production-ready static PHP business website for **S.R TECH WINDOW** (UPVC windows & doors), Sultanpuri, New Delhi.

## Stack

- PHP 8+
- HTML5 / CSS3 / Vanilla JS
- GSAP + ScrollTrigger
- Swiper.js
- Font Awesome 6

No WordPress, Laravel, React or database.

## Local setup (XAMPP)

1. Place this project in `C:\xampp\htdocs\glass` (already configured).
2. Start **Apache** in XAMPP.
3. Open: `http://localhost/glass/`

### PHP built-in server (optional)

```bash
C:\xampp\php\php.exe -S localhost:8080 -t C:\xampp\htdocs\glass
```

Then open `http://localhost:8080/`

## Important files

| Path | Purpose |
|------|---------|
| `includes/config.php` | Business details, services list, helpers |
| `includes/header.php` / `footer.php` / `navbar.php` | Shared layout |
| `forms/contact-submit.php` | Enquiry form handler (`mail()` → `ua817132@gmail.com`) |
| `assets/css/style.css` | Main styles |
| `assets/js/main.js` | UI interactions |
| `assets/js/animations.js` | GSAP animations |
| `sitemap.php` | Dynamic sitemap for current host |
| `robots.txt` | Crawler rules |

## Before going live

1. Replace `https://www.example.com` entries in `sitemap.xml` **or** point Search Console to `sitemap.php`.
2. Update `.htaccess` `RewriteBase` if the folder name is not `/glass/`.
3. Ensure PHP `mail()` works on the hosting server (or configure SMTP later).
4. Replace demo testimonials on the homepage with real customer feedback.
5. Update social link placeholders in `includes/config.php`.

## Contact defaults

- Phone: +91 8743091067
- WhatsApp: https://wa.me/918743091067
- Email: ua817132@gmail.com
- Hours: 9:00 AM – 8:00 PM

## Logo

Client logo is stored at `assets/images/logo.png` (copied from `SR Tech Window Logo.png`).


Live demo: https://srtechwindows.net/
