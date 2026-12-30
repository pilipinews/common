<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ArticleTest extends Testcase
{
    /**
     * @var string
     */
    protected $body = '';

    /**
     * @var string
     */
    protected $link = '';

    /**
     * @var \Pilipinews\Common\Article
     */
    protected $self;

    /**
     * @var string
     */
    protected $title = '';

    /**
     * Initializes the article instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->body = 'Lorem ipsum dolor sit amet ñunez';

        $this->link = 'https://www.sunstar.com.ph/article/1763669';

        $this->title = 'Hello World Juañito';

        $this->self = new Article($this->title, $this->body, $this->link);
    }

    /**
     * Tests Article::getBody.
     *
     * @return void
     */
    public function test_passed_if_body_is_returned()
    {
        $expect = $this->body;

        $actual = $this->self->getBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Article::getLink.
     *
     * @return void
     */
    public function test_passed_if_link_is_returned()
    {
        $expect = $this->link;

        $actual = $this->self->getLink();

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Article::getPost.
     *
     * @return void
     */
    public function test_passed_if_post_is_returned()
    {
        $expect = mb_strtoupper($this->title, 'UTF-8');

        $expect .= "\n\n" . $this->body;

        $actual = $this->self->getPost();

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests Article::getTitle.
     *
     * @return void
     */
    public function test_passed_if_title_is_returned()
    {
        $expect = $this->title;

        $actual = $this->self->getTitle();

        $this->assertEquals($expect, $actual);
    }
}
