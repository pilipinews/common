<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Client
{
    const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/69.0.3497.100 Safari/537.36';

    /**
     * @var integer
     */
    protected $code = 0;

    /**
     * @var \CurlHandle
     */
    protected $curl;

    /**
     * Initializes the cURL session.
     */
    public function __construct()
    {
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_ENCODING, '');

        curl_setopt($curl, CURLOPT_USERAGENT, self::USER_AGENT);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $this->curl = $curl;
    }

    /**
     * Resolves a URL into its raw Wayback Machine equivalent.
     *
     * The closest available snapshot is looked up through the Wayback
     * availability API so the returned link points to the archived
     * ("id_") HTML rather than the rewritten toolbar version.
     *
     * @param string $url
     *
     * @return string
     *
     * @codeCoverageIgnore
     */
    public static function asArchive($url)
    {
        if (strpos($url, 'web.archive.org') !== false)
        {
            return $url;
        }

        $query = urlencode($url);

        $api = 'https://archive.org/wayback/available?url=' . $query;

        $client = new self;

        $client->set(CURLOPT_FOLLOWLOCATION, 1);

        $response = $client->url($api)->execute();

        $data = json_decode($response, true);

        $timestamp = '';
        $snapshot = '';

        if (is_array($data)
            && isset($data['archived_snapshots']) && is_array($data['archived_snapshots'])
            && isset($data['archived_snapshots']['closest']) && is_array($data['archived_snapshots']['closest']))
        {
            $list = $data['archived_snapshots'];

            $closest = $list['closest'];

            if (isset($closest['available']) && $closest['available'] === true
                && isset($closest['url']) && is_string($closest['url'])
                && isset($closest['timestamp']) && is_string($closest['timestamp']))
            {
                $snapshot = $closest['url'];

                $timestamp = $closest['timestamp'];
            }
        }

        if ($timestamp !== '' && $snapshot !== '')
        {
            $search = '/web/' . $timestamp . '/';

            $link = '/web/' . $timestamp . 'id_/';

            return str_replace($search, $link, $snapshot);
        }

        return 'https://web.archive.org/web/' . $url;
    }

    /**
     * Returns the HTTP status code of the last request.
     *
     * @return integer
     */
    public function code()
    {
        return $this->code;
    }

    /**
     * Performs the cURL session.
     *
     * @param boolean $close
     *
     * @return string
     */
    public function execute($close = true)
    {
        $result = curl_exec($this->curl);

        /** @var integer $code */
        $code = curl_getinfo($this->curl, CURLINFO_HTTP_CODE);

        $this->code = $code;

        $close && curl_close($this->curl);

        return is_string($result) ? $result : '';
    }

    /**
     * Fetches the given URL directly, falling back to the Wayback Machine
     * when the direct request fails.
     *
     * @param string $url
     *
     * @return string
     */
    public function fetch($url)
    {
        $this->set(CURLOPT_FOLLOWLOCATION, 1);

        $this->url($url);

        $result = $this->execute();

        if ($this->code() >= 400 || $result === '')
        {
            // @codeCoverageIgnoreStart
            $fallback = new self;

            $fallback->set(CURLOPT_FOLLOWLOCATION, 1);

            $archive = self::asArchive($url);

            $result = $fallback->url($archive)->execute();
            // @codeCoverageIgnoreEnd
        }

        return $result;
    }

    /**
     * Sets an option to the cURL session.
     *
     * @param integer $key
     * @param mixed   $value
     *
     * @return self
     */
    public function set($key, $value)
    {
        curl_setopt($this->curl, $key, $value);

        return $this;
    }

    /**
     * Sets the URL to be used in the cURL session.
     *
     * @param string $link
     *
     * @return self
     */
    public function url($link)
    {
        return $this->set(CURLOPT_URL, $link);
    }

    /**
     * Performs a new cURL session with an URL.
     *
     * @param string $url
     *
     * @return string
     */
    public static function request($url)
    {
        $curl = new self;

        return $curl->fetch($url);
    }
}
