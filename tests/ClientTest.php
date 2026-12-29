<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ClientTest extends Testcase
{
    /**
     * Tests Client::request.
     *
     * @return void
     */
    public function testRequestMethod()
    {
        $html = Client::request('https://example.com/');

        $this->assertTrue(strpos($html, 'Example Domain') !== false);
    }
}
