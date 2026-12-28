<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CampaignsAttribution extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The ledger. Filter `?campaign_id=`, `?order_id=`, `?is_last_touch=true`.
     * Read-only: facts are written from orders, redemptions and touches.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $factKey
     * @param ?string $campaignId
     * @param ?string $orderId
     * @param ?string $orderNumber
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $currency
     * @param ?string $market
     * @param ?string $touchKind
     * @param ?string $touchRef
     * @param ?string $variantId
     * @param ?string $isFirstTouch
     * @param ?string $isLastTouch
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAttributionList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $factKey = null, ?string $campaignId = null, ?string $orderId = null, ?string $orderNumber = null, ?string $contactId = null, ?string $organizationId = null, ?string $currency = null, ?string $market = null, ?string $touchKind = null, ?string $touchRef = null, ?string $variantId = null, ?string $isFirstTouch = null, ?string $isLastTouch = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/attribution-facts'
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
        if (!is_null($factKey)) {
            Client::appendQuery($apiQuery, 'fact_key', $factKey, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($orderNumber)) {
            Client::appendQuery($apiQuery, 'order_number', $orderNumber, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($touchKind)) {
            Client::appendQuery($apiQuery, 'touch_kind', $touchKind, 'form', true, false);
        }
        if (!is_null($touchRef)) {
            Client::appendQuery($apiQuery, 'touch_ref', $touchRef, 'form', true, false);
        }
        if (!is_null($variantId)) {
            Client::appendQuery($apiQuery, 'variant_id', $variantId, 'form', true, false);
        }
        if (!is_null($isFirstTouch)) {
            Client::appendQuery($apiQuery, 'is_first_touch', $isFirstTouch, 'form', true, false);
        }
        if (!is_null($isLastTouch)) {
            Client::appendQuery($apiQuery, 'is_last_touch', $isLastTouch, 'form', true, false);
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
     * Returns one attribution fact: the order, the campaign, the touch that links
     * them and the amount credited. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAttributionGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/attribution-facts/{id}'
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
     * The hourly schedule, callable by hand: reads committed redemptions of
     * attached promotions and orders placed in the last 48 hours from their apps,
     * and records facts under the same keys the event handlers use. Also moves
     * campaigns whose window opened or closed.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAttributionSweep(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/attribution/sweep'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
}
