# Nkora

**A free, open-source editorial theme for WordPress blogs and publications.**

Nkora is built for writers who want their articles to be the focus. It has a calm homepage, a distraction-free reading layout, light and dark modes, and the features a serious blog needs: table of contents, newsletter, contact form, related posts, structured data. It runs without plugins, page builders, or external services, and you set everything from the WordPress dashboard.

![Nkora homepage](docs/screenshots/home-desktop.png)

<p align="center">
  <a href="https://github.com/katulubapaul/WordpressThemes/releases/latest/download/nkora.zip"><strong>Download nkora.zip</strong></a>
  &nbsp;·&nbsp;
  <a href="#installation">Installation</a>
  &nbsp;·&nbsp;
  <a href="#setting-up-your-site">Setup guide</a>
  &nbsp;·&nbsp;
  <a href="#features">Features</a>
  &nbsp;·&nbsp;
  <a href="#faq-and-troubleshooting">FAQ</a>
</p>

| | |
| --- | --- |
| **Version** | 1.0.0 |
| **Requires** | WordPress 6.0 or later, PHP 7.4 or later |
| **Tested with** | WordPress 6.7, PHP 8.3 |
| **License** | [GPL v2 or later](LICENSE): free to use, modify, and share, including on client and commercial sites |
| **Author** | [Katuluba Paul](https://github.com/katulubapaul) |

---

## Contents

- [Screenshots](#screenshots)
- [Features](#features)
- [Installation](#installation)
- [Setting up your site](#setting-up-your-site)
- [Customizer reference](#customizer-reference)
- [Writing and publishing](#writing-and-publishing)
- [Newsletter](#newsletter)
- [Contact form](#contact-form)
- [Pages and templates](#pages-and-templates)
- [Customizing the code](#customizing-the-code)
- [FAQ and troubleshooting](#faq-and-troubleshooting)
- [Building a release](#building-a-release)
- [Contributing](#contributing)
- [Changelog](#changelog)
- [Credits and license](#credits-and-license)

---

## Screenshots

These screenshots come from a demo site called "Northwind Journal". All names, posts, and images are sample content. Your site shows your own title, posts, and profile.

| Homepage | Dark mode |
| --- | --- |
| ![Homepage](docs/screenshots/home-desktop.png) | ![Homepage in dark mode](docs/screenshots/home-dark.png) |
| **Article** | **Reading view with table of contents** |
| ![Article header](docs/screenshots/article-desktop.png) | ![Article body with table of contents and share links](docs/screenshots/article-reading.png) |
| **Article in dark mode** | **Category page** |
| ![Article in dark mode](docs/screenshots/article-dark.png) | ![Category page](docs/screenshots/category-desktop.png) |
| **About page** | **Contact page** |
| ![About page](docs/screenshots/about-desktop.png) | ![Contact page](docs/screenshots/contact-desktop.png) |
| **Search results** | **Customizer settings** |
| ![Search results](docs/screenshots/search-desktop.png) | ![Customizer panel](docs/screenshots/admin-customizer.png) |

| Mobile homepage | Mobile menu | Mobile article |
| --- | --- | --- |
| ![Mobile homepage](docs/screenshots/home-mobile.png) | ![Mobile menu](docs/screenshots/menu-mobile.png) | ![Mobile article](docs/screenshots/article-mobile.png) |

The optional setup screen:

![Nkora Setup screen](docs/screenshots/admin-setup.png)

Full-length homepage: [docs/screenshots/home-desktop-full.png](docs/screenshots/home-desktop-full.png)

---

## Features

### Design

- Minimalist editorial design: serif headlines and body text, sans-serif interface text, generous whitespace, and one accent colour.
- **Light and dark modes.** By default the site follows the visitor's device setting. The header toggle switches modes, and the browser remembers the choice. The page renders in the correct mode from the start, with no flash of the wrong colours.
- Accent colours are configurable separately for light and dark mode.
- Responsive from large desktops down to small phones, tested for no horizontal scrolling at 1440px and 390px.
- Restrained motion: subtle hover lifts, image zoom on cards, and underline transitions. All motion is turned off for visitors who set "reduce motion" on their device.
- System font stacks (Charter/Georgia for serif, the platform UI font for sans). No web fonts are downloaded.
- Generated abstract artwork in your accent colour for posts without a featured image, so grids never show empty boxes.
- Print styles that hide navigation and forms and print link URLs.

### Homepage

- **Hero** with an eyebrow line, a large headline, an optional introduction, and buttons for "Read latest articles" and "About the author". It defaults to your site title and tagline.
- **Featured article**: a large image with the headline and excerpt. It uses your newest sticky post, or the newest post if none is sticky.
- **Latest articles**: a responsive three-column grid (two on tablets, one on phones).
- **Explore by topic**: cards for your categories with article counts and descriptions.
- **Editor's picks**: a numbered list of posts you flag in the editor. Without picks it falls back to the most-commented posts.
- **Newsletter** sign-up section.
- Any content you add to the page set as your homepage appears below the picks.

### Articles

- Large title with the excerpt as a subtitle, author byline with avatar, publication date, an "Updated" date when the post changed more than a week after publishing, and reading time (225 words per minute).
- Full-width featured image with caption.
- **Table of contents**, generated from H2 and H3 headings when an article has three or more. On desktop it sits in a sticky sidebar and highlights the section you are reading. On tablets and phones it is a collapsible box above the article. It can be turned off in the Customizer.
- **Reading progress bar** along the top of the window (can be turned off).
- **Share links** for X, LinkedIn, Facebook, WhatsApp, and email, plus a **Copy link** button that confirms when the link is copied. On desktop they appear in the sidebar and again below the article.
- Typography for paragraphs, H2–H4 headings, block quotes and pull quotes, nested lists, tables (scroll horizontally on small screens), inline code, code blocks (scroll instead of overflowing), images, captions, embeds, buttons, details, and highlights.
- Tags, multi-page articles (`<!--nextpage-->`), and post formats (aside, gallery, image, link, quote, video, audio). Non-standard formats show a label on cards.
- **Author box** with avatar, name, role, biography, and links. Works for every author on the site.
- **Previous and next article** navigation.
- Threaded **comments** with styled forms.
- **Related articles**: three posts from the same categories, filled with recent posts when there are not enough.

### Navigation and archives

- Sticky header with logo or site title, primary menu (with dropdown sub-menus), a newsletter button, search, and the colour-mode toggle.
- Mobile menu with a full-width panel. It closes with Escape or when you pick a link.
- Search panel that opens from the header and focuses the search field.
- **Breadcrumbs** on articles, pages, archives, and search results.
- **Category filter** pills on the blog, category, and archive pages. They scroll sideways on phones instead of wrapping.
- **Category pages** with the category title and description, a featured article, and a grid of the rest.
- Tag, date, and author archives.
- **Search page** with a result count, list-style results with images, a prompt when the search is empty, and a "no results" state with topic suggestions.
- Numbered pagination with previous and next arrows.
- Helpful **404 page** with search and links home.
- **Back-to-top** button that appears after scrolling.

### Built-in pages

- **About** template built from your profile: name, role, biography, photo, a list of expertise areas, social links, a contact button, and your latest articles.
- **Contact** template with a working form and your email and social links.
- **Privacy Policy** and **Terms and Conditions** layouts with starter text until you write your own.
- An author archive with the author's avatar and bio.

### Configuration without code

- Every text, colour, and link is set in **Appearance → Customize → Nkora Theme**. See the [Customizer reference](#customizer-reference).
- Empty settings fall back to WordPress data (site title, tagline, user profiles), so a fresh install already looks finished.
- An **optional setup screen** (Appearance → Nkora Setup) creates starter pages, menus, and categories in one step. It never overwrites existing content.
- Three menu locations: Primary, Footer, and Legal.
- Three widget areas: Footer column 1, Footer column 2, and After article.
- Custom logo and site icon.
- Categories are fully managed in WordPress. Nothing is hardcoded.

### Block editor (Gutenberg)

- Editor styles that match the front end, so posts look the same while you write.
- `theme.json` with the theme's colour palette, font families, font sizes, and a 720px content width.
- Wide and full alignment support, responsive embeds, and core block styles.

### SEO

- Semantic HTML5 landmarks and heading order.
- **Structured data (JSON-LD)**: `WebSite` with a search action, `Person` for the site owner, `BlogPosting` for articles, and `BreadcrumbList`.
- Meta description, Open Graph, and Twitter card tags.
- Search results are marked `noindex`.
- If Yoast SEO, Rank Math, All in One SEO, SEOPress, or The SEO Framework is active, the theme turns off its own meta and structured data so nothing is duplicated.

### Accessibility

- Skip-to-content link, visible focus outlines, and full keyboard navigation for menus, dropdowns, search, toggles, and forms.
- Correct ARIA states on the menu, search, and colour toggles, and labelled navigation regions.
- Announcements for the copy-link status and form results.
- Respects the visitor's reduced-motion setting.

### Performance

- One CSS file and one small, dependency-free JavaScript file, loaded with `defer`.
- No web fonts, icon fonts, jQuery, CDNs, or tracking. Icons are inline SVG.
- Responsive image sizes, lazy-loaded card images, and a high-priority hero image.
- Removes WordPress's emoji script and generator tag.

### Security

- All output escaped, all input sanitized and validated.
- Nonces and capability checks on every form and admin action.
- Spam protection on public forms: honeypot field, rate limiting (one newsletter sign-up per 20 seconds and one contact message per minute per visitor), and length limits.
- Contact-form headers are sanitized against header injection. The subscriber CSV export is protected against spreadsheet formula injection.

### Translation-ready

- Every interface string is translatable with the `nkora` text domain. A template file is included at `nkora/languages/nkora.pot`.

---

## Installation

### Option 1: Upload in WordPress (recommended)

1. Download **[nkora.zip](https://github.com/katulubapaul/WordpressThemes/releases/latest/download/nkora.zip)** from the [latest release](https://github.com/katulubapaul/WordpressThemes/releases/latest). Do not unzip it.
2. In your WordPress dashboard, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose `nkora.zip`, click **Install Now**, then click **Activate**.

> Use the zip from the **Releases** page. GitHub's green **Code → Download ZIP** button packages the whole repository, which WordPress cannot install as a theme.

### Option 2: WP-CLI

```bash
wp theme install https://github.com/katulubapaul/WordpressThemes/releases/latest/download/nkora.zip --activate
```

### Option 3: From source

```bash
git clone https://github.com/katulubapaul/WordpressThemes.git
cp -r WordpressThemes/nkora /path/to/wordpress/wp-content/themes/
```

Then activate **Nkora** under **Appearance → Themes**.

### Updating

Download the new `nkora.zip` and upload it the same way. WordPress asks whether to replace the installed version. Choose **Replace current with uploaded**. Your settings, menus, and content are kept. Put any code changes in a [child theme](#child-themes) so updates don't overwrite them.

---

## Setting up your site

Activating Nkora does not create content or change your settings. A notice links to the optional setup screen. These steps take a new site from empty to finished in about ten minutes.

### 1. Site title and tagline

**Settings → General.** The **Site Title** appears in the header, footer, and browser tab. The **Tagline** becomes the homepage headline and footer text unless you set your own in the Customizer, so write it as one clear sentence about your blog.

### 2. Your profile

**Users → Profile.** Set **Display name publicly as** and fill in **Biographical Info**. Nkora uses them on the About page and in the author box under your articles. Your photo comes from [Gravatar](https://gravatar.com), or you can upload one in the Customizer (step 4).

Other authors fill in their own profiles. Each one gets their own author box and author page.

### 3. Run Nkora Setup (optional)

Go to **Appearance → Nkora Setup**, choose what to create, and click **Run setup**:

| Option | What it does |
| --- | --- |
| **Pages** | Creates About (About template), Contact (Contact template), Privacy Policy, and Terms and Conditions pages. Publishes WordPress's draft Privacy Policy page if it exists. |
| **Homepage** | Creates **Home** and **Articles** pages and sets them as the homepage and posts page under Settings → Reading. Your posts are then listed at `/articles/`. |
| **Menus** | Creates and assigns Primary and Footer menus (Articles, About, Contact) and a Legal menu (Privacy Policy, Terms), but only for menu locations that are empty. |
| **Categories** | Creates the categories you type, one per line, with an optional description after a vertical bar. |

Example category list:

```
Technology | Software, tools, and the industry
Design | Interfaces, typography, and craft
Tutorials | Step-by-step guides
Personal | Notes and reflections
```

Pages, menus, and categories that already exist are left alone, so running setup again is safe. Everything it creates is ordinary WordPress content you can edit or delete.

If you skip setup, create these yourself: add a page and choose the **About / Author** or **Contact** template, give legal pages the slugs `privacy-policy` and `terms-and-conditions`, and build menus under Appearance → Menus.

### 4. Customize

Open **Appearance → Customize → Nkora Theme** and adjust anything you like: accent colour, homepage headline, your role and photo, social links, newsletter text. The preview updates as you go. See the [full reference](#customizer-reference) below.

Also check:

- **Site Identity**: upload a logo (it replaces the text title in the header) and a site icon.
- **Menus**: rename or reorder items, add category links, or add sub-menus to the Primary menu.
- **Widgets**: add blocks to the footer columns or the After article area.

### 5. Write your first article

Add a featured image and an excerpt (the excerpt becomes the subtitle and search description), choose a category, and publish. See [Writing and publishing](#writing-and-publishing) for featured posts and editor's picks.

### 6. Before launch

- Replace the starter text on the Privacy Policy and Terms pages with your own. The starter text is a generic template, not legal advice.
- Send yourself a test message from the Contact page to check mail delivery.
- Decide how newsletter sign-ups are handled (see [Newsletter](#newsletter)).
- Delete WordPress's "Hello world!" post and "Sample Page" if you don't need them.

---

## Customizer reference

All settings are in **Appearance → Customize → Nkora Theme**.

### Colours and behaviour

| Setting | Default | Notes |
| --- | --- | --- |
| Default colour mode | Follow device setting | Or always Light or always Dark. Visitors can still switch with the header toggle. |
| Accent colour (light mode) | `#2447c7` | Links, labels, highlights, progress bar, artwork |
| Accent colour (dark mode) | `#8fa8ff` | Use a lighter tone so it reads well on dark backgrounds |
| Show reading progress bar | On | Article pages only |
| Show table of contents | On | Appears when an article has three or more H2/H3 headings |

### Homepage hero

| Setting | If left empty |
| --- | --- |
| Eyebrow text | The site title (hidden if there is no tagline) |
| Headline | The site tagline, or the site title if there is no tagline |
| Introduction | Hidden |

### Author profile

This describes the **site owner**: the administrator whose email matches Settings → General → Administration Email Address. It is used on the About page, in the owner's author box, and in structured data.

| Setting | If left empty |
| --- | --- |
| Name | Your user display name |
| Role or title | Hidden |
| Biography | Your user Biographical Info |
| Areas of expertise | The About page section is hidden. Enter one item per line. |
| Profile photo | Your Gravatar |

### Social links and contact

| Setting | Notes |
| --- | --- |
| LinkedIn, GitHub, X, YouTube, Facebook, Instagram | Full profile URLs. Empty fields are hidden. Links appear in the footer, About page, Contact page, and the owner's author box. |
| Contact email | Receives contact-form messages and is shown on the Contact page (obfuscated against spam bots). If empty, messages go to the admin email and no address is shown. |
| Contact page introduction | Text under the Contact page title. The page's own excerpt takes priority. |

### Newsletter

| Setting | Default |
| --- | --- |
| Show the newsletter section and header button | On |
| Heading | "Get new articles by email." |
| Text | A short description |
| Button label | "Subscribe" (also used for the header button) |
| External form action URL | Empty, so sign-ups are stored in WordPress |
| External email field name | `email` |

### Footer

| Setting | If left empty |
| --- | --- |
| Footer tagline | The site tagline |

---

## Writing and publishing

| To do this | Do this |
| --- | --- |
| Feature a post on the homepage | Make it sticky: **Quick Edit → Make this post sticky**, or **Post → Summary → Stick to the top of the blog** in the editor. The newest sticky post is featured. |
| Add a post to Editor's picks | Tick **Editor's pick** in the post editor sidebar. The homepage shows up to four. |
| Add a subtitle | Write an **excerpt**. It appears under the title and is used for the meta description. |
| Get a table of contents | Structure the article with H2 and H3 headings (three or more). |
| Describe a category | Add a description under **Posts → Categories**. It appears on topic cards and the category page. |
| Add an intro to the blog page | Give the posts page an excerpt. Otherwise the site tagline is used. |
| Use a post format | Choose one in the editor sidebar (aside, gallery, image, link, quote, video, audio). |

Recommended featured image size: **1600 × 1000 px** (16:10). The theme generates these sizes:

| Size name | Dimensions | Used for |
| --- | --- | --- |
| `nkora-hero` | 1600 × 1000, cropped | Featured article, single article image |
| `nkora-card` | 800 × 500, cropped | Article cards, About photo |
| `nkora-thumb` | 240 × 240, cropped | Profile photo |

If you install Nkora on a site that already has images, regenerate thumbnails (for example with the Regenerate Thumbnails plugin) so older images get these sizes.

The blog, category, tag, date, and author pages show 9 posts per page, and search shows 10. Nkora sets these itself, so changing Settings → Reading → "Blog pages show at most" has no effect.

---

## Newsletter

The newsletter section appears on the homepage and after articles, blog pages, and archives. A **Subscribe** button in the header links to it. Turn both off in the Customizer if you don't run a newsletter.

**Option A: send sign-ups to your email provider.** Copy the form action URL from your provider's embedded form code and paste it into **External form action URL**. Set **External email field name** to the field your provider expects:

| Provider | Field name |
| --- | --- |
| Mailchimp | `EMAIL` |
| Buttondown, ConvertKit (Kit), most others | `email` |

The form opens the provider's confirmation page in a new tab.

**Option B: store sign-ups in WordPress.** Leave the URL empty. Sign-ups are saved and listed under **Tools → Newsletter subscribers**, with an **Export CSV** button for importing into any email tool. Duplicate addresses are ignored.

Developers can forward each sign-up automatically:

```php
add_action( 'nkora_newsletter_subscribed', function ( $email ) {
	// Send $email to your provider's API.
} );
```

---

## Contact form

Assign the **Contact** template to a page (Nkora Setup does this for you). Visitors enter a name, email, optional subject, and message. Messages are sent with WordPress's `wp_mail()` to the **Contact email** from the Customizer, or the admin email if none is set. **Reply** in your email app goes straight to the visitor.

Many hosts do not deliver mail sent by PHP reliably. If test messages don't arrive, install an SMTP plugin such as WP Mail SMTP or FluentSMTP and connect it to your email service.

---

## Pages and templates

Nkora follows the standard WordPress template hierarchy.

| Template | Used for |
| --- | --- |
| `front-page.php` | The homepage, whether it shows latest posts or a static page |
| `index.php` | The blog listing (posts page) and fallback |
| `single.php` | Articles |
| `page.php` | Regular pages |
| `template-about.php` | **About / Author** page template |
| `template-contact.php` | **Contact** page template |
| `page-privacy-policy.php` | The page with the slug `privacy-policy` |
| `page-terms-and-conditions.php` | The page with the slug `terms-and-conditions` |
| `category.php` | Category archives |
| `archive.php` | Tag, date, and post-format archives |
| `author.php` | Author archives |
| `search.php` | Search results |
| `404.php` | Page not found |
| `comments.php`, `searchform.php`, `header.php`, `footer.php` | Shared parts |

Reusable parts in `template-parts/`: `card` (with default, featured, row, and numbered variants), `page-header`, `newsletter`, `author-box`, `related`, `post-nav`, `legal`, and `content-none`.

---

## Customizing the code

### Child themes

To change templates or add code, create a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/) so updates to Nkora don't overwrite your work. Create `wp-content/themes/nkora-child/style.css`:

```css
/*
Theme Name: Nkora Child
Template: nkora
*/

:root {
	--nkora-serif: "Iowan Old Style", Georgia, serif;
	--nkora-container: 1180px;
}
```

and `functions.php`:

```php
<?php
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'nkora-child', get_stylesheet_uri(), array( 'nkora-main' ), '1.0.0' );
}, 20 );
```

Set the accent colour in the Customizer rather than in CSS, because the Customizer value is applied separately for light and dark mode.

To change a part of the layout, copy a file such as `template-parts/card.php` into the same path in the child theme and edit the copy.

### Design tokens

Colours, fonts, and sizes are CSS custom properties at the top of `nkora/assets/css/main.css`:

| Property | Purpose |
| --- | --- |
| `--nkora-bg`, `--nkora-surface`, `--nkora-surface-2` | Page and panel backgrounds |
| `--nkora-text`, `--nkora-muted`, `--nkora-border` | Text and lines |
| `--nkora-accent` | Accent colour (set by the Customizer) |
| `--nkora-serif`, `--nkora-sans`, `--nkora-mono` | Font stacks |
| `--nkora-container` | Maximum page width (1240px) |
| `--nkora-radius`, `--nkora-gutter`, `--nkora-header-h` | Corner radius, side padding, header height |

Dark mode values are defined under `:root[data-theme="dark"]`.

### Hooks and functions

| Name | Type | Description |
| --- | --- | --- |
| `nkora_newsletter_subscribed` | Action | Fires after a sign-up is stored. Receives the email address. |
| `nkora_opt( $key )` | Function | Reads a Customizer setting, for example `nkora_opt( 'accent_light' )`. |
| `nkora_icon( $name )` | Function | Returns an inline SVG icon. |
| `nkora_reading_time( $post )` | Function | Estimated reading time in minutes. |

All theme functions, options, and hooks use the `nkora_` prefix, and CSS classes and variables use `nkora-`.

### Project structure

```
nkora/
├── style.css               Theme header
├── theme.json              Block editor settings
├── functions.php           Loads the files in inc/
├── readme.txt              WordPress-format readme
├── screenshot.png          Thumbnail on the Themes screen
├── *.php                   Templates (see table above)
├── template-parts/         Reusable template parts
├── inc/
│   ├── options.php         Defaults and fallbacks
│   ├── setup.php           Theme supports, menus, widgets, image sizes
│   ├── enqueue.php         CSS/JS and the no-flash colour-mode script
│   ├── customizer.php      Customizer settings
│   ├── template-tags.php   Helpers: meta, breadcrumbs, pagination, sharing, related posts
│   ├── toc.php             Table of contents
│   ├── forms.php           Newsletter and contact handlers, subscriber admin page
│   ├── meta-boxes.php      Editor's pick checkbox
│   ├── seo.php             Meta tags and structured data
│   ├── activation.php      Nkora Setup screen
│   └── icons.php           SVG icons
├── assets/
│   ├── css/main.css        Front-end styles
│   ├── css/editor.css      Block editor styles
│   └── js/main.js          Front-end behaviour
└── languages/nkora.pot     Translation template
```

### Translating

Translate `nkora/languages/nkora.pot` with [Poedit](https://poedit.net) or the [Loco Translate](https://wordpress.org/plugins/loco-translate/) plugin. Save the files as `nkora-{locale}.po` and `.mo`, for example `nkora-fr_FR.mo`, in `wp-content/languages/themes/`.

---

## FAQ and troubleshooting

**Is Nkora free for commercial and client sites?**
Yes. It is GPL licensed, so you can use, modify, and redistribute it. Keep the license and copyright notices.

**WordPress says "The package could not be installed. The theme is missing the style.css stylesheet."**
You uploaded the repository zip instead of the theme zip. Download `nkora.zip` from the [Releases page](https://github.com/katulubapaul/WordpressThemes/releases/latest).

**My homepage shows the site title as a huge headline.**
Add a tagline under Settings → General, or set a headline in Customize → Nkora Theme → Homepage hero.

**The "About the author" button or the Topics column is missing.**
They only appear when there is something to show: a published page with the slug `about`, and categories that contain posts.

**Categories don't appear on the homepage or in the footer.**
Topic cards only show categories that contain published posts. WordPress's default "Uncategorized" is hidden.

**Contact form messages never arrive.**
Your server probably isn't sending mail. Install an SMTP plugin (see [Contact form](#contact-form)).

**The newsletter or contact form says "Something went wrong" on a cached site.**
A cached page can contain an expired security token. Exclude pages with forms from your caching plugin.

**Can I use Nkora with page builders or SEO plugins?**
SEO plugins are detected automatically. Block-editor-based plugins work normally. Page builders that replace the whole template are not specifically supported.

**How do I remove the theme's structured data?**
Install a supported SEO plugin, or add this to a child theme's `functions.php`:

```php
add_action( 'after_setup_theme', function () {
	remove_action( 'wp_head', 'nkora_structured_data', 20 );
} );
```

**Does the theme set cookies or track visitors?**
No. It stores the colour-mode choice in the visitor's browser (local storage). WordPress itself may set cookies for comments and logged-in users.

---

## Building a release

Maintainers can package the theme locally with the included script:

```bash
scripts/build-zip.sh
```

It reads the version from `nkora/style.css` and writes `dist/nkora-<version>.zip` and `dist/nkora.zip`, each containing a single `nkora/` folder.

To publish a new version:

1. Update `Version` in `nkora/style.css`, and `Stable tag` and the changelog in `nkora/readme.txt`. Merge the change into `main`.
2. On GitHub, go to **Releases → Draft a new release**, create a tag named `v<version>` (for example `v1.1.0`) on `main`, and publish it.
3. The **Release package** workflow (`.github/workflows/release.yml`) checks that the tag matches the theme version, builds the zip, and attaches it to the release as `nkora.zip`. Keeping that file name keeps the "latest" download link working.

To attach the zip to an existing release again, run the workflow manually from the **Actions** tab and enter the tag.

---

## Contributing

Bug reports, fixes, and translations are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

---

## Changelog

### 1.0.0

Initial release.

---

## Credits and license

Nkora is Copyright 2026 [Katuluba Paul](https://github.com/katulubapaul) and is distributed under the [GNU General Public License v2 or later](LICENSE).

- Icon shapes are based on [Feather Icons](https://feathericons.com) (MIT License).
- The theme screenshot and demo images are original abstract artwork made for this project and released under the theme's license.
