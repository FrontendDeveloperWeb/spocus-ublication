<?php
/**
 * ---------------------------------------------------------------------------
 * Contact form component
 * ---------------------------------------------------------------------------
 * Renders the "Let's Connect" form. Drop it anywhere:
 *
 *   render_contact_form();                              // defaults
 *   render_contact_form(['id' => 'modalContactForm',    // unique per instance
 *                        'source' => 'header-modal']);
 *
 * Markup and class names are identical to the original hand-written HTML so
 * the existing styles in style.css apply unchanged. Only the element ids are
 * namespaced with the form id, so two instances can live on the same page.
 *
 * Options:
 *   id           string  Unique form id (default 'contactForm')
 *   title        string  Heading text; pass '' with show_head=false to omit
 *   text         string  Intro paragraph
 *   show_head    bool    Render the heading + intro (default true)
 *   source       string  Hidden field recording where the form was submitted
 *   submit_label string  Button label
 */

$form         = isset($form) && is_array($form) ? $form : [];
$form_id      = $form['id']           ?? 'contactForm';
$form_title   = $form['title']        ?? "Let's Connect";
$form_text    = $form['text']         ?? "Let's align our constellations! Reach out and let the magic of collaboration illuminate our skies.";
$show_head    = $form['show_head']    ?? true;
$form_source  = $form['source']       ?? 'website';
$submit_label = $form['submit_label'] ?? 'Send it to the moon';

/** Namespace a field id to this form instance. */
$fid = static fn (string $name): string => $form_id . ucfirst($name);
?>
<div class="connect-form-wrap">
  <?php if ($show_head): ?>
    <h2 class="connect-title"><?= e($form_title) ?></h2>
    <p class="connect-text"><?= e($form_text) ?></p>
  <?php endif; ?>

  <form
    class="connect-form needs-validation"
    id="<?= e($form_id) ?>"
    action="api/contact-submit.php"
    method="post"
    novalidate
  >
    <!-- Records which instance of the form was used -->
    <input type="hidden" name="source" value="<?= e($form_source) ?>" />
    <!-- Honeypot: hidden from humans, commonly filled in by bots -->
    <div class="connect-honeypot" aria-hidden="true">
      <label for="<?= e($fid('website')) ?>">Leave this field empty</label>
      <input
        type="text"
        id="<?= e($fid('website')) ?>"
        name="website"
        tabindex="-1"
        autocomplete="off"
      />
    </div>

    <div class="row g-3">
      <div class="col-sm-6">
        <label for="<?= e($fid('lastName')) ?>" class="visually-hidden">Last Name</label>
        <input
          type="text"
          class="form-control connect-input"
          id="<?= e($fid('lastName')) ?>"
          name="last_name"
          placeholder="Last Name"
          autocomplete="family-name"
          required
        />
      </div>
      <div class="col-sm-6">
        <label for="<?= e($fid('firstName')) ?>" class="visually-hidden">First Name</label>
        <input
          type="text"
          class="form-control connect-input"
          id="<?= e($fid('firstName')) ?>"
          name="first_name"
          placeholder="First Name"
          autocomplete="given-name"
          required
        />
      </div>
      <div class="col-12">
        <label for="<?= e($fid('email')) ?>" class="visually-hidden">Email</label>
        <input
          type="email"
          class="form-control connect-input"
          id="<?= e($fid('email')) ?>"
          name="email"
          placeholder="Email"
          autocomplete="email"
          required
        />
      </div>
      <div class="col-12">
        <label for="<?= e($fid('phone')) ?>" class="visually-hidden">Phone Number</label>
        <input
          type="tel"
          class="form-control connect-input"
          id="<?= e($fid('phone')) ?>"
          name="phone"
          placeholder="Phone Number"
          autocomplete="tel"
        />
      </div>
      <div class="col-12">
        <label for="<?= e($fid('message')) ?>" class="visually-hidden">Message</label>
        <textarea
          class="form-control connect-input connect-textarea"
          id="<?= e($fid('message')) ?>"
          name="message"
          rows="4"
          placeholder="Message"
          required
        ></textarea>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-brand connect-submit">
          <span class="connect-submit-label"><?= e($submit_label) ?></span>
          <i class="bi bi-rocket-takeoff"></i>
        </button>
      </div>
    </div>

    <!-- Filled in by ui.js after an AJAX submit -->
    <p class="connect-feedback" role="status" aria-live="polite"></p>
  </form>
</div>
