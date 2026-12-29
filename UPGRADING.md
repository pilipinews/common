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

Custom code that referenced `Pilipinews\Common\Interfaces\WebsiteInterface` must be updated.

### Rename of `Converter` to `Parser`

The `Converter` class was renamed to `Parser` and its `convert()` method became the `toMarkdown()` static method (backed by an internal `parse()`):

``` diff
-$converter = new Converter;
-$html = $converter->convert($html);
+$html = Parser::toMarkdown($html);
```

`Parser` also gained the static helpers `fromJson()`, `fromJsonLd()`, and `newDom()`.

### Rename of `Scraper` to `AbstractScraper`

The abstract `Scraper` base class was renamed to `AbstractScraper`:

``` diff
-use Pilipinews\Common\Scraper as AbstractScraper;
+use Pilipinews\Common\AbstractScraper;
```

### Rename of `Crawler` to `AbstractCrawler`

The `Crawler` DOM wrapper was removed. Its link-filtering logic now lives on the abstract `AbstractCrawler` base, which also implements `CrawlerInterface`:

``` diff
-use Pilipinews\Common\Crawler as DomCrawler;
-use Pilipinews\Common\CrawlerInterface;
-
-class Crawler implements CrawlerInterface
+use Pilipinews\Common\AbstractCrawler;
+
+class Crawler extends AbstractCrawler
```

### Removal of `Collector`

The unused `Collector` class was removed.
