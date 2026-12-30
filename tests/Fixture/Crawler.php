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
     * @return string[]
     */
    public function crawl()
    {
        return array();
    }

    /**
     * @param array<int|string, string|null> $items
     * @param string                         $needle
     *
     * @return string[]
     */
    public function links($items, $needle)
    {
        return $this->filterLinks($items, $needle);
    }
}
