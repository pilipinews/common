# Upgrade Guide

Below are the significant changes when upgrading from specified versions due to backward compatibility breaks:

> [!NOTE]
> Each news package only implements `CrawlerInterface` and `ScraperInterface`. The notes below only matter if custom code references these contracts directly.

## From `v0.2.x` to `v0.3.0`

### Changes to `CrawlerInterface` and `ScraperInterface`

Both interfaces were moved to the `Pilipinews\Common` namespace:

``` diff
-use Pilipinews\Common\Interfaces\CrawlerInterface;
-use Pilipinews\Common\Interfaces\ScraperInterface;
+use Pilipinews\Common\CrawlerInterface;
+use Pilipinews\Common\ScraperInterface;
```

### Removal of `WebsiteInterface`

The unused `WebsiteInterface` was removed (it was never implemented by any package):

``` diff
-namespace Pilipinews\Common\Interfaces;
-
-interface WebsiteInterface
-{
-    public function id($service);
-
-    public function name();
-}
```

### `Converter` renamed to `Parser`

The `Converter` class was renamed to `Parser` with its method became `toMarkdown`:

``` diff
-$converter = new Converter;
-$html = $converter->convert($html);
+$html = Parser::toMarkdown($html);
```

### `Scraper` renamed to `AbstractScraper`

The abstract `Scraper` base class was renamed to `AbstractScraper`:

``` diff
-use Pilipinews\Common\Scraper as AbstractScraper;
+use Pilipinews\Common\AbstractScraper;
```

### Rename of `AbstractScraper` helpers

Several methods on `AbstractScraper` were renamed for clarity:

``` diff
-$this->prepare($link);
-$this->title($element);
-$this->body($element);
-$this->html($dom);
-$this->tweet($dom);
+$this->load($link);
+$this->getTitle($element);
+$this->getBody($element);
+$this->toText($dom);
+$this->getTweet($dom);
```

### `Crawler` renamed to `AbstractCrawler`

The same `AbstractCrawler` also implements `CrawlerInterface`:

``` diff
-use Pilipinews\Common\Crawler as DomCrawler;
-use Pilipinews\Common\CrawlerInterface;
-
-class Crawler implements CrawlerInterface
+use Pilipinews\Common\AbstractCrawler;
+
+class Crawler extends AbstractCrawler
```

The `filterLinks` method was also renamed to `getLinks`:

``` diff
-$this->filterLinks($items, $needle);
+$this->getLinks($items, $needle);
```

### Removal of `Collector`

The unused `Collector` class was removed.

``` diff
-namespace Pilipinews\Common;
-
-class Collector
-{
-    // ...
-}
```
