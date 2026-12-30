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
    protected function body($element)
    {
        $body = $this->dom->filter($element)->first()->html();

        /** @var string $value */
        $value = preg_replace('/\s+/', ' ', $body);
        $body = trim($value);

        return Parser::newDom(str_replace('  ', ' ', $body));
    }

    /**
     * Returns the HTML format of the body from the crawler.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     * @param string[]                              $removables
     *
     * @return string
     */
    protected function html($dom, $removables = array())
    {
        $html = trim(Parser::toMarkdown($dom->html()));

        foreach ($removables as $keyword)
        {
            $html = str_replace($keyword, '', $html);
        }

        $html = str_replace('  ', ' ', $html);

        /** @var string $value */
        $value = preg_replace('/\s\s+/', "\n\n", $html);
        return trim($value);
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
    protected function prepare($link)
    {
        $response = Client::request($link);

        $response = str_replace('<strong> </strong>', ' ', $response);

        $this->dom = Parser::newDom($response);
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
     * Removes specified HTML tags from body.
     *
     * @param string[] $elements
     *
     * @return void
     */
    protected function remove($elements)
    {
        $callback = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $node = $dom->getNode(0);

            if ($node !== null && $node->parentNode !== null)
            {
                $node->parentNode->removeChild($node);
            }
        };

        foreach ($elements as $removable)
        {
            $this->dom->filter($removable)->each($callback);
        }
    }

    /**
     * Replaces a specified HTML tag based from the given callback.
     *
     * @param \Symfony\Component\DomCrawler\Crawler                           $dom
     * @param string                                                          $element
     * @param callable(\Symfony\Component\DomCrawler\Crawler, string): string $callback
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function replace($dom, $element, $callback)
    {
        $function = function ($dom) use ($callback)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $node = $dom->getNode(0);

            if ($node === null || $node->ownerDocument === null)
            {
                return array('', ''); // @codeCoverageIgnore
            }

            /** @var string */
            $html = $node->ownerDocument->saveHtml($node);

            $text = $callback($dom, $html);

            return array($html, $text);
        };

        $items = $dom->filter($element)->each($function);

        $html = $dom->html();

        foreach ($items as $item)
        {
            $html = str_replace($item[0], $item[1], $html);
        }

        return Parser::newDom($html);
    }

    /**
     * Returns the title text based from given HTML tag.
     *
     * @param string $element
     * @param string $removable
     *
     * @return string
     */
    protected function title($element, $removable = '')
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
    protected function tweet($dom)
    {
        $callback = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $parsed = $dom->text();

            $text = str_replace('📸: ', '', $parsed);

            return '<p>TWEET: ' . $text . '</p>';
        };

        $class = '.twitter-tweet';

        return $this->replace($dom, $class, $callback);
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
        $callback = function ($dom, $html) use ($base)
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

        return $this->replace($dom, $selector, $callback);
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
        $callback = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            /** @var string $link */
            $link = $dom->attr('src');

            $embed = strpos($link, 'embed');

            $type = $embed !== false ? 'EMBED' : 'VIDEO';

            return '<p>' . $type . ': ' . $link . '</p>';
        };

        return $this->replace($dom, $selector, $callback);
    }
}
