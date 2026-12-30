<?php
/**
 * S.R TECH WINDOW – Site Configuration
 */

declare(strict_types=1);

if (!defined('SR_TECH_INIT')) {
    define('SR_TECH_INIT', true);
}

// Base URL relative to project root (works from /, /services/, /forms/)
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$scriptDir = str_replace('\\', '/', dirname($scriptName));
$nestedFolders = ['services', 'forms', 'locations'];
$baseDir = $scriptDir;
if (in_array(basename($scriptDir), $nestedFolders, true)) {
    $baseDir = dirname($scriptDir);
}
$basePath = rtrim($baseDir, '/') . '/';
if ($basePath === '//') {
    $basePath = '/';
}

define('SITE_BASE', $basePath === '/' ? '/' : $basePath);

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $protocol . '://' . $host . (SITE_BASE === '/' ? '' : rtrim(SITE_BASE, '/')));

define('SITE_NAME', 'S.R TECH WINDOW');
define('SITE_TAGLINE', 'Glass • Design • Elegance');
define('SITE_DESCRIPTION', 'Premium UPVC window and door solutions in Sultanpuri, New Delhi. Sliding windows, casement windows, UPVC doors, installation and maintenance.');

define('BUSINESS_PHONE', '+91 8743091067');
define('BUSINESS_PHONE_TEL', '+918743091067');
define('BUSINESS_PHONE_WA', '918743091067');
define('BUSINESS_EMAIL', 'ua817132@gmail.com');
define('BUSINESS_ADDRESS', 'New Delhi, Sultanpuri, India');
define('BUSINESS_LOCALITY', 'Sultanpuri');
define('BUSINESS_CITY', 'New Delhi');
define('BUSINESS_REGION', 'Delhi');
define('BUSINESS_COUNTRY', 'IN');
define('BUSINESS_HOURS', '9:00 AM – 8:00 PM');
define('BUSINESS_HOURS_SCHEMA', 'Mo-Su 09:00-20:00');

define('WHATSAPP_URL', 'https://wa.me/' . BUSINESS_PHONE_WA);
define('PHONE_URL', 'tel:' . BUSINESS_PHONE_TEL);
define('EMAIL_URL', 'mailto:' . BUSINESS_EMAIL);

define('MAIL_TO', BUSINESS_EMAIL);
define('MAIL_FROM', 'noreply@' . ($host === 'localhost' ? 'srtechwindow.local' : preg_replace('/^www\./', '', $host)));

$SERVICE_AREAS = [
    'Sultanpuri',
    'Rohini',
    'Mangolpuri',
    'Nangloi',
    'Kirari',
    'Rani Bagh',
    'Pitampura',
];

$SOCIAL_LINKS = [
    'facebook'  => '#',
    'instagram' => '#',
    'youtube'   => '#',
];

$SERVICES = [
    [
        'slug'  => 'upvc-sliding-windows',
        'title' => 'UPVC Sliding Windows',
        'short' => 'Space-saving sliding windows that bring in light and suit modern Indian homes and apartments.',
        'image' => 'sliding-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Sliding Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-casement-windows',
        'title' => 'UPVC Casement Windows',
        'short' => 'Side-hinged casement windows that open wide for fresh air and a clean, classic finish.',
        'image' => 'casement-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Casement Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-tilt-turn-windows',
        'title' => 'UPVC Tilt & Turn Windows',
        'short' => 'Versatile tilt-and-turn designs for flexible ventilation and everyday convenience.',
        'image' => 'tilt-turn-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Tilt & Turn Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-fixed-glass-windows',
        'title' => 'UPVC Fixed Glass Windows',
        'short' => 'Fixed glass panels that maximise natural light with a sleek, low-maintenance look.',
        'image' => 'fixed-glass-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Fixed Glass Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-bay-combination-windows',
        'title' => 'UPVC Bay & Combination Windows',
        'short' => 'Bay and combination layouts that add depth, light and character to your facade.',
        'image' => 'bay-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Bay & Combination Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-sliding-doors',
        'title' => 'UPVC Sliding Doors',
        'short' => 'Smooth sliding doors that connect living spaces with balconies and outdoor areas.',
        'image' => 'sliding-doors-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Sliding Doors from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-french-doors',
        'title' => 'UPVC French Doors',
        'short' => 'Elegant French doors that open wide and give rooms a bright, welcoming feel.',
        'image' => 'french-doors-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC French Doors from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-openable-doors',
        'title' => 'UPVC Openable Doors',
        'short' => 'Practical hinged UPVC doors designed for durable everyday use in homes and shops.',
        'image' => 'openable-doors-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Openable Doors from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'mosquito-mesh-windows-doors',
        'title' => 'Mosquito Mesh Windows & Doors',
        'short' => 'Mesh solutions that help keep insects out while allowing fresh air to flow in.',
        'image' => 'mosquito-mesh-v2.jpg',
        'wa'    => 'Hello, I want a quote for Mosquito Mesh Windows & Doors from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'double-glazed-glass-windows',
        'title' => 'Double Glazed Glass Windows',
        'short' => 'Double-glazed options that can improve comfort and reduce outside noise and heat.',
        'image' => 'double-glazed-v2.jpg',
        'wa'    => 'Hello, I want a quote for Double Glazed Glass Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'soundproof-window-solutions',
        'title' => 'Soundproof Window Solutions',
        'short' => 'Window options aimed at reducing street noise for quieter rooms in busy Delhi localities.',
        'image' => 'soundproof-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for Soundproof Window Solutions from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'customized-upvc-windows',
        'title' => 'Customized UPVC Windows',
        'short' => 'Made-to-measure UPVC windows tailored to your openings, style and colour preferences.',
        'image' => 'customized-windows-v2.jpg',
        'wa'    => 'Hello, I want a quote for Customized UPVC Windows from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-window-installation',
        'title' => 'UPVC Window Installation',
        'short' => 'Careful installation support so your new windows sit neatly and function as intended.',
        'image' => 'installation-v2.jpg',
        'wa'    => 'Hello, I want a quote for UPVC Window Installation from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-window-repair',
        'title' => 'UPVC Window Repair',
        'short' => 'Repair support for hinges, rollers, locks and other common UPVC window issues.',
        'image' => 'repair-v2.jpg',
        'wa'    => 'Hello, I want help with UPVC Window Repair from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'window-sealing-leakage',
        'title' => 'Window Sealing & Leakage Solutions',
        'short' => 'Sealing and leakage checks to help address drafts, water seepage and loose fittings.',
        'image' => 'sealing-v2.jpg',
        'wa'    => 'Hello, I want help with Window Sealing & Leakage Solutions from S.R TECH WINDOW.',
    ],
    [
        'slug'  => 'upvc-window-maintenance',
        'title' => 'UPVC Window Maintenance',
        'short' => 'Routine maintenance guidance and support to keep your UPVC windows working smoothly.',
        'image' => 'maintenance-v2.jpg',
        'wa'    => 'Hello, I want help with UPVC Window Maintenance from S.R TECH WINDOW.',
    ],
];

/**
 * Resolve asset URL relative to site base.
 */
function asset_url(string $path): string
{
    return SITE_BASE . ltrim($path, '/');
}

/**
 * Resolve page URL relative to site base.
 */
function page_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return SITE_BASE . $path;
}

/**
 * WhatsApp link with optional prefilled message.
 */
function wa_link(string $message = ''): string
{
    $url = WHATSAPP_URL;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

/**
 * Escape for HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Get service by slug.
 */
function get_service(string $slug): ?array
{
    global $SERVICES;
    foreach ($SERVICES as $service) {
        if ($service['slug'] === $slug) {
            return $service;
        }
    }
    return null;
}
