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
    public function test_passed_if_request_returns_content()
    {
        $actual = Client::request('https://example.com/');

        $this->assertTrue(strpos($actual, 'Example Domain') !== false);
    }
}
