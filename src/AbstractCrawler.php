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
     * @var string
     */
    protected $agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    abstract public function crawl();

    /**
     * Returns the links that contain the specified string.
     *
     * @param mixed[]         $items
     * @param string|string[] $needle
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

            $needles = is_array($needle) ? $needle : array($needle);

            foreach ($needles as $item)
            {
                if (strpos($link, $item) !== false)
                {
                    return $link;
                }
            }

            return null;
        };

        $items = array_map($cb, $items);

        $items = array_filter($items, 'is_string');

        return array_values($items);
    }

    /**
     * Sets the user agent used when requesting a link.
     *
     * @param string $agent
     *
     * @return self
     */
    public function setAgent($agent)
    {
        $this->agent = $agent;

        return $this;
    }

    /**
     * Returns the specified links without duplicate values.
     *
     * @param string[] $items
     *
     * @return string[]
     */
    public function toUnique($items)
    {
        return array_values(array_unique($items));
    }

    /**
     * Decodes the specified JSON response.
     *
     * @param string $response
     *
     * @return array<int|string, mixed>
     */
    protected function decode($response)
    {
        if (strpos($response, "\xEF\xBB\xBF") === 0)
        {
            $response = substr($response, 3);
        }

        $json = json_decode($response, true);

        return is_array($json) ? $json : array();
    }

    /**
     * Returns the values of the specified key from each item.
     *
     * @param mixed[] $items
     * @param string  $key
     * @param string  $prefix
     *
     * @return string[]
     */
    protected function pluck($items, $key, $prefix = '')
    {
        $values = array();

        foreach ($items as $item)
        {
            if (! ($item instanceof Input))
            {
                $item = new Input(is_array($item) ? $item : array());
            }

            $value = $item->asStr($key);

            if ($value !== null)
            {
                $values[] = $prefix . $value;
            }
        }

        return $values;
    }

    /**
     * Returns the article links from the specified RSS feed.
     *
     * @param string $link
     * @param string $base
     *
     * @return string[]
     */
    protected function getRss($link, $base)
    {
        $xml = simplexml_load_string($this->request($link));

        $items = array();

        if ($xml !== false)
        {
            foreach ($xml->channel->item as $item)
            {
                $url = strval($item->link);

                if (strpos($url, $base) === 0)
                {
                    $items[] = $url;
                }
            }
        }

        return $items;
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
        $client = new Client;

        $client->set(CURLOPT_USERAGENT, $this->agent);

        return $client->fetch($link);
    }
}
