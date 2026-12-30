<?php

namespace Pilipinews\Common;

use Pilipinews\Common\Fixture\Crawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class CrawlerTest extends Testcase
{
    /**
     * @var \Pilipinews\Common\Fixture\Crawler
     */
    protected $self;

    /**
     * Initializes the crawler instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Crawler;
    }

    /**
     * Tests AbstractCrawler::filterLinks.
     *
     * @return void
     */
    public function test_passed_if_links_are_filtered()
    {
        $items = array(
            'https://example.com/news/1',
            'https://example.com/about',
            null,
            'https://example.com/news/2',
            123,
        );

        $expect = array(
            'https://example.com/news/1',
            'https://example.com/news/2',
        );

        $actual = $this->self->links($items, '/news/');

        $this->assertEquals($expect, $actual);
    }
}
