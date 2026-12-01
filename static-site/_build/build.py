"""Generates index.html, about.html, contact.html and privacy.html from shared partials.
Usage: python3 _build/build.py   (run from the simpliigence/ folder)"""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from partials import page, icon, SITE, ORG_ID

OUT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))


def crumbs(*items):
    return {"@type": "BreadcrumbList", "itemListElement": [
        {"@type": "ListItem", "position": i + 1, "name": n, "item": u} for i, (n, u) in enumerate(items)
    ]}


def cta(title, text, label, href="contact.html"):
    return f"""<section class="section section--tight" aria-labelledby="cta-title">
  <div class="wrap">
    <div class="cta reveal">
      <h2 class="h2" id="cta-title">{title}</h2>
      {f"<p>{text}</p>" if text else ""}
      <div class="btn-row"><a class="btn btn--primary" href="{href}">{label} {icon("arrow")}</a></div>
    </div>
  </div>
</section>"""


# ---------------------------------------------------------------- HOME
home_main = f"""<section class="hero" aria-labelledby="hero-title">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="eyebrow reveal">Salesforce licensing, simplified</p>
      <h1 class="display reveal" id="hero-title" style="--d:.06s">Get Salesforce licensing <span class="grad-text">right from the start.</span></h1>
      <p class="lead reveal" style="--d:.12s">We help businesses figure out which Salesforce licences they need, how many to buy, and how to keep them working for the business year after year.</p>
      <div class="btn-row reveal" style="--d:.18s">
        <a class="btn btn--primary" href="contact.html">Start a conversation {icon("arrow")}</a>
        <a class="btn btn--ghost" href="#how-we-help">See how we help</a>
      </div>
      <ul class="highlights reveal" style="--d:.24s" aria-label="Highlights">
        <li class="highlight"><span class="highlight__icon">{icon("check")}</span><p><strong>Fit first:</strong> Licences chosen around how your teams actually work</p></li>
        <li class="highlight"><span class="highlight__icon">{icon("check")}</span><p><strong>Sized to reality:</strong> Seats planned around roles, not guesswork</p></li>
        <li class="highlight"><span class="highlight__icon">{icon("check")}</span><p><strong>Always in view:</strong> Clear visibility of what you have and how it's used</p></li>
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
          <span class="console__float-icon">{icon("calendar")}</span>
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
        <div class="card__top"><span class="card__icon">{icon("target")}</span></div>
        <h3 class="h3">Choosing the right licences</h3>
        <p>We start with your goals and processes, then match them to the editions, add-ons and user types that fit. You get a clear recommendation and the reasons behind it.</p>
      </article>
      <article class="card reveal" style="--d:.08s">
        <div class="card__top"><span class="card__icon">{icon("users")}</span></div>
        <h3 class="h3">Planning the right numbers</h3>
        <p>We look at roles, responsibilities and usage to work out how many licences you need, and where a lower-cost licence type does the job just as well.</p>
      </article>
      <article class="card reveal">
        <div class="card__top"><span class="card__icon">{icon("calendar")}</span></div>
        <h3 class="h3">Buying and renewing with confidence</h3>
        <p>From first purchase to adding seats and renewals, we handle the process and keep key dates on the calendar well ahead of time.</p>
      </article>
      <article class="card reveal" style="--d:.08s">
        <div class="card__top"><span class="card__icon">{icon("pulse")}</span></div>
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
        <span class="service__icon">{icon("layers")}</span>
        <span class="service__icon">{icon("swap")}</span>
        <span class="service__icon">{icon("headset")}</span>
      </div>
    </div>
  </div>
</section>

{cta("Have a Salesforce licensing question?", "Whether you're buying for the first time or taking a fresh look at what you have, we're happy to talk it through.", "Get in touch")}"""

home = page(
    file="index.html",
    title="Get Salesforce licensing right from the start. | Simpliigence Solutions",
    description="We help businesses figure out which Salesforce licences they need, how many to buy, and how to keep them working for the business year after year.",
    active="index.html",
    main=home_main,
    jsonld_extra=lambda url: [
        {"@type": "WebPage", "@id": url + "#webpage", "url": url, "name": "Get Salesforce licensing right from the start. | Simpliigence Solutions",
         "isPartOf": {"@id": SITE + "/#website"}, "about": {"@id": ORG_ID}, "inLanguage": "en-IN"},
        {"@type": "Service", "name": "How we help", "provider": {"@id": ORG_ID}, "areaServed": "IN",
         "serviceType": "Salesforce licensing",
         "hasOfferCatalog": {"@type": "OfferCatalog", "name": "How we help", "itemListElement": [
             {"@type": "Offer", "itemOffered": {"@type": "Service", "name": n, "description": d}} for n, d in [
                 ("Choosing the right licences", "We start with your goals and processes, then match them to the editions, add-ons and user types that fit. You get a clear recommendation and the reasons behind it."),
                 ("Planning the right numbers", "We look at roles, responsibilities and usage to work out how many licences you need, and where a lower-cost licence type does the job just as well."),
                 ("Buying and renewing with confidence", "From first purchase to adding seats and renewals, we handle the process and keep key dates on the calendar well ahead of time."),
                 ("Keeping licences in good shape", "As people join, move or leave, we keep assignments up to date and share regular insights on usage, so you always know where things stand."),
             ]]}},
    ],
)

# ---------------------------------------------------------------- ABOUT
about_main = f"""<section class="page-hero" aria-labelledby="about-title">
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
      <span class="about-art__core">{icon("users")}</span>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="work-title">
  <div class="wrap">
    <div class="section-head reveal">
      <h2 class="h2" id="work-title">How we work</h2>
    </div>
    <ul class="principles">
      <li class="principle reveal"><span class="principle__icon">{icon("heart")}</span><h3>Your needs come first</h3><p>Every recommendation starts with how your business runs.</p></li>
      <li class="principle reveal" style="--d:.06s"><span class="principle__icon">{icon("eye")}</span><h3>We keep it clear</h3><p>Plain-language advice, with the reasoning behind each option.</p></li>
      <li class="principle reveal" style="--d:.12s"><span class="principle__icon">{icon("trend")}</span><h3>We think long term</h3><p>Licence plans that stay right as your teams grow and change.</p></li>
      <li class="principle reveal" style="--d:.18s"><span class="principle__icon">{icon("chat")}</span><h3>We stay close</h3><p>One team for questions, purchases and renewals.</p></li>
    </ul>
  </div>
</section>

<section class="section section--tight" aria-labelledby="facts-title">
  <div class="wrap">
    <div class="section-head reveal">
      <h2 class="h2" id="facts-title">Quick facts</h2>
    </div>
    <dl class="facts reveal">
      <div class="fact"><dt>{icon("briefcase")}What we do</dt><dd>Salesforce licence selection, planning, procurement, renewals and ongoing management</dd></div>
      <div class="fact"><dt>{icon("pin")}Where we are</dt><dd>Bengaluru, India</dd></div>
      <div class="fact"><dt>{icon("users")}Who we work with</dt><dd>Businesses new to Salesforce and existing Salesforce customers</dd></div>
    </dl>
  </div>
</section>

{cta("Let's talk about your Salesforce licensing.", "", "Contact us")}"""

about = page(
    file="about.html",
    title="About Us | We make Salesforce licensing simple | Simpliigence Solutions",
    description="Simpliigence Solutions is a Bengaluru-based company focused on Salesforce licensing. We help businesses choose, buy and manage their Salesforce licences with clarity and confidence.",
    active="about.html",
    main=about_main,
    jsonld_extra=lambda url: [
        {"@type": "AboutPage", "@id": url + "#webpage", "url": url, "name": "About Simpliigence Solutions",
         "isPartOf": {"@id": SITE + "/#website"}, "about": {"@id": ORG_ID}, "inLanguage": "en-IN"},
        crumbs(("Home", SITE + "/"), ("About Us", url)),
    ],
)

# ---------------------------------------------------------------- CONTACT
topics = ["Choosing licences", "Planning seat numbers", "Purchase or renewal", "Reviewing existing licences", "Something else"]
opts = "".join(f"<option>{t}</option>" for t in topics)

contact_main = f"""<section class="page-hero" aria-labelledby="contact-title">
  <div class="wrap page-hero__inner">
    <p class="eyebrow reveal">Contact</p>
    <h1 class="display reveal" id="contact-title" style="--d:.06s">We'd love to <span class="grad-text">hear from you</span></h1>
    <p class="lead reveal" style="--d:.12s">Share a few details and we'll get back to you within one business day.</p>
  </div>
</section>

<section class="section" style="padding-top:0" aria-label="Contact form and details">
  <div class="wrap contact-grid">
    <div class="form-card reveal">
      <form class="form" aria-labelledby="contact-title" id="contact-form" action="mailto:finance_ops@simpliigencesolutions.com" method="post" enctype="text/plain" data-to="finance_ops@simpliigencesolutions.com" novalidate>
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
            {opts}
          </select>
          <span class="field__error" id="e-topic">Please choose a topic.</span>
        </div>
        <div class="field field--full">
          <label for="f-message">Message</label>
          <textarea class="input" id="f-message" name="message" rows="5" required aria-describedby="e-message"></textarea>
          <span class="field__error" id="e-message">Please add a short message.</span>
        </div>
        <div class="form__foot">
          <button class="btn btn--primary" type="submit">Send message {icon("arrow")}</button>
        </div>
      </form>
    </div>

    <aside class="info-stack">
      <section class="info-card reveal" style="--d:.08s" aria-labelledby="direct-title">
        <h2 id="direct-title">Reach us directly</h2>
        <ul class="info-list">
          <li class="info-item"><span class="info-item__icon">{icon("pin")}</span><div><small>Registered office</small><address>No. 161, 10th Main, 8th Cross, Indiranagar, Bengaluru, Karnataka, India 560038</address></div></li>
          <li class="info-item"><span class="info-item__icon">{icon("mail")}</span><div><small>Email</small><a href="mailto:finance_ops@simpliigencesolutions.com">finance_ops@simpliigencesolutions.com</a></div></li>
          <li class="info-item"><span class="info-item__icon">{icon("clock")}</span><div><small>Hours</small><p>Monday to Friday, 9:30 AM to 6:30 PM IST</p></div></li>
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
</section>"""

contact = page(
    file="contact.html",
    title="Contact | We'd love to hear from you | Simpliigence Solutions",
    description="Share a few details and we'll get back to you within one business day.",
    active="contact.html",
    main=contact_main,
    jsonld_extra=lambda url: [
        {"@type": "ContactPage", "@id": url + "#webpage", "url": url, "name": "Contact Simpliigence Solutions",
         "isPartOf": {"@id": SITE + "/#website"}, "about": {"@id": ORG_ID}, "inLanguage": "en-IN"},
        crumbs(("Home", SITE + "/"), ("Contact", url)),
    ],
)

# ---------------------------------------------------------------- PRIVACY (placeholder, noindex until final)
privacy_main = """<section class="page-hero">
  <div class="wrap legal">
    <h1 class="display" style="font-size:clamp(2.25rem,4vw + .5rem,3.5rem)">Privacy Policy</h1>
  </div>
</section>"""

privacy = page(
    file="privacy.html",
    title="Privacy Policy | Simpliigence Solutions",
    description="Privacy Policy | Simpliigence Solutions Private Limited",
    active="",
    main=privacy_main,
    jsonld_extra=lambda url: [crumbs(("Home", SITE + "/"), ("Privacy Policy", url))],
).replace('content="index, follow, max-image-preview:large"', 'content="noindex, follow"')

for name, html in [("index.html", home), ("about.html", about), ("contact.html", contact), ("privacy.html", privacy)]:
    with open(os.path.join(OUT, name), "w", encoding="utf-8") as f:
        f.write(html)
    print("wrote", name, len(html.encode()), "bytes")
