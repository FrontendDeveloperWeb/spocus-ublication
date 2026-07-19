<?php
/**
 * ---------------------------------------------------------------------------
 * Site configuration & shared helpers
 * ---------------------------------------------------------------------------
 * Included by every page (via header.php). Holds the navigation definition,
 * site-wide constants and the small helper functions used by the templates.
 */

declare(strict_types=1);

/* ---------------------------------------------------------------------------
   Site constants
--------------------------------------------------------------------------- */
define('SITE_NAME', 'Journal Publishing Service');

/**
 * Where contact-form submissions are emailed.
 * TODO: change this to the real inbox before going live.
 */
define('CONTACT_RECIPIENT', 'you@example.com');

/**
 * Whether to attempt delivery with PHP's mail().
 *
 * Leave this false until an MTA/SMTP is actually configured. A stock XAMPP
 * install has none, and mail() then blocks for ~2 seconds per submission
 * before failing - which the visitor experiences as a hung form. With this
 * off, submissions are stored instantly and nothing is lost.
 *
 * Turn on once sendmail/SMTP is set up in php.ini.
 */
define('MAIL_ENABLED', false);

/** Submissions are also written here as a JSON fallback (always works). */
define('MESSAGE_STORE', dirname(__DIR__) . '/storage/messages');

/* ---------------------------------------------------------------------------
   Primary navigation
   The array key is the $active_page value a template sets to highlight itself.
--------------------------------------------------------------------------- */
$NAV_ITEMS = [
    'home'        => ['label' => 'Home',        'url' => 'index.php'],
    'about'       => ['label' => 'About Us',    'url' => 'about.php'],
    'publication' => ['label' => 'Publication', 'url' => 'publication.php'],
    'service'     => ['label' => 'Service',     'url' => 'service.php'],
];

/** The footer repeats the primary nav and appends Contact Us. */
$FOOTER_NAV_ITEMS = $NAV_ITEMS + [
    'contact' => ['label' => 'Contact Us', 'url' => 'contact.php'],
];

/** Footer social links. */
$SOCIAL_LINKS = [
    ['label' => 'Facebook',  'icon' => 'bi-facebook',  'url' => '#'],
    ['label' => 'Twitter',   'icon' => 'bi-twitter',   'url' => '#'],
    ['label' => 'LinkedIn',  'icon' => 'bi-linkedin',  'url' => '#'],
    ['label' => 'Instagram', 'icon' => 'bi-instagram', 'url' => '#'],
    ['label' => 'YouTube',   'icon' => 'bi-youtube',   'url' => '#'],
];

/* ---------------------------------------------------------------------------
   Helpers
--------------------------------------------------------------------------- */

/**
 * Escape a value for safe output in HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Return the ' active' class when $key is the page currently being rendered.
 * Used by both the desktop menu and the mobile drawer so they stay in sync.
 */
function nav_active(string $key, string $current): string
{
    return $key === $current ? ' active' : '';
}

/**
 * Render the contact form component.
 *
 * The form is a standalone component so it can be dropped anywhere - inside a
 * page section, inside the header modal, or on a future page - and still post
 * to the same handler. Every field id is namespaced with the form id so two
 * instances can coexist on one page without duplicate ids.
 *
 * @param array $args id|title|text|show_head|source|submit_label
 */
function render_contact_form(array $args = []): void
{
    $form = $args;              // consumed by form.php
    include __DIR__ . '/form.php';
}
