<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class ReviewsRequests extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?state=`, `?order_id=`, `?contact_id=`, `?journey_ref=`. A token is
     * never part of the answer and cannot be filtered on.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $orderId
     * @param ?string $orderNumber
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $state
     * @param ?string $journeyRef
     * @param ?string $market
     * @param ?string $locale
     * @param ?string $reviewedCount
     * @param ?string $issuedCount
     * @throws RevenexxException
     * @return array
     */
    public function reviewsRequestsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $orderId = null, ?string $orderNumber = null, ?string $contactId = null, ?string $organizationId = null, ?string $state = null, ?string $journeyRef = null, ?string $market = null, ?string $locale = null, ?string $reviewedCount = null, ?string $issuedCount = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/requests'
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
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($journeyRef)) {
            Client::appendQuery($apiQuery, 'journey_ref', $journeyRef, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($reviewedCount)) {
            Client::appendQuery($apiQuery, 'reviewed_count', $reviewedCount, 'form', true, false);
        }
        if (!is_null($issuedCount)) {
            Client::appendQuery($apiQuery, 'issued_count', $issuedCount, 'form', true, false);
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
     * Called by the journeys `request_review` step. The same order and contact
     * answer the same link while it is valid; an expired link is replaced. The
     * link names the order's products the contact has not reviewed yet.
     *
     * @param string $contactId
     * @param string $orderId
     * @param ?string $journeyRef
     * @param ?string $locale
     * @param ?string $market
     * @param ?array $productIds
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsRequestsIssue(string $contactId, string $orderId, ?string $journeyRef = null, ?string $locale = null, ?string $market = null, ?array $productIds = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/requests'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;

        if (!is_null($journeyRef)) {
            $apiParams['journey_ref'] = $journeyRef;
        }

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }

        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        $apiParams['order_id'] = $orderId;

        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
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
     * The products of the link and which of them are reviewed. The storefront
     * renders the form from it.
     *
     * @param string $token
     * @throws RevenexxException
     * @return array
     */
    public function reviewsRequestsForm(string $token): array
    {
        $apiPath = str_replace(
            ['{token}'],
            [\rawurlencode(Client::simpleValue($token, false, false))],
            '/v1/reviews/requests/{token}'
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
     * One review per product of the link. Entries that cannot be accepted are
     * named in `rejected` while the others are written. Reviews wait for
     * moderation unless the tenant publishes high ratings at once.
     *
     * @param string $token
     * @param ?string $locale
     * @param ?array $reviews
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsRequestsSubmit(string $token, ?string $locale = null, ?array $reviews = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{token}'],
            [\rawurlencode(Client::simpleValue($token, false, false))],
            '/v1/reviews/submit/{token}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }

        if (!is_null($reviews)) {
            $apiParams['reviews'] = $reviews;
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
}
