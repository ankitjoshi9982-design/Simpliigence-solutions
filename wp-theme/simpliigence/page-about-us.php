<?php
/* Template Name: About Us */
defined( 'ABSPATH' ) || exit;
get_header();
if ( simpliigence_is_elementor_page() ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
else :
?>
<section class="page-hero" aria-labelledby="about-title">
  <div class="wrap page-hero__inner">
    <p class="eyebrow reveal">About us</p>
    <h1 class="display reveal" id="about-title" style="--d:.06s">We make Salesforce licensing <span class="grad-text">simple</span></h1>
    <p class="lead reveal" style="--d:.12s">Simpliigence Solutions is a Bengaluru-based company focused on Salesforce licensing. We help businesses choose, buy and manage their Salesforce licences with clarity and confidence.</p>
  </div>
</section>

<section class="section" aria-labelledby="why-title">
  <div class="wrap split">
    <div class="reveal">
      <h2 class="h2" id="why-title" style="margin:0 0 28px">Why we do this</h2>
      <div class="prose">
        <p>Salesforce works best when it's set up around the people using it, and that starts with the licences. When the right people have the right access, teams adopt the platform faster and businesses get more value from what they invest.</p>
        <p>We started Simpliigence Solutions to make that part easy. Clear advice, a simple process and a team that stays with you after the purchase.</p>
      </div>
    </div>
    <div class="about-art reveal" style="--d:.1s" aria-hidden="true">
      <span class="about-art__ring"></span><span class="about-art__ring"></span><span class="about-art__ring"></span>
      <span class="about-art__core"><svg aria-hidden="true" focusable="false"><use href="#i-users"/></svg></span>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="work-title">
  <div class="wrap">
    <div class="section-head reveal">
      <h2 class="h2" id="work-title">How we work</h2>
    </div>
    <ul class="principles">
      <li class="principle reveal"><span class="principle__icon"><svg aria-hidden="true" focusable="false"><use href="#i-heart"/></svg></span><h3>Your needs come first</h3><p>Every recommendation starts with how your business runs.</p></li>
      <li class="principle reveal" style="--d:.06s"><span class="principle__icon"><svg aria-hidden="true" focusable="false"><use href="#i-eye"/></svg></span><h3>We keep it clear</h3><p>Plain-language advice, with the reasoning behind each option.</p></li>
      <li class="principle reveal" style="--d:.12s"><span class="principle__icon"><svg aria-hidden="true" focusable="false"><use href="#i-trend"/></svg></span><h3>We think long term</h3><p>Licence plans that stay right as your teams grow and change.</p></li>
      <li class="principle reveal" style="--d:.18s"><span class="principle__icon"><svg aria-hidden="true" focusable="false"><use href="#i-chat"/></svg></span><h3>We stay close</h3><p>One team for questions, purchases and renewals.</p></li>
    </ul>
  </div>
</section>

<section class="section section--tight" aria-labelledby="facts-title">
  <div class="wrap">
    <div class="section-head reveal">
      <h2 class="h2" id="facts-title">Quick facts</h2>
    </div>
    <dl class="facts reveal">
      <div class="fact"><dt><svg aria-hidden="true" focusable="false"><use href="#i-briefcase"/></svg>What we do</dt><dd>Salesforce licence selection, planning, procurement, renewals and ongoing management</dd></div>
      <div class="fact"><dt><svg aria-hidden="true" focusable="false"><use href="#i-pin"/></svg>Where we are</dt><dd>Bengaluru, India</dd></div>
      <div class="fact"><dt><svg aria-hidden="true" focusable="false"><use href="#i-users"/></svg>Who we work with</dt><dd>Businesses new to Salesforce and existing Salesforce customers</dd></div>
    </dl>
  </div>
</section>

<section class="section section--tight" aria-labelledby="cta-title">
  <div class="wrap">
    <div class="cta reveal">
      <h2 class="h2" id="cta-title">Let's talk about your Salesforce licensing.</h2>
      
      <div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( simpliigence_page_url( 'contact' ) ); ?>">Contact us <svg aria-hidden="true" focusable="false"><use href="#i-arrow"/></svg></a></div>
    </div>
  </div>
</section>
<?php endif;
get_footer();
