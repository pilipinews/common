# Common

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Abstractions and interfaces for [Pilipinews](https://pilipinews.com/) packages.

## Installation

Install `Common` via [Composer](https://getcomposer.org/):

``` bash
$ composer require pilipinews/common
```

## Adding an outlet

A `pilipinews/<site>` package is a small Composer library with two classes, both in the `Pilipinews\Website\<Site>\` namespace:

- `Crawler` — discovers article links; extends `AbstractCrawler` and implements `crawl()`.
- `Scraper` — extracts an article into an `Article`; implements `ScraperInterface::scrape()`.

The abstract `Pilipinews\Common\AbstractScraper` provides reusable helpers so most outlets only need a few selectors:

| Method | Purpose |
| --- | --- |
| `prepare($link)` | Fetch the page and load it into `$this->dom`. |
| `body($element)` | Return the article body element as a Symfony `DomCrawler`. |
| `title($element)` | Return the article title text. |
| `html($dom, $removables)` | Convert the body into the final post text. |
| `remove($elements)` | Remove unwanted DOM nodes. |
| `replace($dom, $element, $callback)` | Replace a node with generated text. |
| `tweet($dom)` | Convert an embedded tweet into text. |
| `getImage($dom, $selector, $base)` | Convert an image element into `PHOTO: ...`. |
| `getVideo($dom, $selector)` | Convert a video/iframe element into text. |

The minimal `Scraper` (see `pilipinews/bulletin` or `pilipinews/philstar`):

```php
class Scraper extends AbstractScraper implements ScraperInterface
{
    public function scrape($link)
    {
        $this->prepare($link);

        $title = $this->title('h1');

        $body = $this->body('.article-full-body');

        return new Article($title, $this->html($body), $link);
    }
}
```

The `Crawler` requests the listing page and returns article URLs; use `$this->filterLinks($links, $needle)` to keep only the article URLs. `Parser::fromJson($html)` / `Parser::fromJsonLd($html)` extract the `__NEXT_DATA__` and JSON-LD payloads used by some sites, and `Parser::newDom($html)` creates a DOM from HTML.

To create a new package, copy an existing outlet (e.g. `Bulletin/`) and adjust:

- `composer.json` — `name` (`pilipinews/<site>`), the `Pilipinews\Website\<Site>\` autoload mapping, and `"pilipinews/common": "~0.2"`.
- `src/Crawler.php`, `src/Scraper.php`.
- `tests/Articles/*.txt`, `tests/ScraperTest.php`, `tests/Testcase.php`.
- `phpunit.xml`, `phpstan.neon`, `phpstyle.php`, `.editorconfig`, `README.md`, `LICENSE.md`, `CHANGELOG.md`, `AGENTS.md`, `.github/`.

Article fixtures in `tests/Articles/*.txt` follow one of two formats:

- **"line 1 = URL"** — line 1 is the URL, line 2 is blank, the rest is the expected post body (Gma, Rappler, Sunstar).
- **"whole file"** — the whole file is the expected body and the URL is derived from the filename (all other outlets).

Finally, register the outlet in the app's `app/sites.php` (`name`, `crawler`, `scraper`, `source`).

All packages target **PHP 5.3** — use `array()` instead of `[]`, and no scalar type hints, return types, traits, `::class`, or `??`. Style is enforced by `phpstyle.php` (Allman braces, 4-space indent, LF endings). Run `composer test`, `composer analyze`, and `composer restyle` inside the package.

## Developing against local Common

The crawler packages resolve `pilipinews/common` from Packagist, so changes to the local `Common/` are not picked up until `common` is re-published. To develop against the local copy, add a path repository and loosen the constraint in the package's `composer.json`:

```json
{
    "repositories":
    [
        {
            "type": "path",
            "url": "../Common"
        }
    ],
    "require":
    {
        "pilipinews/common": "dev-master"
    }
}
```

Then run `composer update` inside the package. The path repository symlinks the local `Common/`, so edits take effect immediately. Revert both changes before tagging or publishing the package.

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/pilipinews/common/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/pilipinews/common?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/pilipinews/common.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/pilipinews/common.svg?style=flat-square

[link-build]: https://github.com/pilipinews/common/actions
[link-changelog]: https://github.com/pilipinews/common/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/pilipinews/common/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/pilipinews/common
[link-downloads]: https://packagist.org/packages/pilipinews/common
[link-license]: https://github.com/pilipinews/common/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/pilipinews/common