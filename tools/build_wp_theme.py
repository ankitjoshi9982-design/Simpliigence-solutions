"""Builds the WordPress theme from the static site so wording and markup stay identical.
Usage (from the repo root):  python3 tools/build_wp_theme.py
Output: wp-theme/simpliigence/  and  simpliigence-theme.zip (upload via Appearance -> Themes -> Add New -> Upload)."""
import os, re, shutil, sys, zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "static-site")
THEME = os.path.join(ROOT, "wp-theme", "simpliigence")
sys.path.insert(0, os.path.join(SRC, "_build"))
from partials import SPRITE, LOGO_MARK  # noqa: E402

LINKS = {
    'href="index.html"': 'href="<?php echo esc_url( home_url( \'/\' ) ); ?>"',
    'href="about.html"': 'href="<?php echo esc_url( simpliigence_page_url( \'about-us\' ) ); ?>"',
    'href="contact.html"': 'href="<?php echo esc_url( simpliigence_page_url( \'contact\' ) ); ?>"',
    'href="privacy.html"': 'href="<?php echo esc_url( simpliigence_privacy_url() ); ?>"',
}


def main_of(name):
    html = open(os.path.join(SRC, name), encoding="utf-8").read()
    m = re.search(r'<main id="main">\n(.*)\n</main>', html, re.S)
    body = m.group(1)
    for a, b in LINKS.items():
        body = body.replace(a, b)
    return body


def write(rel, text):
    path = os.path.join(THEME, rel)
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w", encoding="utf-8") as f:
        f.write(text)


if os.path.isdir(THEME):
    shutil.rmtree(THEME)
os.makedirs(THEME)

# ---- assets (copied as-is)
for sub in ("css", "fonts", "img"):
    shutil.copytree(os.path.join(SRC, "assets", sub), os.path.join(THEME, "assets", sub))

# JS: same behaviour, but the form posts to WordPress instead of opening an email app
js = open(os.path.join(SRC, "assets", "js", "main.js"), encoding="utf-8").read()
a = js.index("    form.addEventListener(\"submit\"")
b = js.index("  }\n", js.index("    });\n", a))
js = js[:a] + '''    form.addEventListener("submit", function (e) {
      var firstBad = null;
      form.querySelectorAll(".field").forEach(function (f) { if (!check(f) && !firstBad) firstBad = f; });
      if (firstBad) { e.preventDefault(); firstBad.querySelector(".input").focus(); return; }
      var btn = form.querySelector('button[type="submit"]');
      if (btn) { btn.disabled = true; btn.setAttribute("aria-busy", "true"); }
    });
''' + js[b:]
js = js.replace("  /* Contact form: validate, then open the visitor's email client with the details filled in.\n     Swap this for a form endpoint (e.g. your CRM or a form service) when one is ready. */",
                "  /* Contact form: validate in the browser; WordPress sends the email (see inc/contact-form.php). */")
write("assets/js/main.js", js)

# ---- style.css (theme header; real styles live in assets/css/styles.css)
write("style.css", """/*
Theme Name: Simpliigence Solutions
Theme URI: https://www.simpliigencesolutions.com/
Description: Custom dark theme for Simpliigence Solutions with Elementor support: Simpliigence widgets for every section, pre-built Home, About Us and Contact pages, self-hosted Inter and Source Sans 3 fonts, built-in contact form, structured data.
Version: 2.0.1
Requires at least: 6.5
Requires PHP: 7.4
License: Proprietary
Text Domain: simpliigence
*/
""")

# ---- inc/icons.php (sprite + logo)
sprite_php = SPRITE.replace("'", "\\'")
logo_h = LOGO_MARK.format(id="h").replace("'", "\\'")
logo_f = LOGO_MARK.format(id="f").replace("'", "\\'")
write("inc/icons.php", f"""<?php
/** SVG icon sprite and the temporary wordmark logo. */
defined( 'ABSPATH' ) || exit;

function simpliigence_sprite() {{
	echo '{sprite_php}';
}}
add_action( 'wp_body_open', 'simpliigence_sprite', 1 );

/**
 * Logo: uses the Custom Logo from Appearance -> Customize -> Site Identity when set,
 * otherwise the built-in "Simpliigence Solutions" wordmark.
 */
function simpliigence_logo( $where = 'h' ) {{
	$home = esc_url( home_url( '/' ) );
	if ( has_custom_logo() ) {{
		$id  = get_theme_mod( 'custom_logo' );
		$img = wp_get_attachment_image( $id, 'full', false, array( 'class' => 'logo__img', 'alt' => 'Simpliigence Solutions', 'loading' => 'h' === $where ? 'eager' : 'lazy', 'decoding' => 'async' ) );
		echo '<a class="logo logo--custom" href="' . $home . '" aria-label="Simpliigence Solutions — home">' . $img . '</a>';
		return;
	}}
	$mark = 'h' === $where ? '{logo_h}' : '{logo_f}';
	echo '<a class="logo" href="' . $home . '" aria-label="Simpliigence Solutions — home">' . $mark . '<span class="logo__text"><span class="logo__name">Simpl<span class="ii">ii</span>gence</span><span class="logo__sub">Solutions</span></span></a>';
}}
""")

# ---- header.php / footer.php
write("header.php", """<?php defined( 'ABSPATH' ) || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="backdrop" aria-hidden="true"></div>
<header class="site-header">
  <nav class="wrap nav" aria-label="Main">
    <?php simpliigence_logo( 'h' ); ?>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Open menu"><span></span></button>
    <?php simpliigence_menu( 'primary' ); ?>
  </nav>
</header>
<main id="main">
""")

write("footer.php", """<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
  <div class="wrap footer__top">
    <div class="footer__brand"><?php simpliigence_logo( 'f' ); ?></div>
    <nav class="footer__nav" aria-label="Footer">
      <?php simpliigence_menu( 'footer' ); ?>
    </nav>
  </div>
  <div class="wrap footer__bottom">
    <p>© 2026 Simpliigence Solutions Private Limited · CIN U46510KA2026PTC231144 · GSTIN 29ABVCS6351H1ZL</p>
    <p>Salesforce and related marks are trademarks of Salesforce, Inc.</p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
""")

# ---- templates
EL_OPEN = "if ( simpliigence_is_elementor_page() ) :\n\twhile ( have_posts() ) :\n\t\tthe_post();\n\t\tthe_content();\n\tendwhile;\nelse :\n?>\n"
EL_CLOSE = "\n<?php endif;\nget_footer();\n"

write("front-page.php", "<?php\ndefined( 'ABSPATH' ) || exit;\nget_header();\n" + EL_OPEN + main_of("index.html") + EL_CLOSE)

write("page-about-us.php", "<?php\n/* Template Name: About Us */\ndefined( 'ABSPATH' ) || exit;\nget_header();\n" + EL_OPEN + main_of("about.html") + EL_CLOSE)

contact = main_of("contact.html")
contact = contact.replace(
    '<form class="form" aria-labelledby="contact-title" id="contact-form" action="mailto:finance_ops@simpliigencesolutions.com" method="post" enctype="text/plain" data-to="finance_ops@simpliigencesolutions.com" novalidate>',
    '''<?php simpliigence_contact_notice(); ?>
      <form class="form" aria-labelledby="contact-title" id="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
        <input type="hidden" name="action" value="simpliigence_contact">
        <?php wp_nonce_field( 'simpliigence_contact', 'simpliigence_nonce' ); ?>
        <input type="hidden" name="_ts" value="<?php echo esc_attr( time() ); ?>">
        <div class="hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>''')
assert "admin-post.php" in contact, "contact form markup changed; update build_wp_theme.py"
write("page-contact.php", "<?php\n/* Template Name: Contact */\ndefined( 'ABSPATH' ) || exit;\nget_header();\n" + EL_OPEN + contact + EL_CLOSE)

# Generic pages (Privacy Policy, anything added later): title + editor content
write("page.php", """<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<?php if ( simpliigence_is_elementor_page() ) : while ( have_posts() ) : the_post(); the_content(); endwhile; else : ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero">
  <div class="wrap legal">
    <h1 class="display" style="font-size:clamp(2.25rem,4vw + .5rem,3.5rem)"><?php the_title(); ?></h1>
    <?php if ( '' !== trim( get_the_content() ) ) : ?>
    <div class="prose entry-content" style="margin-top:28px"><?php the_content(); ?></div>
    <?php endif; ?>
  </div>
</section>
<?php endwhile; ?>
<?php endif; ?>
<?php get_footer();
""")
shutil.copy(os.path.join(THEME, "page.php"), os.path.join(THEME, "index.php"))

# ---- functions.php + inc files are hand-written (copied from tools/theme-php/)
for fn in os.listdir(os.path.join(ROOT, "tools", "theme-php")):
    src = os.path.join(ROOT, "tools", "theme-php", fn)
    dst = os.path.join(THEME, "functions.php" if fn == "functions.php" else os.path.join("inc", fn))
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    shutil.copy(src, dst)

# screenshot shown in Appearance -> Themes (1200x900 crop of the home page, made by tools/screenshot.js)
shot = os.path.join(ROOT, "tools", "screenshot.png")
if os.path.exists(shot):
    shutil.copy(shot, os.path.join(THEME, "screenshot.png"))

# ---- zip
zpath = os.path.join(ROOT, "simpliigence-theme.zip")
with zipfile.ZipFile(zpath, "w", zipfile.ZIP_DEFLATED) as z:
    for dp, _, files in os.walk(THEME):
        for f in files:
            full = os.path.join(dp, f)
            z.write(full, os.path.relpath(full, os.path.dirname(THEME)))
print("theme built:", THEME)
print("zip:", zpath, os.path.getsize(zpath), "bytes")
