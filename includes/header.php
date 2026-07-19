<?php
/**
 * ---------------------------------------------------------------------------
 * Global header
 * ---------------------------------------------------------------------------
 * Every page sets these before including this file:
 *
 *   $page_title       string  <title> text (site name is appended)
 *   $page_description string  meta description
 *   $active_page      string  key from $NAV_ITEMS to highlight
 *
 * Renders: <head>, the sticky site header, the desktop menu and the mobile
 * side-drawer. Desktop markup keeps the original class names so style.css
 * applies unchanged.
 */

require_once __DIR__ . '/config.php';

$page_title       = $page_title       ?? SITE_NAME;
$page_description = $page_description ?? 'Let your research shine on Scopus indexed journals.';
$active_page      = $active_page      ?? '';
$body_class       = $body_class       ?? '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($page_title) ?> | <?= e(SITE_NAME) ?></title>
    <meta name="description" content="<?= e($page_description) ?>" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
      rel="stylesheet"
    />

    <!-- Bootstrap 5 CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <!-- Bootstrap Icons -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet"
    />

    <!-- Base styles (unchanged) -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <!-- Enhancements: sticky header, drawer, motion, responsive fixes.
         Loaded last so it can override safely without editing style.css -->
    <link rel="stylesheet" href="assets/css/enhancements.css" />
  </head>
  <body class="<?= e($body_class) ?>">
    <!-- Skip link for keyboard users -->
    <a class="skip-link" href="#mainContent">Skip to content</a>

    <!-- ==========================================================
         HEADER / NAVBAR (sticky)
    =========================================================== -->
    <header class="site-header" id="siteHeader">
      <nav class="navbar navbar-expand-lg site-navbar">
        <div class="container">
          <!-- Brand -->
          <a class="navbar-brand" href="index.php">
            <img
              src="./assets/img/logo.png"
              alt="<?= e(SITE_NAME) ?>"
              class="brand-logo"
            />
          </a>

          <!-- Drawer toggle (mobile only) -->
          <button
            class="navbar-toggler drawer-toggle"
            type="button"
            id="drawerToggle"
            aria-controls="navDrawer"
            aria-expanded="false"
            aria-label="Open navigation menu"
          >
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Desktop nav -->
          <div class="site-nav-desktop" id="mainNav">
            <ul class="navbar-nav mx-auto main-menu">
              <?php foreach ($NAV_ITEMS as $key => $item): ?>
                <li class="nav-item">
                  <a
                    class="nav-link<?= nav_active($key, $active_page) ?>"
                    href="<?= e($item['url']) ?>"
                  ><?= e($item['label']) ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
            <!-- Opens the global contact modal (see footer.php) -->
            <button
              type="button"
              class="btn btn-brand nav-cta"
              data-bs-toggle="modal"
              data-bs-target="#contactModal"
            >
              Contact Us
            </button>
          </div>
        </div>
      </nav>
    </header>

    <!-- ==========================================================
         MOBILE SIDE-DRAWER
         Custom off-canvas panel (not Bootstrap's collapse) driven by ui.js
    =========================================================== -->
    <div class="nav-drawer-backdrop" id="navDrawerBackdrop" hidden></div>

    <aside
      class="nav-drawer"
      id="navDrawer"
      role="dialog"
      aria-modal="true"
      aria-label="Site navigation"
      hidden
    >
      <div class="nav-drawer-head">
        <a class="navbar-brand" href="index.php">
          <img
            src="./assets/img/logo.png"
            alt="<?= e(SITE_NAME) ?>"
            class="brand-logo"
          />
        </a>
        <button
          type="button"
          class="nav-drawer-close"
          id="drawerClose"
          aria-label="Close navigation menu"
        >
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <ul class="navbar-nav main-menu nav-drawer-menu">
        <?php foreach ($NAV_ITEMS as $key => $item): ?>
          <li class="nav-item">
            <a
              class="nav-link<?= nav_active($key, $active_page) ?>"
              href="<?= e($item['url']) ?>"
            ><?= e($item['label']) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>

      <button
        type="button"
        class="btn btn-brand nav-cta nav-drawer-cta"
        data-bs-toggle="modal"
        data-bs-target="#contactModal"
      >
        Contact Us
      </button>
    </aside>

    <main id="mainContent">
