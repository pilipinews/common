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
class CnnScraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string[]
     */
    protected $removables = array('p > script', '.flourish-credit');

    /**
     * @var string[]
     */
    protected $reload = array(
        'Please click the source link below for more updates.',
        'Please refresh for updates.',
        'Please refresh the page for updates.',
        'Please refresh this page for updates.',
        'Refresh this page for more updates.',
    );

    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $this->load($link);

        $title = $this->getTitle('.title');

        $body = $this->getBody('.article-maincontent-p');

        $body = $this->image($body);

        $body = $this->video($this->getTweet($body));

        $html = $this->toText($body, $this->reload);

        $search = '/pic.twitter.com\/(.*)- CNN/i';

        $replace = 'pic.twitter.com/$1 - CNN';

        /** @var string */
        $html = preg_replace($search, $replace, $html);

        return new Article($title, $html, $link);
    }

    /**
     * Converts image elements into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function image($dom)
    {
        $callback = function ($dom, $html)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $base = 'https://cnnphilippines.com';

            $link = $dom->filter('img')->attr('src');

            $caption = $dom->filter('.picture-caption');

            if ($text = $caption->first()->text())
            {
                $text = ' - ' . $text;
            }

            return '<p>PHOTO: ' . $base . $link . $text . '</p>';
        };

        return $this->replace($dom, '.img-container.picture', $callback);
    }

    /**
     * Initializes the crawler from a recorded fixture.
     *
     * @param string $link
     *
     * @return void
     */
    protected function load($link)
    {
        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/Cnn.html');

        $this->dom = Parser::newDom($html);
    }

    /**
     * Converts video elements to readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function video($dom)
    {
        $callback = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            /** @var string $link */
            $link = $dom->attr('src');

            $embed = strpos($link, 'embed');

            $type = $embed !== false ? 'EMBED' : 'VIDEO';

            return '<p>' . $type . ': ' . $link . '</p><br><br><br>';
        };

        return $this->replace($dom, 'p > iframe', $callback);
    }
}
