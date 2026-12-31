# Common

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Common shared code for news packages of [Pilipinews](https://pilipinews.com/).

## Installation

Install `Common` via [Composer](https://getcomposer.org/):

``` bash
$ composer require pilipinews/common
```

## Basic usage

A `pilipinews/<site>` package provides two classes in the `Pilipinews\Website\<Site>\` namespace:

- `Crawler` — `crawl()` returns an array of article URLs.
- `Scraper` — `scrape($link)` returns a `Pilipinews\Common\Article`.

``` php
use Pilipinews\Common\Article;

$article = new Article('Title', 'Body', 'https://example.com/');

echo $article->getTitle(); // "Title"
echo $article->getBody(); // "Body"
echo $article->getPost(); // title + body
```

### Scraping articles

`AbstractScraper` provides reusable helpers, so most outlets only need a few selectors:

| Method | Purpose |
| --- | --- |
| `load($link)` | Fetches the page and loads it into `$this->dom`. |
| `getBody($element)` | Returns the article body element as a `DomCrawler`. |
| `getTitle($element, $removable)` | Returns the article title text. |
| `toText($dom, $removables)` | Converts the body into the final post text. |
| `remove($elements)` | Removes unwanted DOM nodes. |
| `replace($dom, $element, $callback)` | Replaces a node with generated text. |
| `getTweet($dom)` | Converts an embedded tweet into text. |
| `getImage($dom, $selector, $base)` | Converts an image into `PHOTO: ...`. |
| `getVideo($dom, $selector)` | Converts a video/iframe into text. |

``` php
class Scraper extends AbstractScraper implements ScraperInterface
{
    public function scrape($link)
    {
        $this->load($link);

        $title = $this->getTitle('h1');

        $body = $this->getBody('.article-full-body');

        $html = $this->toText($body);

        return new Article($title, $html, $link);
    }
}
```

### Crawling news links

A `Crawler` requests a listing page and uses `$this->getLinks($links, $needle)` to keep article URLs:

 ```php
class Crawler extends AbstractCrawler
{
    public function crawl()
    {
        $client = $this->request('https://example.com/');

        $dom = Parser::newDom($client);

        $cb = function ($node)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $node */
            return $node->attr('href');
        };

        $items = $dom->filter('.article a')->each($cb);

        return $this->getLinks($items, '/article/');
    }
}
```

## Supported websites

| Website | Package |
| --- | --- |
| [ABS-CBN News](https://www.abs-cbn.com/) | [`pilipinews/abscbn`](https://github.com/pilipinews/abscbn) |
| [Business Mirror](https://businessmirror.com.ph/) | [`pilipinews/bmirror`](https://github.com/pilipinews/bmirror) |
| [Manila Bulletin](https://mb.com.ph/) | [`pilipinews/bulletin`](https://github.com/pilipinews/bulletin) |
| [Business World](https://bworldonline.com/) | [`pilipinews/bworld`](https://github.com/pilipinews/bworld) |
| [CNN Philippines](https://cnnphilippines.com/) | [`pilipinews/cnn`](https://github.com/pilipinews/cnn) |
| [GMA News](https://www.gmanetwork.com/news/) | [`pilipinews/gma`](https://github.com/pilipinews/gma) |
| [Inquirer News](https://newsinfo.inquirer.net/) | [`pilipinews/inquirer`](https://github.com/pilipinews/inquirer) |
| [Manila Times](https://www.manilatimes.net/) | [`pilipinews/mtimes`](https://github.com/pilipinews/mtimes) |
| [Philippine Star](https://www.philstar.com/) | [`pilipinews/philstar`](https://github.com/pilipinews/philstar) |
| [Philippine News Agency](https://www.pna.gov.ph/) | [`pilipinews/pna`](https://github.com/pilipinews/pna) |
| [Rappler News](https://www.rappler.com/) | [`pilipinews/rappler`](https://github.com/pilipinews/rappler) |
| [Sunstar News](https://www.sunstar.com.ph/) | [`pilipinews/sunstar`](https://github.com/pilipinews/sunstar) |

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
