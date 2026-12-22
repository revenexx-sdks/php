<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CampaignsBudgets extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * List budget lines
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $campaignId
     * @param ?string $line
     * @param ?string $currency
     * @param ?string $source
     * @param ?string $platform
     * @param ?string $notes
     * @throws RevenexxException
     * @return array
     */
    public function campaignsBudgetsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $campaignId = null, ?string $line = null, ?string $currency = null, ?string $source = null, ?string $platform = null, ?string $notes = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/budgets'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($line)) {
            Client::appendQuery($apiQuery, 'line', $line, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($platform)) {
            Client::appendQuery($apiQuery, 'platform', $platform, 'form', true, false);
        }
        if (!is_null($notes)) {
            Client::appendQuery($apiQuery, 'notes', $notes, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * @param string $campaignId
     * @param string $line
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $notes
     * @param ?float $planned
     * @param ?float $spent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsBudgetsCreate(string $campaignId, string $line, ?string $currency = null, string|\Revenexx\Omitted|null $notes = \Revenexx\Omitted::Value, ?float $planned = null, ?float $spent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/budgets'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['campaign_id'] = $campaignId;
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['line'] = $line;
        if ($notes !== \Revenexx\Omitted::Value) {
            $apiParams['notes'] = $notes;
        }
        if (!is_null($planned)) {
            $apiParams['planned'] = $planned;
        }
        if (!is_null($spent)) {
            $apiParams['spent'] = $spent;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsBudgetsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/budgets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsBudgetsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/budgets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * @param string $id
     * @param ?string $campaignId
     * @param ?string $currency
     * @param ?string $line
     * @param string|\Revenexx\Omitted|null $notes
     * @param ?float $planned
     * @param ?float $spent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsBudgetsUpdate(string $id, ?string $campaignId = null, ?string $currency = null, ?string $line = null, string|\Revenexx\Omitted|null $notes = \Revenexx\Omitted::Value, ?float $planned = null, ?float $spent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/budgets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($campaignId)) {
            $apiParams['campaign_id'] = $campaignId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($line)) {
            $apiParams['line'] = $line;
        }
        if ($notes !== \Revenexx\Omitted::Value) {
            $apiParams['notes'] = $notes;
        }
        if (!is_null($planned)) {
            $apiParams['planned'] = $planned;
        }
        if (!is_null($spent)) {
            $apiParams['spent'] = $spent;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }
}
