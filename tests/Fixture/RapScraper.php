<?php

namespace Pilipinews\Common\Fixture;

use Pilipinews\Common\Article;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;
use Pilipinews\Common\Parser;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RapScraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string[]
     */
    protected $removables = array('.author-box');

    /**
     * @var string[]
     */
    protected $texts = array(
        'What\'s the weather like in your area? Report the situation through Rappler\'s Agos (http://agos.rappler.com/) or tweet us at @rapplerdotcom (https://twitter.com/rapplerdotcom).',
        "Not on the list? Help us crowdsource class suspensions by posting in the comments section or tweeting @rapplerdotcom (https://twitter.com/rapplerdotcom).\n\nFor more information:  (https://www.facebook.com/gov.abet/posts/10152811185356858)When are classes cancelled or suspended? (https://www.rappler.com/move-ph/31299-classes-cancelled-suspended)",
        "\n\nPlease refresh this page for updates."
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

        $title = $this->getTitle('.select-headline');

        $this->remove($this->removables);

        $body = $this->getBody('.storypage-divider');

        $body = $this->image($body);

        $body = $this->scribd($body);

        $body = $this->video($body);

        $body = $this->getTweet($body);

        $html = $this->toText($body, $this->texts);

        return new Article($title, $html, '');
    }

    /**
     * Converts image elements to readable string.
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
            $image = $dom->previousAll()->first();

            $photo = $image->filter('img')->attr('data-original');

            $node = $image->getNode(0);

            if ($node !== null && $node->parentNode !== null)
            {
                $node->parentNode->removeChild($node);
            }

            $text = ' - ' . $dom->first()->text();

            $text = $text === ' -  ' ? '' : $text;

            return '<p>PHOTO: ' . $photo . $text . '</p>';
        };

        return $this->replace($dom, 'p.caption', $callback);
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
        $html = file_get_contents(__DIR__ . '/Plates/Rap.html');

        $this->dom = Parser::newDom($html);
    }

    /**
     * Converts embedded Scribd elements to readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function scribd($dom)
    {
        $callback = function ($dom, $html)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $title = $dom->attr('title');

            $link = $dom->attr('src');

            return '<p>' . $title . ' (' . $link . ')</p>';
        };

        $class = '.scribd_iframe_embed';

        return $this->replace($dom, $class, $callback);
    }

    /**
     * Converts embedded iframe elements to readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function video($dom)
    {
        $callback = function ($dom, $html)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            return '<p>VIDEO: ' . $dom->attr('src') . '</p>';
        };

        return $this->replace($dom, 'iframe', $callback);
    }
}
