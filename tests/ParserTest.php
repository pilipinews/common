<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ParserTest extends Testcase
{
    /**
     * Tests Parser::fromJson.
     *
     * @return void
     */
    public function testFromJsonMethod()
    {
        $html = '<script id="__NEXT_DATA__" type="application/json">{"key":"value"}</script>';

        $expected = array('key' => 'value');

        $this->assertEquals($expected, Parser::fromJson($html));
    }

    /**
     * Tests Parser::fromJsonLd.
     *
     * @return void
     */
    public function testFromJsonLdMethod()
    {
        $html = '<script type="application/ld+json">{"key":"value"}</script>';

        $expected = array('key' => 'value');

        $this->assertEquals($expected, Parser::fromJsonLd($html));
    }

    /**
     * Tests Parser::newDom.
     *
     * @return void
     */
    public function testNewDomMethod()
    {
        $dom = Parser::newDom('<div class="test">Hello</div>');

        $this->assertEquals('Hello', $dom->filter('.test')->text());
    }

    /**
     * Tests Parser::toMarkdown.
     *
     * @return void
     */
    public function testToMarkdownMethod()
    {
        $expected = "PHOTO: https://pilipinews.com/img/logo.jpg\n\nHELLO WORLD!\n\nLorem ipsum dolor sit amet, consectetur (http://www.google.com) adipisicing elit. Ñumquam odit beatae rem, sed cupiditate laboriosam officia adipisci soluta ASSUMENDA vitae magñi odio ea ducimus voluptates aspernatur, nostrum nulla excepturi voluptatem.\n\n1. Illo, suscipit, iste. Magni molestiae incidunt amet fugiat, harum voluptatum.\n\n>Molestias explicabo quos esse dolorem provident ipsam? Quo, <!--quisquam-->!\n\n> This is a blockquote\n\n* ABS-CBN News\n* CNN Philippines\n* GMA News\n* Inquirer News\n* Philippine National Agency\n* Rappler News\n* Sunstar News\n\n1. Collect data from news outlets\n2. Post it as a post in Facebook\n\nPilipinews (https://pilipinews.com/)\n\nhttps://zapheus.github.io/\n\nName - Site\nZapheus - https://zapheus.github.io/\nZapheus - https://zapheus.github.io/";

        $file = __DIR__ . '/Fixture/Plates/Hello.html';

        /** @var string */
        $contents = file_get_contents($file);

        $result = Parser::toMarkdown($contents);

        $this->assertEquals($expected, $result);
    }
}
