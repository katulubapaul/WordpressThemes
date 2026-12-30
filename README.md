# Nkora: WordPress theme

Nkora is a minimalist, editorial blog theme for technology writing (cloud, security, AI, software). No plugins, page builders, external fonts, or JavaScript libraries are required.

## Screenshots

| Homepage | Homepage (dark mode) |
| --- | --- |
| ![Homepage](docs/screenshots/home-desktop.png) | ![Homepage in dark mode](docs/screenshots/home-dark.png) |
| **Article** | **Article reading view with table of contents** |
| ![Article](docs/screenshots/article-desktop.png) | ![Article reading view](docs/screenshots/article-reading.png) |
| **Category page** | **About page** |
| ![Category](docs/screenshots/category-desktop.png) | ![About](docs/screenshots/about-desktop.png) |

| Mobile homepage | Mobile menu | Mobile article |
| --- | --- | --- |
| ![Mobile home](docs/screenshots/home-mobile.png) | ![Mobile menu](docs/screenshots/menu-mobile.png) | ![Mobile article](docs/screenshots/article-mobile.png) |

Full homepage: [docs/screenshots/home-desktop-full.png](docs/screenshots/home-desktop-full.png). The theme active in WordPress: [docs/screenshots/admin-themes.png](docs/screenshots/admin-themes.png). Sample photos are from picsum.photos and are not part of the theme.

## Install

1. Zip the `nkora` folder (`zip -r nkora.zip nkora`).
2. In WordPress go to **Appearance → Themes → Add New → Upload Theme**, upload the zip, and activate.

Requires WordPress 6.0+ and PHP 7.4+.

## What activation does (once)

Everything created is normal, editable content:

- Creates the eight starter categories (Cloud Computing, Artificial Intelligence, Cybersecurity, Software Development, Research and Innovation, Technology, Tutorials and Guides, Personal Insights) if they do not exist. Categories are never hardcoded; add, rename, or delete them under **Posts → Categories**. Category descriptions appear on the homepage topic cards and category pages.
- Creates pages: Home, Articles, About (About template), Contact (Contact template), Privacy Policy, Terms and Conditions.
- If the site still uses "Your latest posts", sets Home as the front page and Articles as the posts page.
- Creates Primary, Footer, and Legal menus when those locations are empty.

Privacy Policy and Terms show starter text until you add content to those pages. The starter text is a generic template, not legal advice; review it before publishing.

## Configure

**Appearance → Customize → Nkora Theme**

| Section | Controls |
| --- | --- |
| Colours and behaviour | Default colour mode (system/light/dark), accent colours, reading progress bar, table of contents |
| Homepage hero | Eyebrow, headline, introduction |
| Author profile | Name, role, biography, expertise list, photo (used on About, author box, structured data) |
| Social links and contact | LinkedIn, GitHub, X, YouTube, contact email. Empty fields are hidden. |
| Newsletter | Heading, text, button, optional external form action |
| Footer | Tagline |

Also: **Site Identity** for logo, **Menus** (Primary, Footer, Legal), **Widgets** (two footer columns, "After article").

## Content

- **Featured article** on the homepage: the newest sticky post, otherwise the newest post.
- **Editor's picks**: tick "Editor's pick" in the post editor sidebar. With no picks, the most commented posts are shown.
- **Subtitle**: the post excerpt is shown under the title on articles.
- **Table of contents**: built from H2/H3 headings when an article has three or more.
- **Reading time**: calculated at 225 words per minute.
- Posts without a featured image get generated artwork.
- Post formats are supported; non-standard formats show a badge on cards.

## Newsletter

- **External provider** (Mailchimp, Buttondown, ConvertKit...): paste the form action URL and the email field name in the Customizer.
- **Built in** (action URL empty): sign-ups are stored in WordPress and listed under **Tools → Newsletter subscribers** with CSV export. Hook `kp_newsletter_subscribed` (receives the email) to forward addresses to a service.

## Contact form

Sent with `wp_mail()` to the contact email (falls back to the admin email). It uses a nonce, a honeypot, and per-visitor throttling. Configure SMTP with a plugin for reliable delivery. If you use full-page caching, exclude pages with forms or the nonce may expire.

## Features

Responsive layouts, light/dark mode (remembered in the browser), sticky header, mobile menu, search panel, category filters, pagination, breadcrumbs, reading progress, back to top, share links with copy-link, related posts, previous/next navigation, author box, threaded comments, block editor styles and `theme.json` palette, JSON-LD (WebSite, Person, BlogPosting, BreadcrumbList), Open Graph tags. Meta and schema output switches off when Yoast, Rank Math, All in One SEO, SEOPress, or The SEO Framework is active.

## Structure

```
nkora/
  style.css, theme.json, functions.php
  header.php, footer.php, searchform.php, comments.php
  front-page.php, index.php (blog), archive.php, category.php, search.php,
  single.php, page.php, author.php, 404.php
  template-about.php, template-contact.php
  page-privacy-policy.php, page-terms-and-conditions.php
  template-parts/  card, page-header, newsletter, author-box, related, post-nav, legal, content-none
  inc/             options, icons, setup, enqueue, template-tags, toc, customizer, meta-boxes, forms, seo, activation
  assets/          css/main.css, css/editor.css, js/main.js
```

## Design system

Tokens are CSS custom properties at the top of `assets/css/main.css`: neutral palette, one accent, serif headings and reading text, sans UI text, 1240px container, 720px reading column. Fonts are system stacks, so nothing is downloaded.

## Testing performed

Loaded in WordPress 6.7 (WordPress Playground, PHP 8.3) with `WP_DEBUG` on and sample posts: home, single, category, search (results, empty, no match), author, About, Contact, Privacy, Terms, and 404 render without PHP notices. Checked at 1440px and 390px widths in light and dark mode with no horizontal overflow. Not tested: the contact and newsletter form submissions end to end, mail delivery, comment threading, and the Customizer UI.

## License

GPL v2 or later.
