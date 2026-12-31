<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Input
{
    /**
     * @var array<int|string, mixed>
     */
    protected $data = array();

    /**
     * @param array<int|string, mixed> $data
     */
    public function __construct($data = array())
    {
        $this->data = $data;
    }

    /**
     * @param string $key
     *
     * @return \Pilipinews\Common\Input[]
     */
    public function asArray($key)
    {
        $items = $this->getItem($key);

        if (! is_array($items))
        {
            return array();
        }

        $rows = array();

        foreach ($items as $item)
        {
            $data = is_array($item) ? $item : array();

            $rows[] = new Input($data);
        }

        return $rows;
    }

    /**
     * @param string $key
     *
     * @return boolean
     */
    public function asBool($key)
    {
        $bool = FILTER_VALIDATE_BOOLEAN;

        $item = $this->getItem($key);

        $item = filter_var($item, $bool);

        return $item === true;
    }

    /**
     * @param string $key
     *
     * @return \Pilipinews\Common\Input
     */
    public function asData($key)
    {
        $item = $this->getItem($key);

        $data = is_array($item) ? $item : array();

        return new Input($data);
    }

    /**
     * @param string $key
     *
     * @return float|null
     */
    public function asFloat($key)
    {
        $null = FILTER_NULL_ON_FAILURE;

        $int = FILTER_VALIDATE_FLOAT;

        $item = $this->getItem($key);

        $item = filter_var($item, $int, $null);

        return is_float($item) ? $item : null;
    }

    /**
     * @param string $key
     *
     * @return integer|null
     */
    public function asInt($key)
    {
        $null = FILTER_NULL_ON_FAILURE;

        $int = FILTER_VALIDATE_INT;

        $item = $this->getItem($key);

        $item = filter_var($item, $int, $null);

        return is_int($item) ? $item : null;
    }

    /**
     * @param string $key
     *
     * @return integer[]
     */
    public function asIntArray($key)
    {
        $items = $this->getItem($key);

        if (! is_array($items))
        {
            return array();
        }

        $rows = array();

        $null = FILTER_NULL_ON_FAILURE;

        $int = FILTER_VALIDATE_INT;

        foreach ($items as $item)
        {
            $json = json_encode($item);

            $row = filter_var($item, $int, $null);

            if (is_int($row))
            {
                $rows[] = $row;

                continue;
            }

            $text = 'Item [' . $json . ']';

            $text .= ' is not an integer';

            throw new \Exception($text);
        }

        return $rows;
    }

    /**
     * @param string $key
     *
     * @return string|null
     */
    public function asStr($key)
    {
        $item = $this->getItem($key);

        return is_string($item) ? $item : null;
    }

    /**
     * @param string $key
     *
     * @return string[]
     */
    public function asStrArray($key)
    {
        $items = $this->getItem($key);

        if (! is_array($items))
        {
            return array();
        }

        $rows = array();

        foreach ($items as $item)
        {
            $json = json_encode($item);

            if (is_string($item))
            {
                $rows[] = $item;

                continue;
            }

            $text = 'Item [' . $json . ']';

            $text .= ' is not a string';

            throw new \Exception($text);
        }

        return $rows;
    }

    /**
     * @param string $key
     *
     * @return float
     */
    public function asTrueFloat($key)
    {
        $item = $this->asFloat($key);

        if (! is_float($item))
        {
            $text = 'Key "' . $key . '" is not an integer';

            throw new \Exception($text);
        }

        return $item;
    }

    /**
     * @param string $key
     *
     * @return integer
     */
    public function asTrueInt($key)
    {
        $item = $this->asInt($key);

        if (! is_int($item))
        {
            $text = 'Key "' . $key . '" is not an integer';

            throw new \Exception($text);
        }

        return $item;
    }

    /**
     * @param string $key
     *
     * @return string
     */
    public function asTrueStr($key)
    {
        $item = $this->asStr($key);

        if (! is_string($item))
        {
            $text = 'Key "' . $key . '" is not a string';

            throw new \Exception($text);
        }

        return $item;
    }

    /**
     * @deprecated use "asBool" instead.
     *
     * @param string $key
     *
     * @return boolean
     */
    public function getAsBool($key)
    {
        return $this->asBool($key);
    }

    /**
     * @deprecated use "asFloat" instead.
     *
     * @param string $key
     *
     * @return float|null
     */
    public function getAsFloat($key)
    {
        return $this->asFloat($key);
    }

    /**
     * @deprecated use "asInt" instead.
     *
     * @param string $key
     *
     * @return integer|null
     */
    public function getAsInt($key)
    {
        return $this->asInt($key);
    }

    /**
     * @deprecated use "asTrueFloat" instead.
     *
     * @param string $key
     *
     * @return float
     */
    public function getAsPureFloat($key)
    {
        return $this->asTrueFloat($key);
    }

    /**
     * @deprecated use "asTrueInt" instead.
     *
     * @param string $key
     *
     * @return integer
     */
    public function getAsPureInt($key)
    {
        return $this->asTrueInt($key);
    }

    /**
     * @deprecated use "asTrueStr" instead.
     *
     * @param string $key
     *
     * @return string
     */
    public function getAsPureString($key)
    {
        return $this->asTrueStr($key);
    }

    /**
     * @deprecated use "asStr" instead.
     *
     * @param string $key
     *
     * @return string|null
     */
    public function getAsString($key)
    {
        return $this->asStr($key);
    }

    /**
     * @return array<int|string, mixed>
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param string $key
     *
     * @return mixed
     */
    public function getItem($key)
    {
        $exists = array_key_exists($key, $this->data);

        return $exists ? $this->data[$key] : null;
    }
}
