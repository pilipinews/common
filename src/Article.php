<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Article
{
    /**
     * @var string
     */
    protected $body;

    /**
     * @var string
     */
    protected $title;

    /**
     * @var string
     */
    protected $link;

    /**
     * Initializes the article instance.
     *
     * @param string $title
     * @param string $body
     * @param string $link
     */
    public function __construct($title, $body, $link)
    {
        $this->body = $body;

        $this->title = $title;

        $this->link = $link;
    }

    /**
     * Returns the body content.
     *
     * @return string
     */
    public function getBody()
    {
        return $this->body;
    }

    /**
     * Returns the source link.
     *
     * @return string
     */
    public function getLink()
    {
        return $this->link;
    }

    /**
     * Returns both title and body content.
     *
     * @return string
     */
    public function getPost()
    {
        $title = mb_strtoupper($this->title, 'UTF-8');

        return $title . "\n\n" . $this->body;
    }

    /**
     * Returns the title text.
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }
}
