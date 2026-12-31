# Upgrade Guide

Below are the significant changes when upgrading from specified versions due to backward compatibility breaks:

> [!NOTE]
> The crawler packages (`pilipinews/*`) only implement `CrawlerInterface` and `ScraperInterface`. The notes below only matter if custom code references these contracts directly.

## From `v0.2.x` to `v0.3.0`

### Relocation of `CrawlerInterface` and `ScraperInterface`

Both interfaces were moved from the `Pilipinews\Common\Interfaces` sub-namespace to the root `Pilipinews\Common` namespace:

``` diff
-namespace Pilipinews\Common\Interfaces;
+namespace Pilipinews\Common;
```

Update any imports accordingly:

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

### Rename of `Converter` to `Parser`

The `Converter` class was renamed to `Parser` and its `convert` method became the `toMarkdown` static method:

``` diff
-$converter = new Converter;
-$html = $converter->convert($html);
+$html = Parser::toMarkdown($html);
```

### Rename of `Scraper` to `AbstractScraper`

The abstract `Scraper` base class was renamed to `AbstractScraper`:

``` diff
-use Pilipinews\Common\Scraper as AbstractScraper;
+use Pilipinews\Common\AbstractScraper;
```

### Rename of `AbstractScraper` helpers

Several protected helpers on `AbstractScraper` were renamed for clarity:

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

### Rename of `Crawler` to `AbstractCrawler`

Its link-filtering logic now lives on the abstract `AbstractCrawler` base which also implements `CrawlerInterface`:

``` diff
-use Pilipinews\Common\Crawler as DomCrawler;
-use Pilipinews\Common\CrawlerInterface;
-
-class Crawler implements CrawlerInterface
+use Pilipinews\Common\AbstractCrawler;
+
+class Crawler extends AbstractCrawler
```

The `filterLinks` helper was also renamed to `getLinks`:

``` diff
-$this->filterLinks($items, $needle);
+$this->getLinks($items, $needle);
```

### Removal of `Collector`

The unused `Collector` class was removed.
