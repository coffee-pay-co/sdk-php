<?php

namespace CoffeePay\Sdk;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;
use CoffeePay\Sdk\Utils\AuthUtils;
use CoffeePay\Sdk\Resources\SubscriptionsPlans;
use CoffeePay\Sdk\Resources\Currencies;

class CoffeeSDK
{
    private array $config;
    private GuzzleClient $httpClient;

    public SubscriptionsPlans $subscriptionsPlans;
    public Currencies $currencies;

    public function __construct(array $config)
    {
        $this->config = $config;

        $stack = HandlerStack::create();

        // Auth Middleware to inject JWT token
        $stack->push(Middleware::mapRequest(function (RequestInterface $request) {
            $token = AuthUtils::generateJWT(
                $this->config['apiKey'],
                $this->config['apiSecret']
            );
            return $request->withHeader('Authorization', "Bearer $token");
        }));

        $this->httpClient = new GuzzleClient([
            'base_uri' => $this->config['baseUrl'] ?? 'https://production.coffee-pay.co/api/v1',
            'timeout' => $this->config['timeout'] ?? 30.0,
            'handler' => $stack,
        ]);

        $this->subscriptionsPlans = new SubscriptionsPlans($this->httpClient);
        $this->currencies = new Currencies($this->httpClient);
    }
}
