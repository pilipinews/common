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

Each news package provides the following two classes:

* A `Crawler` that returns an array of article URLs; and
* A `Scraper` that returns an `Article` class.

``` php
use Pilipinews\Abscbn\Crawler;
use Pilipinews\Abscbn\Scraper;

$crawler = new Crawler;

$links = $crawler->crawl();

$scraper = new Scraper;

foreach ($links as $link)
{
    $article = $scraper->scrape($link);

    // Title of the scraped article ---
    echo $article->getTitle();
    // --------------------------------
    
    // Contents from the article ---
    echo $article->getBody();
    // -----------------------------
    
    // Returns as both title + body ---
    echo $article->getPost();
    // --------------------------------
}
```

### Scraping articles

A `Scraper` extracts contents from a specified URL. It must be implemented under `ScraperInterface`:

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

An `AbstractScraper` also provides helpers for extracting content for a news outlet:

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

### Crawling news links

A `Crawler` requests a page then extracts its available article URLs:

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

The `AbstractCrawler` also provides code for extracting article URLs:

| Method | Purpose |
| --- | --- |
| `getLinks($items, $needle)` | Returns the links that contain the specified string. |
| `request($link)` | Returns the raw HTML of the specified link. |

## Supported websites

The following new outlets below have also their own Git repository:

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
