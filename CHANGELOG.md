# Changelog

## 2.2.0 - Unreleased

### Changed

- A new look for the e-mails: a white page, a large title, round buttons and a small grey footer. The icons of the social
  networks are PNG files now, because Gmail and Outlook did not show the SVG ones.

### Added

- `<a class="button">` and `<table class="details">` in the text of an e-mail.
- `style.colors` in the settings, for the colors of the application.
- `style.social.display`: the links to social networks are icons (`icon`, the default) or names (`name`). New icons for
  GitHub, LinkedIn, TikTok, WhatsApp and X.
- `style.theme`: `auto` (the default, as the reader has it), `light` or `dark`, with `style.dark` for the dark colors and `logo.dark` for its logo.

### Fixed

- On a phone, columns are one below the other. The styles for small screens were missing from the e-mails.
- The default styles in `style` of the layout had no effect.
- A class of the application that extends `InkTemplate` failed, because it did not find the styles and the views.
- The logo has the name of the application as its text, for readers who do not see images.
- Links in the footer with the key `url`, as in `examples/config.php`, work like those with `href`.

## 2.1.0 - 2027-01-01

### Added

- `MailTemplatesManager::template()` and the key `template` of the configuration: the application chooses its layout once,
  for all its e-mails.
- An application without a brand in the settings is known by `app.name` and `app.url`.

### Fixed

- An e-mail without a logo showed a broken image. It shows the name now.
- CSS variables such as `var(--color)` are replaced with their value, because most mail clients ignore them.
- The links to social networks failed, because `bytic/html-helpers` was not in `composer.json`.
- PHP 8 deprecation notices.
