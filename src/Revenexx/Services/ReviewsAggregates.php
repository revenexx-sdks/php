<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class ReviewsAggregates extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * With `product_ids` (comma-separated, at most 200): one entry per product,
     * zero for a product nobody reviewed. Without: the stored figures, paged,
     * most reviewed first.
     *
     * @param ?string $productIds
     * @param ?string $market
     * @param ?string $productId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function reviewsAggregatesList(?string $productIds = null, ?string $market = null, ?string $productId = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/aggregates'
        );

        $apiQuery = [];
        if (!is_null($productIds)) {
            Client::appendQuery($apiQuery, 'product_ids', $productIds, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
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
     * For the named products, or for every product with reviews or figures (up to
     * 1000 per call).
     *
     * @param ?array $productIds
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsAggregatesRebuild(?array $productIds = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/aggregates/rebuild'
        );

        $apiQuery = [];

        $apiParams = [];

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
     * The figures of the review's product across all markets as plain numbers:
     * the count of published reviews, their average, how many come from a
     * confirmed purchase, and their spread over the stars, five down to one, each
     * with its count and share; the entry of the review's own stars is marked
     * `mine`. A product with no published review answers zero figures and an
     * empty `distribution`. The answer carries no wording or styling: a screen
     * words and draws it.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function reviewsAggregatesReviewStars(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}/stars'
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
