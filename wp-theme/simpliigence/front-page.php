<?php
defined( 'ABSPATH' ) || exit;
get_header();
if ( simpliigence_is_elementor_page() ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
else :
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="eyebrow reveal">Salesforce licensing, simplified</p>
      <h1 class="display reveal" id="hero-title" style="--d:.06s">Get Salesforce licensing <span class="grad-text">right from the start.</span></h1>
      <p class="lead reveal" style="--d:.12s">We help businesses figure out which Salesforce licences they need, how many to buy, and how to keep them working for the business year after year.</p>
      <div class="btn-row reveal" style="--d:.18s">
        <a class="btn btn--primary" href="<?php echo esc_url( simpliigence_page_url( 'contact' ) ); ?>">Start a conversation <svg aria-hidden="true" focusable="false"><use href="#i-arrow"/></svg></a>
        <a class="btn btn--ghost" href="#how-we-help">See how we help</a>
      </div>
      <ul class="highlights reveal" style="--d:.24s" aria-label="Highlights">
        <li class="highlight"><span class="highlight__icon"><svg aria-hidden="true" focusable="false"><use href="#i-check"/></svg></span><p><strong>Fit first:</strong> Licences chosen around how your teams actually work</p></li>
        <li class="highlight"><span class="highlight__icon"><svg aria-hidden="true" focusable="false"><use href="#i-check"/></svg></span><p><strong>Sized to reality:</strong> Seats planned around roles, not guesswork</p></li>
        <li class="highlight"><span class="highlight__icon"><svg aria-hidden="true" focusable="false"><use href="#i-check"/></svg></span><p><strong>Always in view:</strong> Clear visibility of what you have and how it's used</p></li>
      </ul>
    </div>

    <div class="hero__visual reveal" style="--d:.2s">
      <figure class="console" aria-hidden="true">
        <div class="console__inner">
          <div class="console__bar">
            <div class="console__dots"><i></i><i></i><i></i></div>
            <span class="sk sk--title"></span>
            <span class="sk-dot"></span>
          </div>
          <div class="console__stats">
            <div class="stat"><span class="sk sk--label"></span><span class="sk sk--value"></span></div>
            <div class="stat"><span class="sk sk--label"></span><span class="sk sk--value" style="width:46%"></span></div>
            <div class="stat"><span class="sk sk--label"></span><span class="sk sk--value" style="width:52%"></span></div>
          </div>
          <div class="console__panel">
            <div class="console__panel-head"><span class="sk sk--head"></span><span class="sk sk--label" style="width:22%"></span></div>
            <div class="bars">
              <div class="bar__row"><span class="sk sk--row"></span><span class="sk sk--num"></span><div class="bar"><i style="--w:95%"></i></div></div>
              <div class="bar__row"><span class="sk sk--row" style="width:40%"></span><span class="sk sk--num"></span><div class="bar bar--alt"><i style="--w:88%"></i></div></div>
              <div class="bar__row"><span class="sk sk--row" style="width:30%"></span><span class="sk sk--num"></span><div class="bar"><i style="--w:76%"></i></div></div>
              <div class="bar__row"><span class="sk sk--row" style="width:24%"></span><span class="sk sk--num" style="width:14px"></span><div class="bar bar--grey"><i style="--w:14%"></i></div></div>
            </div>
          </div>
        </div>
        <div class="console__float">
          <span class="console__float-icon"><svg aria-hidden="true" focusable="false"><use href="#i-calendar"/></svg></span>
          <div class="float__lines"><span class="sk sk--head" style="width:120px"></span><span class="sk sk--label" style="width:90px"></span></div>
        </div>
      </figure>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="problem-title">
  <div class="wrap statement">
    <div class="reveal">
      <h2 class="h2" id="problem-title">Licensing shouldn't be the hard part</h2>
    </div>
    <div class="statement__body reveal" style="--d:.1s">
      <p>Salesforce gives you a lot of choice: clouds, editions, add-ons and user types. That flexibility is great. It also means the decisions you make at purchase stick with you for a long time.</p>
      <p>Our job is to make those decisions simple, so your licences fit your business today and still make sense as it grows.</p>
    </div>
  </div>
</section>

<section class="section" id="how-we-help" aria-labelledby="help-title">
  <div class="wrap">
    <div class="section-head reveal">
      <h2 class="h2" id="help-title">How we help</h2>
    </div>
    <div class="cards">
      <article class="card reveal">
        <div class="card__top"><span class="card__icon"><svg aria-hidden="true" focusable="false"><use href="#i-target"/></svg></span></div>
        <h3 class="h3">Choosing the right licences</h3>
        <p>We start with your goals and processes, then match them to the editions, add-ons and user types that fit. You get a clear recommendation and the reasons behind it.</p>
      </article>
      <article class="card reveal" style="--d:.08s">
        <div class="card__top"><span class="card__icon"><svg aria-hidden="true" focusable="false"><use href="#i-users"/></svg></span></div>
        <h3 class="h3">Planning the right numbers</h3>
        <p>We look at roles, responsibilities and usage to work out how many licences you need, and where a lower-cost licence type does the job just as well.</p>
      </article>
      <article class="card reveal">
        <div class="card__top"><span class="card__icon"><svg aria-hidden="true" focusable="false"><use href="#i-calendar"/></svg></span></div>
        <h3 class="h3">Buying and renewing with confidence</h3>
        <p>From first purchase to adding seats and renewals, we handle the process and keep key dates on the calendar well ahead of time.</p>
      </article>
      <article class="card reveal" style="--d:.08s">
        <div class="card__top"><span class="card__icon"><svg aria-hidden="true" focusable="false"><use href="#i-pulse"/></svg></span></div>
        <h3 class="h3">Keeping licences in good shape</h3>
        <p>As people join, move or leave, we keep assignments up to date and share regular insights on usage, so you always know where things stand.</p>
      </article>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="how-title">
  <div class="wrap">
    <div class="section-head section-head--center reveal">
      <h2 class="h2" id="how-title">How it works</h2>
    </div>
    <ol class="steps">
      <li class="step reveal"><span class="step__num">1</span><h3 class="h3">Understand</h3><p>We get to know your teams, processes and Salesforce plans.</p></li>
      <li class="step reveal" style="--d:.1s"><span class="step__num">2</span><h3 class="h3">Recommend</h3><p>You get a clear licensing plan with options and reasoning.</p></li>
      <li class="step reveal" style="--d:.2s"><span class="step__num">3</span><h3 class="h3">Support</h3><p>We handle purchase and renewals and stay with you as your needs change.</p></li>
    </ol>
  </div>
</section>

<section class="section section--tight" aria-labelledby="beyond-title">
  <div class="wrap">
    <div class="band reveal">
      <div>
        <h2 class="h2" id="beyond-title">Beyond licensing</h2>
        <p>Licensing goes better when the platform behind it is set up well. When you need more, we can also help with Salesforce implementation, integration with your other business systems, and ongoing support, all from the same team.</p>
      </div>
      <div class="band__art" aria-hidden="true">
        <span class="service__icon"><svg aria-hidden="true" focusable="false"><use href="#i-layers"/></svg></span>
        <span class="service__icon"><svg aria-hidden="true" focusable="false"><use href="#i-swap"/></svg></span>
        <span class="service__icon"><svg aria-hidden="true" focusable="false"><use href="#i-headset"/></svg></span>
      </div>
    </div>
  </div>
</section>

<section class="section section--tight" aria-labelledby="cta-title">
  <div class="wrap">
    <div class="cta reveal">
      <h2 class="h2" id="cta-title">Have a Salesforce licensing question?</h2>
      <p>Whether you're buying for the first time or taking a fresh look at what you have, we're happy to talk it through.</p>
      <div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( simpliigence_page_url( 'contact' ) ); ?>">Get in touch <svg aria-hidden="true" focusable="false"><use href="#i-arrow"/></svg></a></div>
    </div>
  </div>
</section>
<?php endif;
get_footer();
