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
     * @var \Pilipinews\Common\Article
     */
    protected $article;

    /**
     * @var string
     */
    protected $body = '';

    /**
     * @var string
     */
    protected $link = '';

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

        $this->title = 'Hello World Juañito';

        $this->link = 'https://www.sunstar.com.ph/article/1763669';

        $this->article = new Article($this->title, $this->body, $this->link);
    }

    /**
     * Tests Article::getBody.
     *
     * @return void
     */
    public function testGetBodyMethod()
    {
        $result = $this->article->getBody();

        $expected = $this->body;

        $this->assertEquals($expected, $result);
    }

    /**
     * Tests Article::getLink.
     *
     * @return void
     */
    public function testGetLinkMethod()
    {
        $result = $this->article->getLink();

        $expected = $this->link;

        $this->assertEquals($expected, $result);
    }

    /**
     * Tests Article::getTitle.
     *
     * @return void
     */
    public function testGetTitleMethod()
    {
        $result = $this->article->getTitle();

        $expected = $this->title;

        $this->assertEquals($expected, $result);
    }

    /**
     * Tests Article::getPost.
     *
     * @return void
     */
    public function testGetPostMethod()
    {
        $result = $this->article->getPost();

        $expected = mb_strtoupper($this->title, 'UTF-8');

        $expected .= "\n\n" . $this->body;

        $this->assertEquals($expected, $result);
    }
}
