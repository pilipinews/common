<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
abstract class AbstractCrawler implements CrawlerInterface
{
    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    abstract public function crawl();

    /**
     * Returns the links that contain the specified string.
     *
     * @param array<int|string, string|null> $items
     * @param string                         $needle
     *
     * @return string[]
     */
    public function getLinks($items, $needle)
    {
        $cb = function ($link) use ($needle)
        {
            if (! is_string($link))
            {
                return null;
            }

            if (strpos($link, $needle) === false)
            {
                return null;
            }

            return $link;
        };

        $items = array_map($cb, $items);

        $items = array_filter($items, 'is_string');

        return array_values($items);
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
}
