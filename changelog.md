### CHANGE LOG:

**1.1.0 December 1, 2026:**
- Add: the `model` option can be an array or an object, not only an Eloquent model. A dot notation can be used for nested data: `address.city`. A callback gets the same array or object. Own row classes work with Eloquent models as before, to show arrays and objects with them override `getDataValue($data)`.
- Fix: the `url` formatter did not work (wrong operator precedence). It returned an empty string, or only the `title` text without a link.
- Fix security: the `url` and `image` formatters inserted a value in to `href` and `src` without escaping. Now the value is escaped.
- Fix security: the `text` formatter (the default one) removed html tags, but did not escape special characters. Now they are escaped. Already escaped entities (like `&amp;`) are not escaped twice. If `allowableTags` is set, the value is not escaped, as before.
- Fix: a row with a `value` callback and without `label` and `attribute` gave a deprecation `ucfirst(null)` on PHP 8.1+.
- Fix: a second `render()` of the same `Detail` object duplicated the table rows.
- Fix: a `format` array with a not existing `class` gave an unclear error "Call to a member function format() on array". Now the error says what is wrong.
- Fix: a clear error, if the `model` option is empty or not an Eloquent model, an array or an object.
- Scrutinizer: update the checksum of the Composer installer.
- Add tests (PHPUnit + Orchestra Testbench) for all supported PHP and Laravel versions: PHP 7.1 ... 8.5, Laravel 5.5 ... 13.
- Add GitHub Actions workflow to run tests and a tests badge to README.
- Add `.gitattributes` to exclude tests and README screenshots from the package archive.
- README: arrays and objects, escaping of formatters, Bootstrap 4 and 5 classes, a "Tests" section.
- LICENSE: copyright years 2021-2026 (the first release was in 2021).

**1.0.8 June 14, 2026:**
- Remove prefer source from scrutinizer.

**1.0.7 June 14, 2026:**
- Add support for Laravel 13.

**1.0.6 March 1, 2025:**
- Add support for Laravel 12.

**1.0.5 March 27, 2024:**
- Add support for Laravel 11.

**1.0.4 February 25, 2023:**
- Add support for Laravel 10.

**1.0.3 January 26, 2023:**
- Upgrade copyright year.

**1.0.2 March 6, 2022:**
- Add support for Laravel 9.

**1.0.1 January 10, 2022:**
- Readme fixes. Copyright year.

**1.0.0 April 24, 2021:**
- Create package with the first release.
