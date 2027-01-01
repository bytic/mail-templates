# Changelog

## 2.1.0 - Unreleased

### Added

- `MailTemplatesManager::template()` and the key `template` of the configuration: the application chooses its layout once,
  for all its e-mails.
- An application without a brand in the settings is known by `app.name` and `app.url`.

### Fixed

- An e-mail without a logo showed a broken image. It shows the name now.
- CSS variables such as `var(--color)` are replaced with their value, because most mail clients ignore them.
- The links to social networks failed, because `bytic/html-helpers` was not in `composer.json`.
- PHP 8 deprecation notices.
