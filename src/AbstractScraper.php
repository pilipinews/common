<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
abstract class AbstractScraper
{
    /**
     * @var \Symfony\Component\DomCrawler\Crawler
     */
    protected $dom;

    /**
     * Returns the article content based on a given element.
     *
     * @param string $element
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function getBody($element)
    {
        $node = $this->dom->filter($element)->first();

        $body = $node->html();

        /** @var string $value */
        $value = preg_replace('/\s+/', ' ', $body);

        $body = trim($value);

        $body = str_replace('  ', ' ', $body);

        return Parser::newDom($body);
    }

    /**
     * Converts image elements into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     * @param string                                $selector
     * @param string                                $base
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function getImage($dom, $selector, $base = '')
    {
        $cb = function ($dom) use ($base)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            /** @var string $link */
            $link = $dom->filter('img')->attr('src');

            if ($base !== '' && strpos($link, 'http') !== 0)
            {
                $link = $base . $link;
            }

            return '<p>PHOTO: ' . $link . '</p>';
        };

        return $this->replace($dom, $selector, $cb);
    }

    /**
     * Returns the title text based from given HTML tag.
     *
     * @param string $element
     * @param string $removable
     *
     * @return string
     */
    protected function getTitle($element, $removable = '')
    {
        $dom = $this->dom->filter($element);

        $html = $dom->first()->html();

        $html = str_replace($removable, '', $html);

        return Parser::toMarkdown($html);
    }

    /**
     * Parses embedded Twitter tweet in the HTML.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function getTweet($dom)
    {
        $cb = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $parsed = $dom->text();

            $text = str_replace('📸: ', '', $parsed);

            return '<p>TWEET: ' . $text . '</p>';
        };

        $class = '.twitter-tweet';

        return $this->replace($dom, $class, $cb);
    }

    /**
     * Converts video elements into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     * @param string                                $selector
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function getVideo($dom, $selector)
    {
        $cb = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            /** @var string $link */
            $link = $dom->attr('src');

            $embed = strpos($link, 'embed');

            $type = $embed !== false ? 'EMBED' : 'VIDEO';

            return '<p>' . $type . ': ' . $link . '</p>';
        };

        return $this->replace($dom, $selector, $cb);
    }

    /**
     * Initializes the crawler instance.
     *
     * @param string $link
     *
     * @return void
     *
     * @codeCoverageIgnore
     */
    protected function load($link)
    {
        $response = Client::request($link);

        $needle = '<strong> </strong>';

        $response = str_replace($needle, ' ', $response);

        $this->dom = Parser::newDom($response);
    }

    /**
     * Removes specified HTML tags from body.
     *
     * @param string[] $elements
     *
     * @return void
     */
    protected function remove($elements)
    {
        $cb = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $node = $dom->getNode(0);

            if ($node !== null && $node->parentNode !== null)
            {
                $node->parentNode->removeChild($node);
            }
        };

        foreach ($elements as $item)
        {
            $nodes = $this->dom->filter($item);

            $nodes->each($cb);
        }
    }

    /**
     * Replaces a specified HTML tag based from the given callback.
     *
     * @param \Symfony\Component\DomCrawler\Crawler                           $dom
     * @param string                                                          $element
     * @param callable(\Symfony\Component\DomCrawler\Crawler, string): string $cb
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function replace($dom, $element, $cb)
    {
        $function = function ($dom) use ($cb)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $node = $dom->getNode(0);

            if ($node === null || $node->ownerDocument === null)
            {
                return array('', ''); // @codeCoverageIgnore
            }

            /** @var string */
            $html = $node->ownerDocument->saveHtml($node);

            $text = $cb($dom, $html);

            return array($html, $text);
        };

        $nodes = $dom->filter($element);

        $items = $nodes->each($function);

        $html = $dom->html();

        foreach ($items as $item)
        {
            $from = $item[0];

            $to = $item[1];

            $html = str_replace($from, $to, $html);
        }

        return Parser::newDom($html);
    }

    /**
     * Returns the raw HTML of the specified link.
     *
     * @param string $link
     *
     * @return string
     *
     * @codeCoverageIgnore
     */
    protected function request($link)
    {
        return Client::request($link);
    }

    /**
     * Returns the text format of the body from the crawler.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     * @param string[]                              $words
     *
     * @return string
     */
    protected function toText($dom, $words = array())
    {
        $value = Parser::toMarkdown($dom->html());

        $html = trim($value);

        foreach ($words as $word)
        {
            $html = str_replace($word, '', $html);
        }

        $html = str_replace('  ', ' ', $html);

        $pattern = '/\s\s+/';

        /** @var string $value */
        $value = preg_replace($pattern, "\n\n", $html);

        return trim($value);
    }
}
