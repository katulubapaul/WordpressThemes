# Nkora

Nkora is a free, open-source WordPress theme for blogs and publications on any topic. Articles are the focus: a calm homepage, a distraction-free reading layout, and light and dark modes. You set everything from the WordPress dashboard, so you can make it your own without touching code.

![Nkora homepage](docs/screenshots/home-desktop.png)

- **License:** GPL v2 or later. You can use, modify, and redistribute it, including on client and commercial sites.
- **Requires:** WordPress 6.0+ and PHP 7.4+. No plugins, page builders, external fonts, or tracking scripts.
- **Author:** [Katuluba Paul](https://github.com/katulubapaul)

## Screenshots

The screenshots show a demo site called "Northwind Journal". All names, posts, and images are sample content. Your site shows your own title, posts, and profile.

| Homepage | Dark mode |
| --- | --- |
| ![Homepage](docs/screenshots/home-desktop.png) | ![Dark mode](docs/screenshots/home-dark.png) |
| **Article** | **Reading view with table of contents** |
| ![Article](docs/screenshots/article-desktop.png) | ![Reading view](docs/screenshots/article-reading.png) |
| **Category page** | **About page (built from your profile)** |
| ![Category](docs/screenshots/category-desktop.png) | ![About](docs/screenshots/about-desktop.png) |
| **Contact page** | **Search results** |
| ![Contact](docs/screenshots/contact-desktop.png) | ![Search](docs/screenshots/search-desktop.png) |
| **Optional setup screen** | **Customizer settings** |
| ![Setup screen](docs/screenshots/admin-setup.png) | ![Customizer](docs/screenshots/admin-customizer.png) |

| Mobile homepage | Mobile menu | Mobile article |
| --- | --- | --- |
| ![Mobile home](docs/screenshots/home-mobile.png) | ![Mobile menu](docs/screenshots/menu-mobile.png) | ![Mobile article](docs/screenshots/article-mobile.png) |

Full-length homepage: [docs/screenshots/home-desktop-full.png](docs/screenshots/home-desktop-full.png)

## Install

1. Download this repository (**Code → Download ZIP**) and unzip it.
2. Zip only the `nkora` folder, for example `zip -r nkora.zip nkora`.
3. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, choose `nkora.zip`, and click **Activate**.

Activating Nkora does not create content or change your settings. A notice offers the optional setup screen.

## Make it yours

Nkora reads your content from WordPress itself. A new site looks complete after these steps:

1. **Settings → General:** set the **Site Title** and **Tagline**. The tagline becomes the homepage headline and the footer text, unless you override them.
2. **Users → Profile:** set your **Display name** and **Biographical Info**. These appear on the About page and in author boxes. Every author on the site gets their own author box.
3. **Appearance → Nkora Setup (optional):** in one step, create About, Contact, Privacy Policy, and Terms pages, a homepage and posts page, menus, and any categories you type in. It never overwrites existing pages, menus, or categories, and you can run it again safely.
4. **Appearance → Customize → Nkora Theme:** fine-tune the design and text.

| Customizer section | What you can change | If left empty |
| --- | --- | --- |
| Colours and behaviour | Default colour mode, accent colours for light and dark mode, reading progress bar, table of contents | Blue accent, follows the visitor's device setting |
| Homepage hero | Eyebrow line, headline, introduction | Site title and tagline |
| Author profile | Name, role, biography, expertise list, photo | Site owner's user profile and Gravatar |
| Social links and contact | LinkedIn, GitHub, X, YouTube, Facebook, Instagram, public email, Contact page intro | Links are hidden |
| Newsletter | Show or hide, heading, text, button label, external provider URL | Built-in sign-up storage |
| Footer | Tagline | Site tagline |

You also configure these through standard WordPress screens:

- **Site Identity:** logo and site icon.
- **Menus:** three locations, Primary, Footer, and Legal.
- **Widgets:** two footer columns and an "After article" area.
- **Categories (Posts → Categories):** add as many as you like. Category descriptions appear on the homepage topic cards and category pages.

## Writing with Nkora

- **Featured article:** make a post sticky. Without one, the newest post is featured.
- **Editor's picks:** tick **Editor's pick** in the post editor sidebar. Without picks, the most-commented posts are shown.
- **Subtitle:** the post excerpt appears under the article title.
- **Table of contents:** built automatically when an article has three or more H2/H3 headings.
- **Images:** posts without a featured image get generated artwork in your accent colour.
- **Page intros:** the excerpt of the posts page and of the Contact page appears as their introduction.

## Newsletter and contact form

- **Newsletter with a provider** (Mailchimp, Buttondown, ConvertKit, and similar): paste your provider's form action URL and email field name in **Customize → Nkora Theme → Newsletter**.
- **Newsletter without a provider:** sign-ups are stored in WordPress under **Tools → Newsletter subscribers**, with CSV export. Developers can forward them with the `nkora_newsletter_subscribed` action.
- **Contact form:** use the **Contact** page template. Messages go to the contact email set in the Customizer, or to the site admin email if none is set. Sending relies on your server's mail setup, so install an SMTP plugin if mail does not arrive.

Both forms use nonces, a honeypot field, and rate limiting. With full-page caching, exclude pages that contain forms.

## Legal pages

The Privacy Policy and Terms and Conditions pages show generic starter text until you add your own content. That text is a template, not legal advice. Review it for your situation before you rely on it.

## Customizing the code

Edit the theme directly, or better, create a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/) so updates don't overwrite your changes.

- **Design tokens:** colours, fonts, spacing, and widths are CSS custom properties at the top of `nkora/assets/css/main.css`, for example `--nkora-accent` and `--nkora-serif`.
- **Templates:** a child theme can override any file in `nkora/template-parts/`.
- **Prefixes:** all PHP functions, options, and hooks start with `nkora_`.
- **Translations:** `nkora/languages/nkora.pot` contains every interface string. Translate it with Poedit or Loco Translate.
- **SEO:** the theme's meta tags and structured data switch off automatically when Yoast, Rank Math, All in One SEO, SEOPress, or The SEO Framework is active.

```
nkora/
  style.css, theme.json, functions.php, readme.txt, LICENSE, screenshot.png
  header.php, footer.php, searchform.php, comments.php
  front-page.php, index.php, archive.php, category.php, search.php,
  single.php, page.php, author.php, 404.php
  template-about.php, template-contact.php
  page-privacy-policy.php, page-terms-and-conditions.php
  template-parts/   card, page-header, newsletter, author-box, related, post-nav, legal, content-none
  inc/              options, icons, setup, enqueue, template-tags, toc, customizer,
                    meta-boxes, forms, seo, activation (setup screen)
  assets/           css/main.css, css/editor.css, js/main.js
  languages/        nkora.pot
```

## Contributing

Bug reports and pull requests are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## Credits and license

Nkora is Copyright 2026 Katuluba Paul and distributed under the [GNU General Public License v2 or later](LICENSE).

- Icon shapes are based on [Feather Icons](https://feathericons.com) (MIT License).
- The theme screenshot and demo images are abstract artwork made for this project and released under the same license as the theme.
