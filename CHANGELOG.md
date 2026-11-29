# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `magento/module-widget`, whose widget interface the block implements.
- The widget block extends Magento's form key block; its constructor changed.

### Changed

- Pages with the widget are no longer sent with headers that prevent caching, so they stay in the full page cache.
  Magento's storefront script puts the key of the visitor into the field, as on all cached pages.
- The form key is escaped for the HTML attribute.
- The widget name and description are translated into 24 locales.
- The module is loaded after the modules it uses.
- Checks with PHPStan level 9, the Magento coding standard and unit tests on every push.

### Added

- Unit tests.
- README with the behavior, the requirements and the installation.
