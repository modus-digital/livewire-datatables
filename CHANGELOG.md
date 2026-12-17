# Changelog

All notable changes to `livewire-datatables` will be documented in this file.

## Unreleased

### Security

* **Breaking**: cell values are now HTML-escaped by default. Previously the output of `Column::getValue()` and `->format()` was rendered unescaped, which allowed stored XSS through database content.
  * Opt in to raw HTML per column with `->html()`, or return an `Illuminate\Support\HtmlString` from `->format()`.
  * Custom views (`->view()`), badges, `IconColumn` and `ImageColumn` keep rendering markup; values inside them (badge text, icon count, image `src`) are escaped.
  * `Action::icon()` now escapes plain strings. Pass an `HtmlString` for trusted SVG markup.
  * `Table::renderCell()` now returns an `Htmlable`.

## 1.2.3 - 2025-07-09

### What's Changed

* Bugfix/sorting with nested relations by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/23
* Feature/enhanced column usage by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/24

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.2.0...1.2.3

## 1.2.2 - 2025-07-09

### What's Changed

* Fix nested relationship sorting by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/21
* Fix nested sorting by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/22
* **Code Quality**: Enhanced method signatures and return type specifications throughout the codebase
* **Enhanced Type Safety**: Added comprehensive PHPDoc type annotations for arrays and generic types

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.2.1...1.2.2

## 1.2.1 - 2025-07-08

### What's Changed

* Fix nested relationship sorting by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/19
* Dev by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/20

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.2.0...1.2.1

## 1.2.0 - 2025-07-02

### What's Changed

* Enhance datatable rendering and relation sorting by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/14
* Implement clickable rows by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/15
* Fix ambiguous column names in queries by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/17

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.1.4...1.2.0

## 1.1.4 - 2025-06-18

### What's Changed

* Added support for heroicons and fix badges by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/13

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.1.3...1.1.4

## 1.1.3 - 2025-06-18

### What's Changed

* Dev by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/12

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.1.2...1.1.3

## 1.1.2 - 2025-06-17

### What's Changed

* Fix: Removed whitespace if no filters/actions/search is enabled by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/11

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.1.1...1.1.2

## 1.1.1 - 2025-06-17

### What's Changed

* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot in https://github.com/modus-digital/livewire-datatables/pull/9
* Fix: Removed whitespace if no filters/actions/search is enabled by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/10

### New Contributors

* @dependabot made their first contribution in https://github.com/modus-digital/livewire-datatables/pull/9

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/1.1.0...1.1.1

## 1.1.0 - 2025-06-12

### What's Changed

* Fix Column make method binding by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/2
* Fix pagination view path and method by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/3
* docs: improve newcomer orientation by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/4
* Implement column types and fluent actions by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/5
* Add callback support for icons and badges by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/6
* Add callback-based src for ImageColumn by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/7
* Dev by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/8

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/compare/v1.0...1.1.0

## v1.0 - 2025-06-03

### What's Changed

* Initial release by @AlexVanSteenhoven in https://github.com/modus-digital/livewire-datatables/pull/1

### New Contributors

* @AlexVanSteenhoven made their first contribution in https://github.com/modus-digital/livewire-datatables/pull/1

**Full Changelog**: https://github.com/modus-digital/livewire-datatables/commits/v1.0
