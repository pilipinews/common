<?php

namespace Pilipinews\Common;

use Pilipinews\Common\Fixture\MediaScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class MediaTest extends Testcase
{
    /**
     * @var \Pilipinews\Common\Fixture\MediaScraper
     */
    protected $self;

    /**
     * Initializes the scraper instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new MediaScraper;
    }

    /**
     * Tests AbstractScraper::getImage and AbstractScraper::getVideo.
     *
     * @return void
     */
    public function test_passed_if_media_are_converted()
    {
        $actual = $this->self->scrape('')->getBody();

        $this->assertTrue(strpos($actual, 'PHOTO: https://example.com/images/a.jpg') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://cdn.example.com/b.jpg') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://cdn.example.com/c.jpg') !== false);

        $this->assertTrue(strpos($actual, 'EMBED: https://www.youtube.com/embed/xyz') !== false);

        $this->assertTrue(strpos($actual, 'VIDEO: https://player.example.com/v/123') !== false);
    }
}
