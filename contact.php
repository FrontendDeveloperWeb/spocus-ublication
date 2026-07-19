<?php
/** Contact Us page. */
$page_title       = 'Contact Us';
$page_description = 'Get in touch about publishing your research in a Scopus indexed journal.';
$active_page      = 'contact';
require __DIR__ . '/includes/header.php';
?>
    <!-- ==========================================================
         HERO SECTION
         Reuses the centered hero built for the About page
         (.hero-section-center); no eyebrow label on this page.
    =========================================================== -->
    <section class="hero-section hero-section-center" id="home">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-9 hero-content text-center">
            <h1 class="hero-title">
              Let Your Research Shine on
              <span class="text-brand d-block">Scopus Journal</span>
            </h1>
            <p class="hero-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
              eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
              enim ad minim vequis nostrud exercitation ullamco laboris nisi ut
              aliquip ex ea commodo consequatuis aute irure dolor in
              reprehenderit in voluptate velit esse cillum dolore eu fugiat
              nulla Excepteur sint occaecat cupidatat pariatur.
            </p>
            <div class="hero-actions">
              <a href="#contact-form" class="btn btn-brand">Get a quote</a>
              <a href="about.php" class="btn btn-outline-light-brand"
                >Learn More</a
              >
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         PARTNER / JOURNAL LOGOS STRIP
    =========================================================== -->
    <section class="logo-strip-section">
      <div class="container">
        <div class="logo-strip">
          <div class="logo-strip-item">
            <img
              src="assets/img/banner-b-1.png"
              alt="Royal Society of Chemistry"
            />
          </div>
          <div class="logo-strip-item">
            <img src="assets/img/banner-b-2.png" alt="Thieme" />
          </div>
          <div class="logo-strip-item">
            <img src="assets/img/banner-b-3.png" alt="PLOS" />
          </div>
          <div class="logo-strip-item">
            <img src="assets/img/banner-b-4.png" alt="IEEE" />
          </div>
          <div class="logo-strip-item">
            <img src="assets/img/banner-b-5.png" alt="FSG" />
          </div>
          <div class="logo-strip-item">
            <img
              src="assets/img/banner-b-6.png"
              alt="European Society of Cardiology"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         CONTACT / LET'S CONNECT
    =========================================================== -->
    <section class="connect-section mt-5 pt-5" id="contact-form">
      <div class="container">
        <div class="connect-panel">
          <div class="row align-items-center g-4 g-lg-5">
            <!-- Form -->
            <div class="col-lg-6">
              <?php
              // Contact form component - see includes/form.php
              render_contact_form([
                  'id'     => 'pageContactForm',
                  'source' => 'contact-page',
              ]);
              ?>
            </div>

            <!-- Image -->
            <div class="col-lg-6">
              <div class="connect-image">
                <img
                  src="assets/img/contact-img.png"
                  alt="Researcher reading by the window"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
