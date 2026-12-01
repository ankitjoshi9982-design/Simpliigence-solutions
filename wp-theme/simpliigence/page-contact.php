<?php
/* Template Name: Contact */
defined( 'ABSPATH' ) || exit;
get_header();
if ( simpliigence_is_elementor_page() ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
else :
?>
<section class="page-hero" aria-labelledby="contact-title">
  <div class="wrap page-hero__inner">
    <p class="eyebrow reveal">Contact</p>
    <h1 class="display reveal" id="contact-title" style="--d:.06s">We'd love to <span class="grad-text">hear from you</span></h1>
    <p class="lead reveal" style="--d:.12s">Share a few details and we'll get back to you within one business day.</p>
  </div>
</section>

<section class="section" style="padding-top:0" aria-label="Contact form and details">
  <div class="wrap contact-grid">
    <div class="form-card reveal">
      <?php simpliigence_contact_notice(); ?>
      <form class="form" aria-labelledby="contact-title" id="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
        <input type="hidden" name="action" value="simpliigence_contact">
        <?php wp_nonce_field( 'simpliigence_contact', 'simpliigence_nonce' ); ?>
        <input type="hidden" name="_ts" value="<?php echo esc_attr( time() ); ?>">
        <div class="hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
        <div class="field">
          <label for="f-name">Name</label>
          <input class="input" id="f-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name">
          <span class="field__error" id="e-name">Please enter your name.</span>
        </div>
        <div class="field">
          <label for="f-company">Company</label>
          <input class="input" id="f-company" name="company" type="text" autocomplete="organization">
        </div>
        <div class="field">
          <label for="f-email">Work email</label>
          <input class="input" id="f-email" name="email" type="email" autocomplete="email" inputmode="email" required aria-describedby="e-email">
          <span class="field__error" id="e-email">Please enter a valid email address.</span>
        </div>
        <div class="field">
          <label for="f-phone">Phone</label>
          <input class="input" id="f-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" aria-describedby="e-phone">
          <span class="field__error" id="e-phone">Please enter a valid phone number.</span>
        </div>
        <div class="field field--full">
          <label for="f-topic">What can we help with?</label>
          <select class="input" id="f-topic" name="topic" required aria-describedby="e-topic">
            <option>Choosing licences</option><option>Planning seat numbers</option><option>Purchase or renewal</option><option>Reviewing existing licences</option><option>Something else</option>
          </select>
          <span class="field__error" id="e-topic">Please choose a topic.</span>
        </div>
        <div class="field field--full">
          <label for="f-message">Message</label>
          <textarea class="input" id="f-message" name="message" rows="5" required aria-describedby="e-message"></textarea>
          <span class="field__error" id="e-message">Please add a short message.</span>
        </div>
        <div class="form__foot">
          <button class="btn btn--primary" type="submit">Send message <svg aria-hidden="true" focusable="false"><use href="#i-arrow"/></svg></button>
        </div>
      </form>
    </div>

    <aside class="info-stack">
      <section class="info-card reveal" style="--d:.08s" aria-labelledby="direct-title">
        <h2 id="direct-title">Reach us directly</h2>
        <ul class="info-list">
          <li class="info-item"><span class="info-item__icon"><svg aria-hidden="true" focusable="false"><use href="#i-pin"/></svg></span><div><small>Registered office</small><address>No. 161, 10th Main, 8th Cross, Indiranagar, Bengaluru, Karnataka, India 560038</address></div></li>
          <li class="info-item"><span class="info-item__icon"><svg aria-hidden="true" focusable="false"><use href="#i-mail"/></svg></span><div><small>Email</small><a href="mailto:finance_ops@simpliigencesolutions.com">finance_ops@simpliigencesolutions.com</a></div></li>
          <li class="info-item"><span class="info-item__icon"><svg aria-hidden="true" focusable="false"><use href="#i-clock"/></svg></span><div><small>Hours</small><p>Monday to Friday, 9:30 AM to 6:30 PM IST</p></div></li>
        </ul>
      </section>
      <section class="info-card company reveal" style="--d:.14s" aria-labelledby="company-title">
        <h2 id="company-title">Company details</h2>
        <p class="company__name">Simpliigence Solutions Private Limited</p>
        <dl>
          <div><dt>CIN</dt><dd>U46510KA2026PTC231144</dd></div>
          <div><dt>GSTIN</dt><dd>29ABVCS6351H1ZL</dd></div>
        </dl>
      </section>
    </aside>
  </div>
</section>
<?php endif;
get_footer();
