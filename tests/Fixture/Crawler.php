<?php

namespace Pilipinews\Common\Fixture;

use Pilipinews\Common\AbstractCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends AbstractCrawler
{
    /**
     * @var string
     */
    protected $rss = '';

    /**
     * @return string[]
     */
    public function crawl()
    {
        return array();
    }

    /**
     * @param string $response
     *
     * @return array<int|string, mixed>
     */
    public function decodeResponse($response)
    {
        return $this->decode($response);
    }

    /**
     * @return string
     */
    public function getAgent()
    {
        return $this->agent;
    }

    /**
     * @param mixed[] $items
     * @param string  $key
     * @param string  $prefix
     *
     * @return string[]
     */
    public function pluckValues($items, $key, $prefix = '')
    {
        return $this->pluck($items, $key, $prefix);
    }

    /**
     * @param string $link
     * @param string $base
     *
     * @return string[]
     */
    public function rssLinks($link, $base)
    {
        return $this->getRss($link, $base);
    }

    /**
     * @param string $xml
     *
     * @return self
     */
    public function setRss($xml)
    {
        $this->rss = $xml;

        return $this;
    }

    /**
     * Returns the recorded RSS response instead of requesting over HTTP.
     *
     * @param string $link
     *
     * @return string
     */
    protected function request($link)
    {
        return $this->rss;
    }
}
