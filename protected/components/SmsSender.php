<?php

class SmsSender extends CApplicationComponent
{
    public $apiKey;

    public function send($phone, $message)
    {
        if (!$phone || !$message) {
            return false;
        }

        $url = 'https://smspilot.ru/api.php';
        $params = array(
            'send' => $message,
            'to' => $phone,
            'apikey' => $this->apiKey,
            'format' => 'json',
        );

        $query = http_build_query($params, '', '&', PHP_QUERY_RFC3986);

        $context = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'timeout' => 5,
            ),
        ));

        @file_get_contents($url . '?' . $query, false, $context);

        return true;
    }
}

