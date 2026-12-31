# Changelog

All notable changes to `Common` will be documented in this file.

## 0.3.0 - Unreleased

> [!CAUTION]
> This will break your application if upgrading from `v0.3.0` release.

### Changed
- Moved `CrawlerInterface`, `ScraperInterface`
- Renamed `Converter` to `Parser` for parsing HTML
- Renamed `Scraper` to `AbstractScraper`
- Entire code structure of the unit tests
- Replaced `Travis CI` with `GitHub Actions`

### Removed
- `Collector` class
- `league/html-to-markdown` package
- `WebsiteInterface`

## 0.2.0 - 2019-01-05

### Added
- `Article::link`

### Fixed
- Empty images in `ImageConverter::convert`
- New line if having double space in `Scraper::html`

## 0.1.0 - 2018-10-04

### Added
- `Common` package
