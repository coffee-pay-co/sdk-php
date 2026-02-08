<?php

namespace CoffeePay\Sdk\Resources;

class Currencies extends BaseResource
{
    /**
     * Retrieves a list of currencies.
     *
     * @param int $limit
     * @param int $page
     * @return array
     */
    public function list(int $limit = 100, int $page = 1): array
    {
        return $this->request('GET', '/admin/currencies', [
            'query' => [
                'limit' => $limit,
                'page' => $page
            ]
        ]);
    }

    /**
     * Retrieves a currency by ID.
     *
     * @param string $id
     * @return array
     */
    public function get(string $id): array
    {
        return $this->request('GET', "/admin/currencies/{$id}");
    }
}
