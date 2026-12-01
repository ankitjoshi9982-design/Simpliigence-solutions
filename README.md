# Simpliigence Solutions — website

Dark-theme, three-page website for Simpliigence Solutions (Home, About Us, Contact, plus Privacy Policy),
built from the approved content document. All on-page wording is taken from that document unchanged.

| Folder / file | What it is |
|---|---|
| `simpliigence-theme.zip` | **The WordPress theme, ready to upload.** |
| `wp-theme/simpliigence/` | The same theme, unzipped (source). |
| `static-site/` | Plain HTML/CSS version of the same site (used as the design source). |
| `tools/` | Scripts that build the theme from the static site. |

## Install on WordPress (managed hosting)

1. In wp-admin go to **Appearance → Themes → Add New Theme → Upload Theme**.
2. Choose `simpliigence-theme.zip`, click **Install Now**, then **Activate**.
3. That's it. On activation the theme automatically:
   - creates the **Home**, **About Us** (`/about-us/`) and **Contact** (`/contact/`) pages (pages that already exist with those addresses are reused, not overwritten),
   - publishes WordPress's **Privacy Policy** page (its built-in placeholder text is cleared; the page stays hidden from Google until you add the policy),
   - sets Home as the front page and turns on clean URLs (`/about-us/` instead of `?p=12`),
   - creates the **Main menu** (Home, About Us, Contact) and **Footer menu** (+ Privacy Policy).

### After activating

- **Logo** — Appearance → Customize → Site Identity → *Logo*. Until one is uploaded, the built-in "Simpliigence Solutions" wordmark is shown.
- **Browser tab icon** — Appearance → Customize → Site Identity → *Site Icon* (optional; the theme has its own until then).
- **Where contact-form emails go** — Appearance → Customize → *Simpliigence Settings*. Default: `finance_ops@simpliigencesolutions.com`.
- **Privacy Policy text** — Pages → Privacy Policy → paste the policy → Update. It becomes visible to Google automatically once it has text.
- **Delete WordPress's "Sample Page"** and "Hello world!" post if your host created them (Pages / Posts → Trash).
- **Email delivery** — managed hosts often block or spam-folder plain PHP mail. Install an SMTP plugin (e.g. *WP Mail SMTP*, or your host's own mail plugin) and connect your company mailbox. Every enquiry is also saved in wp-admin under **Enquiries**, so nothing is lost while email is being set up.
- **Site address** — Settings → General: use your final domain (e.g. `https://www.simpliigencesolutions.com`) before connecting Google Search Console.

## SEO

- Page titles and meta descriptions use the document's own wording; Open Graph/Twitter share image included.
- Structured data (`ProfessionalService` with address, hours and GSTIN; `WebSite`, `WebPage`/`AboutPage`/`ContactPage`, breadcrumbs, services on the home page).
- XML sitemap at `/wp-sitemap.xml` (pages only). Submit it in Google Search Console.
- Works alongside **Yoast SEO** or **Rank Math**: if either is active, the theme hands titles, descriptions and social tags to the plugin and only keeps the company structured data.

## Speed

- No page builder, no jQuery, no Google Fonts requests: Inter and Source Sans 3 are self-hosted and preloaded (≈77 KB).
- Visitors load one stylesheet (~33 KB) and one deferred script (~4 KB). WordPress emoji, embed and block-editor styles are removed on the designed pages.
- Recommended on managed hosting: turn on the host's page cache/CDN.

## Editing content

The wording is written into the page templates (`front-page.php`, `page-about-us.php`, `page-contact.php`) so the design stays exactly as approved.
To change text: edit `static-site/_build/build.py`, then run

```
python3 static-site/_build/build.py   # rebuild the static pages
python3 tools/build_wp_theme.py       # rebuild the theme + zip
```

and upload the new zip (Appearance → Themes → Add New → Upload → *Replace active with uploaded*).
