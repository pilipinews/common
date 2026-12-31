<?php

namespace Pilipinews\Common;

use LegacyPHPUnit\TestCase as Legacy;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
abstract class Testcase extends Legacy
{
    /**
     * @param class-string $exception
     *
     * @return void
     */
    protected function doExpectException($exception)
    {
        /** @phpstan-ignore-next-line */
        if (method_exists($this, 'expectException'))
        {
            /** @phpstan-ignore-next-line */
            $this->expectException($exception);

            return;
        }

        /** @phpstan-ignore-next-line */
        $this->setExpectedException($exception);
    }
}
