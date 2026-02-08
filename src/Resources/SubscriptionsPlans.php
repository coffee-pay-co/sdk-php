<?php

namespace CoffeePay\Sdk\Resources;

class SubscriptionsPlans extends BaseResource
{
    /**
     * Retrieves a list of subscription plans.
     *
     * @param int $limit
     * @param int $page
     * @return array
     */
    public function list(int $limit = 100, int $page = 1): array
    {
        return $this->request('GET', '/subscriptions-plans', [
            'query' => [
                'limit' => $limit,
                'page' => $page
            ]
        ]);
    }

    /**
     * Creates a new subscription plan.
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array
    {
        $data['source'] = 'API';
        return $this->request('POST', '/subscriptions-plans', [
            'json' => $data
        ]);
    }

    /**
     * Retrieves a subscription plan by ID.
     *
     * @param string $id
     * @return array
     */
    public function get(string $id): array
    {
        return $this->request('GET', "/subscriptions-plans/{$id}");
    }

    /**
     * Updates an existing subscription plan.
     *
     * @param string $id
     * @param array $data
     * @return array
     */
    public function update(string $id, array $data): array
    {
        return $this->request('PATCH', "/subscriptions-plans/{$id}", [
            'json' => $data
        ]);
    }

    /**
     * Deletes a subscription plan by ID.
     *
     * @param string $id
     * @return array
     */
    public function delete(string $id): array
    {
        return $this->request('DELETE', "/subscriptions-plans/{$id}");
    }
}
