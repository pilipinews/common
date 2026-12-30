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
     * Tests Parser::toMarkdown with HTML that has no body element.
     *
     * @return void
     */
    public function test_passed_if_bodyless_html_is_handled()
    {
        $html = '<!DOCTYPE html><html><head><title>Hello</title></head></html>';

        $expect = '';

        $actual = Parser::toMarkdown($html);

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::toMarkdown with an HTML comment.
     *
     * @return void
     */
    public function test_passed_if_comment_is_stripped()
    {
        $expect = 'ab';

        $actual = Parser::toMarkdown('<p>a<!--comment-->b</p>');

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::newDom.
     *
     * @return void
     */
    public function test_passed_if_dom_is_created()
    {
        $dom = Parser::newDom('<div class="test">Hello</div>');

        $expect = 'Hello';

        $actual = $dom->filter('.test')->text();

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::toMarkdown with an empty string.
     *
     * @return void
     */
    public function test_passed_if_empty_html_is_handled()
    {
        $expect = '';

        $actual = Parser::toMarkdown('');

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::toMarkdown.
     *
     * @return void
     */
    public function test_passed_if_html_is_converted()
    {
        $expect = "PHOTO: https://pilipinews.com/img/logo.jpg\n\nHELLO WORLD!\n\nLorem ipsum dolor sit amet, consectetur (http://www.google.com) adipisicing elit. Ñumquam odit beatae rem, sed cupiditate laboriosam officia adipisci soluta ASSUMENDA vitae magñi odio ea ducimus voluptates aspernatur, nostrum nulla excepturi voluptatem.\n\n1. Illo, suscipit, iste. Magni molestiae incidunt amet fugiat, harum voluptatum.\n\n>Molestias explicabo quos esse dolorem provident ipsam? Quo, <!--quisquam-->!\n\n> This is a blockquote\n\n* ABS-CBN News\n* CNN Philippines\n* GMA News\n* Inquirer News\n* Philippine National Agency\n* Rappler News\n* Sunstar News\n\n1. Collect data from news outlets\n2. Post it as a post in Facebook\n\nPilipinews (https://pilipinews.com/)\n\nhttps://zapheus.github.io/\n\nName - Site\nZapheus - https://zapheus.github.io/\nZapheus - https://zapheus.github.io/";

        $file = __DIR__ . '/Fixture/Plates/Hello.html';

        /** @var string */
        $contents = file_get_contents($file);

        $actual = Parser::toMarkdown($contents);

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::fromJson.
     *
     * @return void
     */
    public function test_passed_if_json_is_parsed()
    {
        $html = '<script id="__NEXT_DATA__" type="application/json">{"key":"value"}</script>';

        $expect = array('key' => 'value');

        $actual = Parser::fromJson($html);

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::fromJsonLd.
     *
     * @return void
     */
    public function test_passed_if_json_ld_is_parsed()
    {
        $html = '<script type="application/ld+json">{"key":"value"}</script>';

        $expect = array('key' => 'value');

        $actual = Parser::fromJsonLd($html);

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::toMarkdown with a nested image inside a paragraph.
     *
     * @return void
     */
    public function test_passed_if_nested_image_is_converted()
    {
        $actual = Parser::toMarkdown('<p>text <img src="x.jpg"></p>');

        $this->assertTrue(strpos($actual, 'PHOTO: x.jpg') !== false);
    }

    /**
     * Tests Parser::toMarkdown with preformatted text.
     *
     * @return void
     */
    public function test_passed_if_preformatted_is_converted()
    {
        $expect = 'hello';

        $actual = Parser::toMarkdown('<pre>hello</pre>');

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Parser::toMarkdown with a horizontal rule.
     *
     * @return void
     */
    public function test_passed_if_rule_is_converted()
    {
        $expect = '---';

        $actual = Parser::toMarkdown('<hr>');

        $this->assertEquals($expect, $actual);
    }
}
