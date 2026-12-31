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
class AbsScraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string[]
     */
    protected $removables = array('.patrolbox', '.op-related-articles', 'script', '.iwantbar');

    /**
     * @var string[]
     */
    protected $texts = array(
        'I-refresh ang pahinang ito para sa updates.',
        'Refresh this link for more details.',
        'I-refresh ang web page na ito para sa mga pinakahuling update.'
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
        $this->load(mb_strtolower($link));

        $title = $this->getTitle('h1.news-title');

        $this->remove($this->removables);

        $body = $this->getBody('.article-content');

        $body = $this->album($body);

        $body = $this->embedly($body);

        $body = $this->image($body);

        $body = $this->getTweet($body);

        $body = $this->video($body);

        $body = $this->post($body);

        $html = $this->toText($body, $this->texts);

        $article = new Article($title, $html, '');

        return $article;
    }

    /**
     * Converts an album element into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function album($dom)
    {
        $callback = function ($dom, $html)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $photos = array();

            $pattern = '.slider-for > div > img';

            $items = $dom->filter($pattern);

            $pattern = '.slider-desc > .item-desc > p';

            $texts = $dom->filter($pattern);

            for ($i = 0; $i < $items->count(); $i++)
            {
                $link = 'PHOTO: ' . $items->eq($i)->attr('src');

                $text = '';

                if ($texts->count() !== 1)
                {
                    $text = $texts->eq($i)->text();
                }

                $photo = '<p>' . $link . ' - ' . $text . '</p>';

                $photos[] = str_replace(' - </', '</', $photo);
            }

            return implode("\n\n", $photos);
        };

        return $this->replace($dom, '.media-content', $callback);
    }

    /**
     * Converts an embedly elements into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function embedly($dom)
    {
        $callback = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $item = $dom->filter('a')->first();

            return 'EMBED: ' . $item->attr('href');
        };

        return $this->replace($dom, '.embedly-card', $callback);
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
            $image = 'PHOTO: ' . $dom->filter('img')->attr('src');

            $image = str_replace('?ext=.jpg', '', $image);

            $text = '<p>' . $image . ' - ' . $dom->text() . '</p>';

            if ($dom->filter('em')->count() > 0)
            {
                $em = $dom->filter('em')->first()->text();

                $text = str_replace($em, '(' . $em . ')', $text);
            }

            return str_replace(' -   </', '</', $text);
        };

        return $this->replace($dom, '.embed-wrap', $callback);
    }

    /**
     * Converts post elements into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function post($dom)
    {
        $callback = function ($node, $html)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $node */
            return '<p>POST: ' . $node->attr('data-href') . '</p>';
        };

        return $this->replace($dom, '.fb-post', $callback);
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
        $html = file_get_contents(__DIR__ . '/Plates/Abs.html');

        $this->dom = Parser::newDom($html);
    }

    /**
     * Converts video elements into a readable string.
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
            $element = $dom->filter('iframe');

            $link = $element->attr('src');

            return '<p>VIDEO: ' . $link . '</p>';
        };

        return $this->replace($dom, '.op-interactive', $callback);
    }
}
