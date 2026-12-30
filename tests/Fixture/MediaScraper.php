<?php

namespace Pilipinews\Common\Fixture;

use Pilipinews\Common\Article;
use Pilipinews\Common\Parser;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class MediaScraper extends AbstractScraper implements ScraperInterface
{
    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $this->prepare($link);

        $dom = $this->dom;

        $dom = $this->getImage($dom, '.photo', 'https://example.com');

        $dom = $this->getImage($dom, '.photo-absolute');

        $dom = $this->getImage($dom, '.photo-no-prefix', 'https://example.com');

        $dom = $this->getVideo($dom, '.embed');

        $dom = $this->getVideo($dom, '.video');

        return new Article('', $this->html($dom), '');
    }

    /**
     * Initializes the crawler from a recorded fixture.
     *
     * @param string $link
     *
     * @return void
     */
    protected function prepare($link)
    {
        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/media.html');

        $this->dom = Parser::newDom($html);
    }
}
