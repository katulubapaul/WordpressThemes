# Contributing to Nkora

Thanks for helping improve Nkora. Bug reports, fixes, translations, and documentation improvements are all welcome.

## Reporting a bug

Open an issue that includes:

- your WordPress and PHP versions,
- the steps to reproduce the problem,
- what you expected and what happened,
- a screenshot, if the problem is visual.

Report security problems privately to the maintainer rather than in a public issue.

## Making a change

1. Fork the repository and create a branch from `main`, for example `fix/menu-focus`.
2. Keep each pull request to one fix or feature.
3. Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/):
   - Prefix PHP functions, options, and hooks with `nkora_`.
   - Escape all output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) and sanitize all input.
   - Wrap user-facing text in translation functions with the `nkora` text domain.
4. Keep the theme dependency-free: no external fonts, CDNs, or JavaScript libraries.
5. Test with `WP_DEBUG` enabled, at desktop and mobile widths, in light and dark mode.
6. Describe what you changed and how you tested it in the pull request.

## Translations

The template file is `nkora/languages/nkora.pot`. If you add or change strings, regenerate it with WP-CLI:

```
wp i18n make-pot nkora nkora/languages/nkora.pot --slug=nkora --domain=nkora
```

## License

By contributing, you agree that your contributions are licensed under the GNU General Public License v2 or later, the same license as the theme.
