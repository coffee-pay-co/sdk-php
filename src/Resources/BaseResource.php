<?php

namespace CoffeePay\Sdk\Resources;

use GuzzleHttp\Client as GuzzleClient;

class BaseResource
{
    protected GuzzleClient $httpClient;

    public function __construct(GuzzleClient $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    protected function request(string $method, string $uri, array $options = [])
    {
        try {
            $response = $this->httpClient->request($method, $uri, $options);
            $contents = $response->getBody()->getContents();
            $data = json_decode($contents, true);
            return $data ?? [];
        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            if ($e->hasResponse()) {
                $contents = $e->getResponse()->getBody()->getContents();
                $data = json_decode($contents, true);
                if ($data)
                    return $data;
            }
            throw $e;
        }
    }
}
