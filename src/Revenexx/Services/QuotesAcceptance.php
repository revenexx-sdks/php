<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class QuotesAcceptance extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The buyer takes the offer. Sent with no positions it takes everything still
     * open; sent with positions it decides exactly those, which leaves the quote
     * `partially_accepted` and open for the rest — a second acceptance later
     * produces a SECOND order. The answer carries an `order_draft` shaped the way
     * order management takes it, with the negotiated price as `unit_price`,
     * covering only what THIS call accepted. Refused past `valid_until`, and
     * refused entirely when the merchant does not allow a basket to be taken
     * apart.
     *
     * @param string $id
     * @param ?array $items
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesAcceptanceAccept(string $id, ?array $items = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/accept'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($items)) {
            $apiParams['items'] = $items;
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
     * The buyer refuses the offer. Every position still open is declined with it.
     *
     * @param string $id
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesAcceptanceDecline(string $id, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/decline'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($reason)) {
            $apiParams['reason'] = $reason;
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
     * Writes back which order took which positions. This app cannot know the
     * order id — order management mints it after the draft was handed over —
     * so without this call the record could not answer "which order came out of
     * this quote".
     *
     * @param string $id
     * @param string $orderId
     * @param ?array $itemIds
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesAcceptanceOrdered(string $id, string $orderId, ?array $itemIds = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/ordered'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($itemIds)) {
            $apiParams['item_ids'] = $itemIds;
        }
        $apiParams['order_id'] = $orderId;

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
     * The merchant will not make an offer — not deliverable, not a customer
     * they serve, a quantity they cannot do. The reason is required: a refusal
     * the buyer cannot read is not a refusal. A SALES USER needs
     * `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches
     * only the quotes of the organizations in the data scope the gateway states
     * for that key; any other quote is a 404, and a quote they open names a
     * customer in that scope. They act as the seller, and the trail records them
     * as `rep:<code>`.
     *
     * @param string $id
     * @param string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesAcceptanceReject(string $id, string $reason, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/reject'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['reason'] = $reason;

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
