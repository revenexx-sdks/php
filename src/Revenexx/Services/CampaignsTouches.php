<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CampaignsTouches extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?campaign_id=`, `?kind=`, `?contact_id=`. Read-only.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $touchKey
     * @param ?string $campaignId
     * @param ?string $kind
     * @param ?string $ref
     * @param ?string $variantId
     * @param ?string $contactId
     * @param ?string $sessionKey
     * @param ?string $orderId
     * @param ?string $market
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTouchesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $touchKey = null, ?string $campaignId = null, ?string $kind = null, ?string $ref = null, ?string $variantId = null, ?string $contactId = null, ?string $sessionKey = null, ?string $orderId = null, ?string $market = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/touches'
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
        if (!is_null($touchKey)) {
            Client::appendQuery($apiQuery, 'touch_key', $touchKey, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($ref)) {
            Client::appendQuery($apiQuery, 'ref', $ref, 'form', true, false);
        }
        if (!is_null($variantId)) {
            Client::appendQuery($apiQuery, 'variant_id', $variantId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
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
     * A batch of at most 500 on-site impressions, on-site clicks and ad clicks.
     * Each item is judged on its own; an item with a key already recorded is
     * counted as a duplicate.
     *
     * @param array $touches
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTouchesIngest(array $touches, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/touches'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['touches'] = $touches;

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
     * Returns one recorded touch: the campaign, the kind of reaction, such as an
     * on-site impression or a click, and when it happened. An unknown id answers
     * 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTouchesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/touches/{id}'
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
}
