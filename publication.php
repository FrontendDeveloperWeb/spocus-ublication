<?php
/** Publication page. */
$page_title       = 'Publication';
$page_description = 'Scopus journal publication support, from manuscript preparation through to acceptance.';
$active_page      = 'publication';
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
              <a href="#about" class="btn btn-outline-light-brand"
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
         ABOUT SECTION
    =========================================================== -->
    <section class="about-section">
      <div class="container">
        <div class="row align-items-center g-5">
          <!-- Framed image (-soft modifier rounds the opposite corners) -->
          <div class="col-lg-6">
            <div class="about-image-frame about-image-frame-soft">
              <img
                src="./assets/img/about-img-4.png"
                alt="Researcher reviewing a manuscript at night"
              />
            </div>
          </div>

          <!-- Copy -->
          <div class="col-lg-6">
            <h2 class="section-title">
              Lorem ipsum dolor sit amet
              <span class="text-brand d-block">consectetur adipiscing</span>
            </h2>
            <p class="section-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
              eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
              enim ad minim vequis nostruexercitation ullamco laboris nisi ut
              aliquip ex ea commodo consequatuis aute irure dolor in
              reprehinderit in voluptate velit esse cillum dolore eupariatur.
            </p>
            <p class="section-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
              eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
              enim ad minim vequis nostruexercitation ullamco laboris nisi ut
              aliquip voluptate velit esse cillum dolore eupariatur.
            </p>
            <div class="about-actions">
              <a href="#contact" class="btn btn-brand">Get a quote</a>
              <a href="#services" class="btn btn-outline-brand">Learn More</a>
            </div>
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
         SPOTLIGHT: heading + copy/image + info cards
         The two-column block reuses .about-image-frame / .section-text /
         .about-actions from the Home page; only the solid orange frame
         and the info cards below are new.
    =========================================================== -->
    <section class="spotlight-section">
      <div class="container">
        <div class="section-head text-center">
          <h2 class="section-title">
            Sed ut <span class="text-brand">perspiciatis unde omnis</span> iste
            natus error sit voluptatem
          </h2>
        </div>

        <div class="row align-items-center g-5 flex-lg-row-reverse">
          <!-- Image with a solid orange frame -->
          <div class="col-lg-6">
            <div class="about-image-frame about-image-frame-solid">
              <img
                src="assets/img/about-img-5.png"
                alt="Researcher writing at her desk on a rainy evening"
              />
            </div>
          </div>

          <!-- Copy -->
          <div class="col-lg-6">
            <p class="section-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing sed do eiusmod
              tempor incididunt ut labore et dolore magna aliqua. Ut enim ad
              minoim veniam, quis nostrud exercitation ullamco laboris nisi ut
              aliquip ex ea ciimodo consequat. Duis aute irure dolor in
              reprehenderit in voluptate velit esse cillum dolore eu fugiat
              nulla pariatur. Excepteur sint occaecat cupidatat non proident,
              sunt in culpa qui officia deserunt mollit anim id est laborum.
            </p>
            <p class="section-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing sed do eiusmod
              tempor incididunt ut labore et dolore magna aliqua. Ut enim ad
              minoim veniam, quis nostrud exercitation ullamco laboris nisi ut
              aliquip ex ea ciimodo consequat. culpa qui officia deserunt mollit
              anim id est laborum.
            </p>
            <div class="about-actions">
              <a href="#contact-form" class="btn btn-brand">Get a quote</a>
              <a href="#services" class="btn btn-outline-brand">Learn More</a>
            </div>
          </div>
        </div>

        <!-- Three supporting cards -->
        <div class="row g-4 info-grid">
          <div class="col-md-4">
            <article class="info-card">
              <span class="info-icon">
                <img src="assets/img/doc-icon.png" alt="" />
              </span>
              <h3 class="info-title">Posuere Et Sed Adipiscing</h3>
              <p class="info-text">
                Tristique mauris lacus nulla elementum faucibus sit eget ut et.
                Blandit donec posuere et sed adipiscing sagittis.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="info-card">
              <span class="info-icon">
                <img src="assets/img/doc-icon.png" alt="" />
              </span>
              <h3 class="info-title">Posuere Et Sed Adipiscing</h3>
              <p class="info-text">
                Tristique mauris lacus nulla elementum faucibus sit eget ut et.
                Blandit donec posuere et sed adipiscing sagittis.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="info-card">
              <span class="info-icon">
                <img src="assets/img/doc-icon.png" alt="" />
              </span>
              <h3 class="info-title">Posuere Et Sed Adipiscing</h3>
              <p class="info-text">
                Tristique mauris lacus nulla elementum faucibus sit eget ut et.
                Blandit donec posuere et sed adipiscing sagittis.
              </p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         BOOK PUBLICATION MARQUEE - About page only
         The group is duplicated so the CSS loop is seamless.
         Decorative: hidden from screen readers.
    =========================================================== -->
    <section class="marquee-section" aria-hidden="true">
      <div class="marquee-track">
        <div class="marquee-group">
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
        </div>
        <div class="marquee-group">
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
          <span class="marquee-item">Book Publication</span>
          <span class="marquee-star"></span>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         SERVICES SECTION
    =========================================================== -->
    <!-- Same markup/CSS as the Home page; -dark modifier swaps the light
         background for the dark one (see 7.4 in style.css) -->
    <section
      class="services-section services-section-dark publi-service"
      id="services"
    >
      <div class="container">
        <div class="section-head text-center">
          <h2 class="section-title section-title-light">
            Lorem ipsum dolor sit amet consectetur
            <span class="text-brand">adipiscing</span>
          </h2>
          <p class="section-text section-text-light section-text-centered">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eiusod
            tempor incididunt ut labore et dolore magna aliqua. Ut enimd minim
            vequis nostruexercitation ullamco laboris nisi ut aliquip voluptate
            velit esse cillum dolore euparaitur.
          </p>
        </div>

        <div class="row g-4 services-grid">
          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-teal"
                ><img src="./assets/img/icon-1.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-indigo"
                ><img src="./assets/img/icon-2.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-sky"
                ><img src="./assets/img/icon-3.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-mint"
                ><img src="./assets/img/icon-4.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-amber"
                ><img src="./assets/img/icon-5.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-rose"
                ><img src="./assets/img/icon-6.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-slate"
                ><img src="./assets/img/icon-7.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>

          <div class="col-6 col-lg-3">
            <article class="service-card">
              <span class="service-icon icon-mint"
                ><img src="./assets/img/icon-1.png" alt=""
              /></span>
              <h3 class="service-title">Lorem ipsum</h3>
              <p class="service-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed eo
                eiusmodadipiscing elit, sed de eiusmod
              </p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================================
         INTRO / TINCIDUNT SCELERISQUE
    =========================================================== -->
    <section class="intro-section">
      <div class="container">
        <div class="row align-items-center g-5">
          <!-- Image -->
          <div class="col-lg-6">
            <div class="intro-image">
              <img
                src="assets/img/about-img-6.png"
                alt="Researcher reading a journal"
              />
            </div>
          </div>

          <!-- Copy -->
          <div class="col-lg-6">
            <h2 class="intro-title">
              Tincidunt Scelerisque <span class="d-block">Sed Ipsum Mauri</span>
            </h2>
            <p class="intro-text">
              Lorem ipsum dolor sit amet consectetur. Purus amtus porttitor
              donec facilisi. Tristique mauris lacusnulla elementum faoucibus
              sit eget ut et. Blandit donec posuere sed adipsicitt Elementum
              nunc eget augue at at. gravida tincidunt Lorem ipsim is dummy
              scelerisque.
            </p>
            <a href="#contact" class="btn btn-brand">Get Quote</a>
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
                  'id'     => 'publicationContactForm',
                  'source' => 'publication-page',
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
