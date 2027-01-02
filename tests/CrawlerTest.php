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
     * @return void
     */
    public function test_passed_if_agent_is_set()
    {
        $actual = $this->self->setAgent('Custom Agent');

        $this->assertSame($this->self, $actual);

        $this->assertEquals('Custom Agent', $this->self->getAgent());
    }

    /**
     * @return void
     */
    public function test_passed_if_duplicates_are_removed()
    {
        $items = array('a', 'b', 'a', 'c', 'b', 'd');

        $expect = array('a', 'b', 'c', 'd');

        $actual = $this->self->toUnique($items);

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_invalid_json_is_decoded()
    {
        $expect = array();

        $actual = $this->self->decodeResponse('not-json');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_json_is_decoded()
    {
        $expect = array('key' => 'value');

        $actual = $this->self->decodeResponse('{"key":"value"}');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_json_with_bom_is_decoded()
    {
        $response = "\xEF\xBB\xBF" . '{"key":"value"}';

        $expect = array('key' => 'value');

        $actual = $this->self->decodeResponse($response);

        $this->assertEquals($expect, $actual);
    }

    /**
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

        $actual = $this->self->getLinks($items, '/news/');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_links_are_filtered_with_multiple_needles()
    {
        $items = array(
            'https://example.com/news/1',
            'https://example.com/about',
            'https://example.com/contact',
            'https://example.com/news/2',
        );

        $needles = array('/news/', '/about');

        $expect = array(
            'https://example.com/news/1',
            'https://example.com/about',
            'https://example.com/news/2',
        );

        $actual = $this->self->getLinks($items, $needles);

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_rss_links_are_returned()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel>';

        $xml .= '<item><link>https://example.com/news/1</link></item>';

        $xml .= '<item><link>https://example.com/news/2</link></item>';

        $xml .= '<item><link>https://other.com/news/3</link></item>';

        $xml .= '</channel></rss>';

        $this->self->setRss($xml);

        $expect = array(
            'https://example.com/news/1',
            'https://example.com/news/2',
        );

        $actual = $this->self->rssLinks('https://example.com/feed', 'https://example.com/news/');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_rss_links_without_match_are_skipped()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel>';

        $xml .= '<item><link>https://example.com/news/1</link></item>';

        $xml .= '</channel></rss>';

        $this->self->setRss($xml);

        $expect = array();

        $actual = $this->self->rssLinks('https://example.com/feed', 'https://other.com/');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_values_are_plucked()
    {
        $items = array(
            new Input(array('name' => 'Alpha')),
            array('name' => 'Beta'),
            'not-an-array',
            new Input(array('other' => 'Gamma')),
        );

        $expect = array('PREFIX:Alpha', 'PREFIX:Beta');

        $actual = $this->self->pluckValues($items, 'name', 'PREFIX:');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_values_are_plucked_without_prefix()
    {
        $items = array(
            new Input(array('id' => '123')),
            array('id' => '456'),
        );

        $expect = array('123', '456');

        $actual = $this->self->pluckValues($items, 'id');

        $this->assertEquals($expect, $actual);
    }
}
