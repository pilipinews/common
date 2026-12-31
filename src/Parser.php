<?php

namespace Pilipinews\Common;

use DOMDocument;
use DOMElement;
use DOMNode;
use Symfony\Component\DomCrawler\Crawler as DomCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Parser
{
    /**
     * Returns the decoded "__NEXT_DATA__" JSON from the specified HTML.
     *
     * @param string $html
     *
     * @return array<int|string, mixed>
     */
    public static function fromJson($html)
    {
        $regex = '/<script id="__NEXT_DATA__" type="application\/json">(.*?)<\/script>/s';

        $found = preg_match($regex, $html, $match);

        $json = $found === 1 ? $match[1] : '';

        $data = json_decode($json, true);

        return is_array($data) ? $data : array();
    }

    /**
     * Returns the decoded "application/ld+json" from the specified HTML.
     *
     * @param string $html
     *
     * @return array<int|string, mixed>
     */
    public static function fromJsonLd($html)
    {
        $regex = '/<script type="application\/ld\+json"\>(.*?)<\/script\>/i';

        $found = preg_match($regex, $html, $match);

        $json = $found === 1 ? $match[1] : '';

        $data = json_decode($json, true);

        return is_array($data) ? $data : array();
    }

    /**
     * Returns a DOM crawler from the specified HTML.
     *
     * @param string $html
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    public static function newDom($html)
    {
        $dom = new DomCrawler;

        $dom->addHtmlContent($html);

        return $dom;
    }

    /**
     * Converts the specified HTML into Markdown format.
     *
     * @param string $html
     *
     * @return string
     */
    public static function toMarkdown($html)
    {
        $parser = new self;

        return $parser->parse($html);
    }

    /**
     * Parses the HTML into Markdown format.
     *
     * @param string $html
     *
     * @return string
     */
    protected function parse($html)
    {
        $needle = array("\r\n", "\r");

        $html = str_replace($needle, "\n", $html);

        if (trim($html) === '')
        {
            return '';
        }

        $document = new DOMDocument;

        $previous = libxml_use_internal_errors(true);

        $html = '<?xml encoding="UTF-8">' . $html;

        $document->loadHTML($html);

        libxml_clear_errors();

        libxml_use_internal_errors($previous);

        $nodes = $document->getElementsByTagName('body');

        $body = $nodes->item(0);

        if ($body === null)
        {
            return '';
        }

        $markdown = $this->convertBlocks($body);

        return $this->sanitize($markdown);
    }

    /**
     * Converts the children of the specified node.
     *
     * @param \DOMNode $node
     *
     * @return string
     */
    protected function convertBlocks(DOMNode $node)
    {
        $blocks = array();

        foreach ($node->childNodes as $child)
        {
            $markdown = $this->convertNode($child);

            $markdown = trim($markdown);

            if ($markdown !== '')
            {
                $blocks[] = $markdown;
            }
        }

        return implode("\n\n", $blocks);
    }

    /**
     * Converts the specified node into a markdown string.
     *
     * @param \DOMNode $node
     *
     * @return string
     */
    protected function convertNode(DOMNode $node)
    {
        if ($node->nodeType === XML_TEXT_NODE)
        {
            $value = $node->nodeValue;

            return $value === null ? '' : $value;
        }

        if ($node->nodeType === XML_COMMENT_NODE)
        {
            return '';
        }

        if (! ($node instanceof DOMElement))
        {
            return '';
        }

        $tag = $node->tagName;

        $inner = $this->convertChildren($node);

        switch ($tag)
        {
            case 'a':
                return $this->convertLink($node, $inner);
            case 'blockquote':
                return $this->convertBlockquote($node, $inner);
            case 'br':
                return $this->convertBreak($node, $inner);
            case 'b':
            case 'strong':
                return $this->convertBold($node, $inner);
            case 'em':
            case 'i':
                return $this->convertEmphasis($node, $inner);
            case 'h1':
            case 'h2':
            case 'h3':
            case 'h4':
            case 'h5':
            case 'h6':
                return $this->convertHeader($node, $inner);
            case 'hr':
                return $this->convertHorizontalRule($node, $inner);
            case 'img':
                return $this->convertImage($node, $inner);
            case 'li':
                return $this->convertListItem($node, $inner);
            case 'ol':
            case 'ul':
                return $this->convertList($node, $inner);
            case 'p':
                return $this->convertParagraph($node, $inner);
            case 'pre':
            case 'code':
                return $this->convertPreformatted($node, $inner);
            case 'table':
                return $this->convertTable($node, $inner);
            case 'td':
            case 'th':
                return $this->convertTableData($node, $inner);
            case 'tr':
                return $this->convertTableRow($node, $inner);
            default:
                return $this->convertDefault($node, $inner);
        }
    }

    /**
     * Converts the children of an element into an inline markdown string.
     *
     * @param \DOMNode $node
     *
     * @return string
     */
    protected function convertChildren(DOMNode $node)
    {
        $markdown = '';

        foreach ($node->childNodes as $child)
        {
            $markdown .= $this->convertNode($child);
        }

        return $markdown;
    }

    /**
     * Converts a link element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertLink(DOMElement $node, $inner)
    {
        $text = trim($inner, "\t\n\r\0\x0B");

        $href = $node->getAttribute('href');

        $markdown = $text . ' (' . $href . ')';

        $pattern = '/^[A-Za-z][A-Za-z0-9.+-]{1,31}:[^<>\x00-\x20]*/i';

        $same = $href === $text;

        $found = preg_match($pattern, $href);

        if ($same && $found === 1)
        {
            $markdown = $href;
        }

        return $markdown;
    }

    /**
     * Converts a blockquote element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertBlockquote(DOMElement $node, $inner)
    {
        $quote = trim($inner);

        /** @var list<string> */
        $lines = preg_split('/\r\n|\r|\n/', $quote);

        $markdown = '';

        $total = count($lines);

        foreach ($lines as $i => $line)
        {
            $markdown .= '> ' . $line . "\n";

            $i + 1 === $total && $markdown .= "\n";
        }

        return "\n\n" . $markdown;
    }

    /**
     * Converts a line break element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertBreak(DOMElement $node, $inner)
    {
        return "\n";
    }

    /**
     * Converts a bold element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertBold(DOMElement $node, $inner)
    {
        if (! $this->hasLinks($inner))
        {
            $inner = mb_convert_case($inner, MB_CASE_UPPER, 'UTF-8');
        }

        return $inner;
    }

    /**
     * Converts an emphasis element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertEmphasis(DOMElement $node, $inner)
    {
        return $inner;
    }

    /**
     * Converts a header element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertHeader(DOMElement $node, $inner)
    {
        if (! $this->hasLinks($inner))
        {
            $inner = mb_convert_case($inner, MB_CASE_UPPER, 'UTF-8');
        }

        return "\n" . $inner . "\n";
    }

    /**
     * Converts a horizontal rule element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertHorizontalRule(DOMElement $node, $inner)
    {
        return "\n\n---\n\n";
    }

    /**
     * Converts an image element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertImage(DOMElement $node, $inner)
    {
        $source = $node->getAttribute('src');

        if ($source === '')
        {
            return '';
        }

        return "\n\nPHOTO: " . $source . "\n\n";
    }

    /**
     * Converts a list element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertList(DOMElement $node, $inner)
    {
        $ordered = $node->nodeName === 'ol';

        $items = array();

        $position = 1;

        foreach ($node->childNodes as $child)
        {
            if (! ($child instanceof DOMElement))
            {
                continue;
            }

            if ($child->nodeName !== 'li')
            {
                continue;
            }

            $value = trim($this->convertChildren($child));

            if ($ordered)
            {
                $text = $position . '. ' . $value;
            }
            else
            {
                $text = '* ' . $value;
            }

            $items[] = $text;

            $position++;
        }

        return "\n" . implode("\n", $items) . "\n";
    }

    /**
     * Converts a list item element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertListItem(DOMElement $node, $inner)
    {
        return trim($inner);
    }

    /**
     * Converts a paragraph element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertParagraph(DOMElement $node, $inner)
    {
        $value = trim($inner);

        if ($value === '')
        {
            return '';
        }

        // An image (or other block) nested inside a paragraph acts as its own block
        if (strpos($value, "\n\n") !== false)
        {
            return $value;
        }

        return "\n" . $value . "\n";
    }

    /**
     * Converts a preformatted element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertPreformatted(DOMElement $node, $inner)
    {
        return "\n\n" . trim($inner) . "\n\n";
    }

    /**
     * Converts a table element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertTable(DOMElement $node, $inner)
    {
        $rows = array();

        foreach ($node->childNodes as $child)
        {
            if (! ($child instanceof DOMElement))
            {
                continue;
            }

            if ($child->nodeName !== 'tr')
            {
                continue;
            }

            $value = $this->convertTableRow($child, '');

            $rows[] = trim($value);
        }

        return "\n" . implode("\n", $rows);
    }

    /**
     * Converts a table data element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertTableData(DOMElement $node, $inner)
    {
        return trim($inner);
    }

    /**
     * Converts a table row element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertTableRow(DOMElement $node, $inner)
    {
        $children = array();

        foreach ($node->childNodes as $item)
        {
            if ($item instanceof DOMElement)
            {
                $text = $this->convertChildren($item);

                $value = str_replace("\n", ' ', $text);

                $value = trim($value);

                if ($value !== '')
                {
                    array_push($children, $value);
                }
            }
        }

        return implode(' - ', $children) . "\n";
    }

    /**
     * Converts an unhandled element.
     *
     * @param \DOMElement $node
     * @param string      $inner
     *
     * @return string
     */
    protected function convertDefault(DOMElement $node, $inner)
    {
        return $inner;
    }

    /**
     * Checks if the specified string contains a URL.
     *
     * @param string $string
     *
     * @return boolean
     */
    protected function hasLinks($string)
    {
        $regex = '(https?:\/\/(?:www\.|(?!www))[a-zA-Z0-9][a-zA-Z0-9-]+[a-zA-Z0-9]\.[^\s]{2,}|www\.[a-zA-Z0-9][a-zA-Z0-9-]+[a-zA-Z0-9]\.[^\s]{2,}|https?:\/\/(?:www\.|(?!www))[a-zA-Z0-9]\.[^\s]{2,}|www\.[a-zA-Z0-9]\.[^\s]{2,})';

        preg_match($regex, $string, $matches);

        return isset($matches[0]) === true;
    }

    /**
     * Normalizes the generated markdown.
     *
     * @param string $markdown
     *
     * @return string
     */
    protected function sanitize($markdown)
    {
        $markdown = $markdown;

        $markdown = $this->encode('--', '-', $markdown, false);

        $markdown = $this->encode('\#', '#', $markdown);

        $markdown = $this->encode('\*', '*', $markdown);

        $markdown = $this->encode('\_', '_', $markdown);

        $markdown = $this->encode('•', '*', $markdown);

        $markdown = $this->encode('…', '...', $markdown);

        $markdown = $this->encode('\[', '[', $markdown);

        $markdown = $this->encode('\]', ']', $markdown);

        $needle = array('—', '–', '\-');

        $markdown = str_replace($needle, '-', $markdown);

        $needle = array('“', '”');

        $markdown = str_replace($needle, '"', $markdown);

        $needle = array('’', '‘');

        $markdown = str_replace($needle, '\'', $markdown);

        $markdown = str_replace("\xc2\xa0", ' ', $markdown);

        $markdown = str_replace("\n\n\n", "\n\n", $markdown);

        $markdown = str_replace("\n ", "\n", $markdown);

        $markdown = htmlspecialchars_decode($markdown);

        $markdown = str_replace('\.', '.', $markdown);

        $markdown = trim($markdown, "\n\r\0\x0B");

        return trim($markdown);
    }

    /**
     * Converts the specified string.
     *
     * @param string  $from
     * @param string  $text
     * @param string  $html
     * @param boolean $whole
     *
     * @return string
     */
    protected function encode($from, $text, $html, $whole = true)
    {
        $left = $from . ' ';

        $right = $text . ' ';

        $html = str_replace($left, $right, $html);

        $left = ' ' . $from;

        $right = ' ' . $text;

        $html = str_replace($left, $right, $html);

        $left = '>' . $from;

        $right = '>' . $text;

        $html = str_replace($left, $right, $html);

        $left = $from . '<';

        $right = $text . '<';

        $html = str_replace($left, $right, $html);

        $result = str_replace($from, $text, $html);

        return $whole ? $result : $html;
    }
}
