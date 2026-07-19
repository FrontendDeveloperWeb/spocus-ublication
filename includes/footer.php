    </main>

    <!-- ==========================================================
         FOOTER
    =========================================================== -->
    <footer class="site-footer">
      <div class="footer-main">
        <div class="container text-center">
          <a href="index.php" class="footer-brand">
            <img
              src="assets/img/logo.png"
              alt="<?= e(SITE_NAME) ?>"
              class="footer-logo"
            />
          </a>

          <p class="footer-text">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry Lorem Ipsum has been the industry's standard.
          </p>

          <ul class="footer-social list-unstyled">
            <?php foreach ($SOCIAL_LINKS as $social): ?>
              <li>
                <a href="<?= e($social['url']) ?>" aria-label="<?= e($social['label']) ?>"
                  ><i class="bi <?= e($social['icon']) ?>"></i
                ></a>
              </li>
            <?php endforeach; ?>
          </ul>

          <nav class="footer-nav">
            <ul class="list-unstyled">
              <?php foreach ($FOOTER_NAV_ITEMS as $item): ?>
                <li><a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </nav>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="container">
          <p class="footer-copy">
            &copy; Copyright <?= date('Y') ?> All Rights Reserved
          </p>
        </div>
      </div>
    </footer>

    <!-- ==========================================================
         GLOBAL CONTACT MODAL
         Triggered by the header "Contact Us" button on every page.
         Reuses the same form component as the on-page section.
    =========================================================== -->
    <div
      class="modal fade contact-modal"
      id="contactModal"
      tabindex="-1"
      aria-labelledby="contactModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content contact-modal-content">
          <button
            type="button"
            class="btn-close contact-modal-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
          <div class="modal-body contact-modal-body">
            <div class="connect-panel">
              <?php
              render_contact_form([
                  'id'     => 'modalContactForm',
                  'source' => 'header-modal',
              ]);
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Existing behaviour: testimonial slider, form validation -->
    <script src="assets/js/main.js"></script>
    <!-- Added behaviour: sticky header, side-drawer, reveal, AJAX form -->
    <script src="assets/js/ui.js"></script>
  </body>
</html>
