<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\ReviewWriteSource;
use Revenexx\Enums\ReviewWriteState;

class Reviews extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every review of this tenant in every state, without the trash unless
     * `trashed` asks for it. Filter `?state=pending` for the moderation queue,
     * `?product_id=`, `?contact_id=` (what the audiences rule reads), `?rating=`,
     * `?verified_purchase=true`; every filter is an exact match. Free text and
     * personal data are not filters (author_first_name, author_last_name, title,
     * body, merchant_reply, rejection_reason, moderated_by, replied_by,
     * deleted_by, deleted_by_id, purge_blocked_reason; refused with 400
     * `unknown_filter`): search the text with `?q=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $q
     * @param ?string $id
     * @param ?string $productId
     * @param ?string $sku
     * @param ?string $productName
     * @param ?string $orderId
     * @param ?string $orderNumber
     * @param ?string $requestId
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $rating
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $verifiedPurchase
     * @param ?string $source
     * @param ?string $state
     * @param ?string $externalId
     * @param ?string $trashBatch
     * @throws RevenexxException
     * @return array
     */
    public function reviewsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $q = null, ?string $id = null, ?string $productId = null, ?string $sku = null, ?string $productName = null, ?string $orderId = null, ?string $orderNumber = null, ?string $requestId = null, ?string $contactId = null, ?string $organizationId = null, ?string $rating = null, ?string $locale = null, ?string $market = null, ?string $verifiedPurchase = null, ?string $source = null, ?string $state = null, ?string $externalId = null, ?string $trashBatch = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews'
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
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
        }
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($sku)) {
            Client::appendQuery($apiQuery, 'sku', $sku, 'form', true, false);
        }
        if (!is_null($productName)) {
            Client::appendQuery($apiQuery, 'product_name', $productName, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($orderNumber)) {
            Client::appendQuery($apiQuery, 'order_number', $orderNumber, 'form', true, false);
        }
        if (!is_null($requestId)) {
            Client::appendQuery($apiQuery, 'request_id', $requestId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($rating)) {
            Client::appendQuery($apiQuery, 'rating', $rating, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($verifiedPurchase)) {
            Client::appendQuery($apiQuery, 'verified_purchase', $verifiedPurchase, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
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
     * For reviews collected elsewhere. The purchase is verified only when
     * `order_id` and `contact_id` name a completed order of that contact holding
     * the product — never because a caller says so.
     *
     * @param string $productId
     * @param mixed $rating
     * @param string|\Revenexx\Omitted|null $authorFirstName
     * @param string|\Revenexx\Omitted|null $authorLastName
     * @param string|\Revenexx\Omitted|null $body
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param string|\Revenexx\Omitted|null $locale
     * @param string|\Revenexx\Omitted|null $market
     * @param string|\Revenexx\Omitted|null $orderId
     * @param string|\Revenexx\Omitted|null $productName
     * @param string|\Revenexx\Omitted|null $publishedAt
     * @param string|\Revenexx\Omitted|null $sku
     * @param ReviewWriteSource|\Revenexx\Omitted|null $source
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ReviewWriteState|\Revenexx\Omitted|null $state
     * @param string|\Revenexx\Omitted|null $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsCreate(string $productId, mixed $rating, string|\Revenexx\Omitted|null $authorFirstName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $authorLastName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $body = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $externalId = null, ?array $externalRefs = null, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $market = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $orderId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $publishedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ReviewWriteSource|\Revenexx\Omitted|null $source = \Revenexx\Omitted::Value, ?array $sourceData = null, ?string $sourceSyncedAt = null, ReviewWriteState|\Revenexx\Omitted|null $state = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($authorFirstName !== \Revenexx\Omitted::Value) {
            $apiParams['author_first_name'] = $authorFirstName;
        }
        if ($authorLastName !== \Revenexx\Omitted::Value) {
            $apiParams['author_last_name'] = $authorLastName;
        }
        if ($body !== \Revenexx\Omitted::Value) {
            $apiParams['body'] = $body;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if ($market !== \Revenexx\Omitted::Value) {
            $apiParams['market'] = $market;
        }
        if ($orderId !== \Revenexx\Omitted::Value) {
            $apiParams['order_id'] = $orderId;
        }
        $apiParams['product_id'] = $productId;
        if ($productName !== \Revenexx\Omitted::Value) {
            $apiParams['product_name'] = $productName;
        }
        if ($publishedAt !== \Revenexx\Omitted::Value) {
            $apiParams['published_at'] = $publishedAt;
        }
        $apiParams['rating'] = $rating;
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($source !== \Revenexx\Omitted::Value) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($state !== \Revenexx\Omitted::Value) {
            $apiParams['state'] = $state;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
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
     * Deprecated: the hourly job and `POST /reviews/maintenance/run` do the same;
     * this route stays until 2.0. Looks at the next `limit` reviews (default 500,
     * by id after `after`) that miss `sku` or `product_name`, looks their
     * products up from products in batches of 500 (`POST /v1/products/labels`)
     * and fills what is missing; a value already there is kept, and a product the
     * catalogue holds no name for leaves `product_name` empty rather than storing
     * its SKU as one. Idempotent; only a filled review is written, and its
     * `updated_at` moves. Continue with `after: next_after` until `done` is true:
     * a review that cannot be named never holds back the ones behind it. Counts:
     * `updated` reviews filled, `unresolved` reviews of a product the catalogue
     * does not know, `unnamed` reviews whose product has no name to add,
     * `unanswered` reviews whose lookup got no answer (not passed by
     * `next_after`, so a retry asks again). The hourly job and `POST
     * /reviews/maintenance/run` do the same for up to 2000 reviews per run.
     *
     * @param ?string $after
     * @param ?int $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsBackfillProducts(?string $after = null, ?int $limit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/backfill-products'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($after)) {
            $apiParams['after'] = $after;
        }
        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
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
     * Every review in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/trash/empty'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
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
     * What the nightly purge does, callable by hand: every review in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/trash/purge'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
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
     * The first DELETE moves the review into the trash: it stays, with everything
     * hanging off it, and counts nowhere until it is restored. Any review may go
     * in, published or not; while it is in the trash it leaves the product page
     * and the figures, which are recomputed. A DELETE on a review already in the
     * trash deletes it for good — refused while something still needs it, and
     * not for a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}'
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
     * Returns one review in any state, with its moderation data, the merchant
     * reply and its author. A review in the trash is still returned, with
     * `deleted_at` set. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function reviewsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}'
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
     * Clears the trash marks on the review. Its parts were never touched, so they
     * come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}/restore'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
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
