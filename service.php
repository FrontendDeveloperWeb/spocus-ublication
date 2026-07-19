<?php
/** Service page. */
$page_title       = 'Service';
$page_description = 'End-to-end publishing services for researchers targeting Scopus indexed journals.';
$active_page      = 'service';
require __DIR__ . '/includes/header.php';
?>
    <!-- ==========================================================
         HERO SECTION
    =========================================================== -->
    <section class="hero-section" id="home">
      <div class="container">
        <div class="row align-items-center g-5">
          <!-- Hero copy -->
          <div class="col-lg-6 hero-content">
            <h1 class="hero-title">
              Let Your Research Shine <br />
              on <span class="text-brand">Scopus Journal</span>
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
              <a href="#publication-faq" class="btn btn-outline-light-brand"
                >Learn More</a
              >
            </div>
          </div>

          <!-- Hero blob image -->
          <div class="col-lg-6">
            <div class="hero-visual">
              <div class="hero-blob">
                <img
                  src="./assets/img/banner-side-img.png"
                  alt="Researcher writing a manuscript"
                />
              </div>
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
         HIGHLIGHT CARD â€” Publication page only
    =========================================================== -->
    <section class="highlight-section">
      <div class="container">
        <div class="highlight-card">
          <div class="row align-items-center g-4">
            <!-- Copy -->
            <div class="col-lg-7">
              <div class="highlight-body">
                <span class="highlight-eyebrow"
                  >Sed ut perspiciatis unde omnis iste</span
                >
                <h2 class="highlight-title">
                  Sed ut <span class="text-brand">perspiciatis unde</span> omnis
                  iste natus error
                </h2>
                <p class="highlight-text">
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                  Ut enim ad minim veniam, quis nostrud exercitation ullamco
                  laboris nisi ut aliquip ex ea commodo consequat.
                </p>

                <div class="highlight-actions">
                  <a href="#contact-form" class="btn btn-brand">Read More</a>
                  <a href="#publication-faq" class="highlight-play-link">
                    <span class="highlight-play-btn" aria-hidden="true"
                      ><i class="bi bi-play-fill"></i
                    ></span>
                    Learn More
                  </a>
                </div>
              </div>
            </div>

            <!-- Image -->
            <div class="col-lg-5">
              <div class="highlight-image">
                <img
                  src="assets/img/about-img-7.png"
                  alt="Researcher holding a published journal"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         PILLAR CARDS (dark / accent / dark) â€” Publication page only
    =========================================================== -->
    <section class="pillars-section">
      <div class="container">
        <div class="section-head text-center">
          <h2 class="section-title">Lorem ipsum dolor sit amet</h2>
          <p class="section-text section-text-centered">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
            eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim
            ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
            aliquip ex ea commodo consequat.
          </p>
        </div>

        <div class="row g-4">
          <div class="col-md-4">
            <article class="pillar-card">
              <span class="pillar-icon" aria-hidden="true"></span>
              <h3 class="pillar-title">Sed ut perspiciatis und omnis iste</h3>
              <p class="pillar-text">
                Sed ut perspiciatis unde omnis natus error sit voluptatem
                accusantium.
              </p>
            </article>
          </div>

          <!-- Middle card uses the orange accent variant -->
          <div class="col-md-4">
            <article class="pillar-card pillar-card-accent">
              <span class="pillar-icon" aria-hidden="true"></span>
              <h3 class="pillar-title">Sed ut perspiciatis und omnis iste</h3>
              <p class="pillar-text">
                Sed ut perspiciatis unde omnis natus error sit voluptatem
                accusantium.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="pillar-card">
              <span class="pillar-icon" aria-hidden="true"></span>
              <h3 class="pillar-title">Sed ut perspiciatis und omnis iste</h3>
              <p class="pillar-text">
                Sed ut perspiciatis unde omnis natus error sit voluptatem
                accusantium.
              </p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         EXPERT EDITORS BANNER
    =========================================================== -->
    <section class="editors-section">
      <div class="container">
        <div class="editors-banner">
          <div class="editors-banner-head">
            <h2 class="editors-title">
              Expert Editors For Your Scopus Journal Publication
            </h2>
            <p class="editors-subtitle">
              Our expert editors ensure your research work aligns with the
              Scopus guidelines which enhance the clarity, coherence, and
              chances of its publishing.
            </p>
          </div>

          <div class="row editors-list g-0">
            <div class="col-6 col-lg-3">
              <div class="editor-item">
                <img src="assets/img/p-icon.png" alt="" class="editor-icon" />
                <div class="editor-info">
                  <h3 class="editor-name">Lorem Ipsum</h3>
                  <p class="editor-role">Our expert editors sure</p>
                </div>
              </div>
            </div>
            <div class="col-6 col-lg-3">
              <div class="editor-item">
                <img src="assets/img/p-icon.png" alt="" class="editor-icon" />
                <div class="editor-info">
                  <h3 class="editor-name">Lorem Ipsum</h3>
                  <p class="editor-role">Our expert editors sure</p>
                </div>
              </div>
            </div>
            <div class="col-6 col-lg-3">
              <div class="editor-item">
                <img src="assets/img/p-icon.png" alt="" class="editor-icon" />
                <div class="editor-info">
                  <h3 class="editor-name">Lorem Ipsum</h3>
                  <p class="editor-role">Our expert editors sure</p>
                </div>
              </div>
            </div>
            <div class="col-6 col-lg-3">
              <div class="editor-item">
                <img src="assets/img/p-icon.png" alt="" class="editor-icon" />
                <div class="editor-info">
                  <h3 class="editor-name">Lorem Ipsum</h3>
                  <p class="editor-role">Our expert editors sure</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         FEATURES / WHY CHOOSE US (DARK)
    =========================================================== -->
    <!-- Same markup/CSS as the Home page; -light modifiers flip it to a
         white background with grey cards (see 6.5 in style.css) -->
    <section class="features-section features-section-light" id="publication">
      <div class="container">
        <div class="section-head text-center">
          <h2 class="section-title">
            Lorem ipsum
            <span class="text-brand">dolor sit amet</span> consectetur
            <span class="d-block">adipiscing elit, sed</span>
          </h2>
          <p class="section-text section-text-centered">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
            eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim
            ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
            aliquip ex ea commodo consequat.
          </p>
        </div>

        <div class="row g-4 features-grid">
          <div class="col-lg-6">
            <article class="feature-card">
              <span class="feature-icon"
                ><i class="bi bi-lightning-charge-fill"></i
              ></span>
              <div class="feature-body">
                <h3 class="feature-title">
                  Sed ut perspiciatis unde omnis iste natus error
                </h3>
                <p class="feature-text">
                  Lorem ipsum dolor sit amet, coisectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                  Ut enim quis nostrud
                </p>
                <a href="#contact" class="feature-link"
                  >Discover More <i class="bi bi-arrow-right"></i
                ></a>
              </div>
            </article>
          </div>

          <div class="col-lg-6">
            <article class="feature-card">
              <span class="feature-icon"
                ><i class="bi bi-lightning-charge-fill"></i
              ></span>
              <div class="feature-body">
                <h3 class="feature-title">
                  Sed ut perspiciatis unde omnis iste natus error
                </h3>
                <p class="feature-text">
                  Lorem ipsum dolor sit amet, coisectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                  Ut enim quis nostrud
                </p>
                <a href="#contact" class="feature-link"
                  >Discover More <i class="bi bi-arrow-right"></i
                ></a>
              </div>
            </article>
          </div>

          <div class="col-lg-6">
            <article class="feature-card">
              <span class="feature-icon"
                ><i class="bi bi-lightning-charge-fill"></i
              ></span>
              <div class="feature-body">
                <h3 class="feature-title">
                  Sed ut perspiciatis unde omnis iste natus error
                </h3>
                <p class="feature-text">
                  Lorem ipsum dolor sit amet, coisectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                  Ut enim quis nostrud
                </p>
                <a href="#contact" class="feature-link"
                  >Discover More <i class="bi bi-arrow-right"></i
                ></a>
              </div>
            </article>
          </div>

          <div class="col-lg-6">
            <article class="feature-card">
              <span class="feature-icon"
                ><i class="bi bi-lightning-charge-fill"></i
              ></span>
              <div class="feature-body">
                <h3 class="feature-title">
                  Sed ut perspiciatis unde omnis iste natus error
                </h3>
                <p class="feature-text">
                  Lorem ipsum dolor sit amet, coisectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                  Ut enim quis nostrud
                </p>
                <a href="#contact" class="feature-link"
                  >Discover More <i class="bi bi-arrow-right"></i
                ></a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         FAQ / ACCORDION (dark) â€” Publication page only
         Uses Bootstrap's accordion component (JS already bundled).
    =========================================================== -->
    <section class="faq-section" id="publication-faq">
      <div class="container">
        <div class="row align-items-center g-5">
          <!-- Copy + accordion -->
          <div class="col-lg-6">
            <h2 class="section-title section-title-light faq-title">
              Sed ut <span class="text-brand">perspiciatis</span> under omnis
              iste natus error
            </h2>
            <p class="section-text section-text-light">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit sed do
              eiusmod tempor incididunt ut labore et dolore magna aliqua.
            </p>

            <div class="accordion faq-accordion" id="publicationAccordion">
              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="faqHeadingOne">
                  <button
                    class="accordion-button faq-button"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faqCollapseOne"
                    aria-expanded="true"
                    aria-controls="faqCollapseOne"
                  >
                    Sed ut perspiciatis unde omnis iste
                  </button>
                </h3>
                <div
                  id="faqCollapseOne"
                  class="accordion-collapse collapse show"
                  aria-labelledby="faqHeadingOne"
                  data-bs-parent="#publicationAccordion"
                >
                  <div class="accordion-body faq-body">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit sed
                    do eiusmod tempor incididunt ut labore et dolore magna
                    aliqua.
                  </div>
                </div>
              </div>

              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="faqHeadingTwo">
                  <button
                    class="accordion-button faq-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faqCollapseTwo"
                    aria-expanded="false"
                    aria-controls="faqCollapseTwo"
                  >
                    Sed ut perspiciatis unde omnis iste
                  </button>
                </h3>
                <div
                  id="faqCollapseTwo"
                  class="accordion-collapse collapse"
                  aria-labelledby="faqHeadingTwo"
                  data-bs-parent="#publicationAccordion"
                >
                  <div class="accordion-body faq-body">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit sed
                    do eiusmod tempor incididunt ut labore et dolore magna
                    aliqua.
                  </div>
                </div>
              </div>

              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="faqHeadingThree">
                  <button
                    class="accordion-button faq-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faqCollapseThree"
                    aria-expanded="false"
                    aria-controls="faqCollapseThree"
                  >
                    Sed ut perspiciatis unde omnis iste
                  </button>
                </h3>
                <div
                  id="faqCollapseThree"
                  class="accordion-collapse collapse"
                  aria-labelledby="faqHeadingThree"
                  data-bs-parent="#publicationAccordion"
                >
                  <div class="accordion-body faq-body">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit sed
                    do eiusmod tempor incididunt ut labore et dolore magna
                    aliqua.
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Arch image â€” reuses .story-arch / .story-dot from the About page -->
          <div class="col-lg-6">
            <div class="story-visual faq-visual">
              <span class="story-dot" aria-hidden="true"></span>
              <div class="story-arch">
                <img
                  src="assets/img/about-img-8.png"
                  alt="Researcher holding a published book"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         TESTIMONIALS SLIDER
    =========================================================== -->
    <section class="testimonials-section">
      <div class="container">
        <div class="testimonials-head">
          <h2 class="section-title mb-0">What Our Clients Say</h2>
          <div class="slider-nav">
            <button
              type="button"
              class="slider-btn slider-btn-prev"
              aria-label="Previous testimonials"
            >
              <i class="bi bi-chevron-left"></i>
            </button>
            <button
              type="button"
              class="slider-btn slider-btn-next"
              aria-label="Next testimonials"
            >
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>

        <!-- Slider viewport (see assets/js/main.js) -->
        <div class="testimonial-slider" id="testimonialSlider">
          <div class="testimonial-track">
            <div class="testimonial-slide">
              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="Rated 5 out of 5">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i>
                </div>
                <p class="testimonial-text">
                  suggests that the top planners spend most of their time
                  engaged in analysis and are concerned with industry .
                </p>
                <div class="testimonial-author">
                  <img
                    src="assets/img/avatar-img.png"
                    alt="Sabo Masties"
                    class="author-avatar"
                  />
                  <div class="author-meta">
                    <h3 class="author-name">Sabo Masties</h3>
                    <p class="author-role">Founder of Rubik</p>
                  </div>
                </div>
              </article>
            </div>

            <div class="testimonial-slide">
              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="Rated 5 out of 5">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i>
                </div>
                <p class="testimonial-text">
                  suggests that the top planners spend most of their time
                  engaged in analysis and are concerned with industry .
                </p>
                <div class="testimonial-author">
                  <img
                    src="assets/img/avatar-img.png"
                    alt="Sabo Masties"
                    class="author-avatar"
                  />
                  <div class="author-meta">
                    <h3 class="author-name">Sabo Masties</h3>
                    <p class="author-role">Founder of Rubik</p>
                  </div>
                </div>
              </article>
            </div>

            <div class="testimonial-slide">
              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="Rated 5 out of 5">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i>
                </div>
                <p class="testimonial-text">
                  suggests that the top planners spend most of their time
                  engaged in analysis and are concerned with industry .
                </p>
                <div class="testimonial-author">
                  <img
                    src="assets/img/avatar-img.png"
                    alt="Sabo Masties"
                    class="author-avatar"
                  />
                  <div class="author-meta">
                    <h3 class="author-name">Sabo Masties</h3>
                    <p class="author-role">Founder of Rubik</p>
                  </div>
                </div>
              </article>
            </div>

            <div class="testimonial-slide">
              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="Rated 5 out of 5">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i
                  ><i class="bi bi-star-fill"></i>
                </div>
                <p class="testimonial-text">
                  suggests that the top planners spend most of their time
                  engaged in analysis and are concerned with industry .
                </p>
                <div class="testimonial-author">
                  <img
                    src="assets/img/avatar-img.png"
                    alt="Sabo Masties"
                    class="author-avatar"
                  />
                  <div class="author-meta">
                    <h3 class="author-name">Sabo Masties</h3>
                    <p class="author-role">Founder of Rubik</p>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         DARK PROMO PANEL â€” Publication page only
         The image lifts above the panel on desktop (negative margin).
    =========================================================== -->
    <section class="promo-section">
      <div class="container">
        <div class="promo-panel">
          <div class="row align-items-center g-4 g-lg-5">
            <!-- Image -->
            <div class="col-lg-5">
              <div class="promo-image">
                <img
                  src="assets/img/about-img-9.png"
                  alt="Researcher preparing a manuscript at her desk"
                />
              </div>
            </div>

            <!-- Copy -->
            <div class="col-lg-7">
              <div class="promo-body">
                <h2 class="promo-title">
                  Sed ut perspiciatis or omniis iste natus error
                </h2>
                <p class="promo-text">
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
                  do eiusmod tempor incididunt ut labore et dolore magna aliqua
                  ut enim vequis nostrudexercitation ullamco laboris nisi ut
                  aliquip ex ea commodo consequat aute dolor in reprehenderit in
                  voluptate velit esse cillum dolore eupariatur.
                </p>
                <p class="promo-text">
                  tempor incididunt ut labore et dolore magna aliqua. Ut enim ad
                  minim vequis nostruexercitation ullamco laboris nisi ut
                  aliquip voluptate velit esse cillum dolore eupariatur.
                </p>
                <div class="promo-actions">
                  <a href="#contact-form" class="btn btn-brand">Get a quote</a>
                  <a href="#publication-faq" class="btn btn-outline-light-brand"
                    >Learn More</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         CONTACT / LET'S CONNECT
    =========================================================== -->
    <section class="connect-section" id="contact-form">
      <div class="container">
        <div class="connect-panel">
          <div class="row align-items-center g-4 g-lg-5">
            <!-- Form -->
            <div class="col-lg-6">
              <?php
              // Contact form component - see includes/form.php
              render_contact_form([
                  'id'     => 'serviceContactForm',
                  'source' => 'service-page',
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
