<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\FeedRefWriteDestination;
use Revenexx\Enums\FeedRefPatchDestination;

class AdsFeeds extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One reference per market and destination. The feed itself is built by the
     * seo service.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $market
     * @param ?string $destination
     * @param ?string $feedId
     * @param ?string $feedUrl
     * @param ?string $label
     * @param ?string $active
     * @throws RevenexxException
     * @return array
     */
    public function adsFeedsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $market = null, ?string $destination = null, ?string $feedId = null, ?string $feedUrl = null, ?string $label = null, ?string $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/feed-refs'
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
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($destination)) {
            Client::appendQuery($apiQuery, 'destination', $destination, 'form', true, false);
        }
        if (!is_null($feedId)) {
            Client::appendQuery($apiQuery, 'feed_id', $feedId, 'form', true, false);
        }
        if (!is_null($feedUrl)) {
            Client::appendQuery($apiQuery, 'feed_url', $feedUrl, 'form', true, false);
        }
        if (!is_null($label)) {
            Client::appendQuery($apiQuery, 'label', $label, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Names the product feed a market hands to a destination. `market`,
     * `destination` and either `feed_id` or an http(s) `feed_url` are required,
     * each refused with its own 400 code when missing or wrong. A market that
     * already has a feed for the destination is refused with 409 `feed_exists`.
     * The reference starts active, and the feed itself is not built or checked
     * here.
     *
     * @param FeedRefWriteDestination $destination
     * @param string $market
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $feedId
     * @param string|\Revenexx\Omitted|null $feedUrl
     * @param string|\Revenexx\Omitted|null $label
     * @param ?mixed $metadata
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsFeedsCreate(FeedRefWriteDestination $destination, string $market, ?bool $active = null, string|\Revenexx\Omitted|null $feedId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $feedUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $label = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/feed-refs'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['destination'] = $destination;
        if ($feedId !== \Revenexx\Omitted::Value) {
            $apiParams['feed_id'] = $feedId;
        }
        if ($feedUrl !== \Revenexx\Omitted::Value) {
            $apiParams['feed_url'] = $feedUrl;
        }
        if ($label !== \Revenexx\Omitted::Value) {
            $apiParams['label'] = $label;
        }
        $apiParams['market'] = $market;
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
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
     * Removes the feed reference for good; the feed itself is not touched. To
     * switch a reference off and keep it, set `active: false`. An unknown id
     * answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsFeedsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/feed-refs/{id}'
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
     * Returns one feed reference. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsFeedsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/feed-refs/{id}'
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
     * Changes the fields the body names. Another `market` or `destination` is
     * refused with 400 `feed_fixed`. The result must still name the feed by
     * `feed_id` or `feed_url` (400 `feed_source_required`), and a `feed_url` must
     * be an http(s) address (400 `feed_url_invalid`).
     *
     * @param string $id
     * @param ?bool $active
     * @param ?FeedRefPatchDestination $destination
     * @param string|\Revenexx\Omitted|null $feedId
     * @param string|\Revenexx\Omitted|null $feedUrl
     * @param string|\Revenexx\Omitted|null $label
     * @param ?string $market
     * @param ?mixed $metadata
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsFeedsUpdate(string $id, ?bool $active = null, ?FeedRefPatchDestination $destination = null, string|\Revenexx\Omitted|null $feedId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $feedUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $label = \Revenexx\Omitted::Value, ?string $market = null, mixed $metadata = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/feed-refs/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($destination)) {
            $apiParams['destination'] = $destination;
        }
        if ($feedId !== \Revenexx\Omitted::Value) {
            $apiParams['feed_id'] = $feedId;
        }
        if ($feedUrl !== \Revenexx\Omitted::Value) {
            $apiParams['feed_url'] = $feedUrl;
        }
        if ($label !== \Revenexx\Omitted::Value) {
            $apiParams['label'] = $label;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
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
