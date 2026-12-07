<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\ReviewsReviewsCreateSource;
use Revenexx\Enums\ReviewsReviewsCreateState;

class ReviewsReviews extends Service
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
    public function reviewsReviewsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $q = null, ?string $id = null, ?string $productId = null, ?string $sku = null, ?string $productName = null, ?string $orderId = null, ?string $orderNumber = null, ?string $requestId = null, ?string $contactId = null, ?string $organizationId = null, ?string $rating = null, ?string $locale = null, ?string $market = null, ?string $verifiedPurchase = null, ?string $source = null, ?string $state = null, ?string $externalId = null, ?string $trashBatch = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews'
        );

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
        }

        if (!is_null($trashed)) {
            $apiParams['trashed'] = $trashed;
        }

        if (!is_null($q)) {
            $apiParams['q'] = $q;
        }

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }

        if (!is_null($sku)) {
            $apiParams['sku'] = $sku;
        }

        if (!is_null($productName)) {
            $apiParams['product_name'] = $productName;
        }

        if (!is_null($orderId)) {
            $apiParams['order_id'] = $orderId;
        }

        if (!is_null($orderNumber)) {
            $apiParams['order_number'] = $orderNumber;
        }

        if (!is_null($requestId)) {
            $apiParams['request_id'] = $requestId;
        }

        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }

        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }

        if (!is_null($rating)) {
            $apiParams['rating'] = $rating;
        }

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }

        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }

        if (!is_null($verifiedPurchase)) {
            $apiParams['verified_purchase'] = $verifiedPurchase;
        }

        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }

        if (!is_null($state)) {
            $apiParams['state'] = $state;
        }

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }

        if (!is_null($trashBatch)) {
            $apiParams['trash_batch'] = $trashBatch;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * For reviews collected elsewhere. The purchase is verified only when
     * `order_id` and `contact_id` name a completed order of that contact holding
     * the product — never because a caller says so.
     *
     * @param string $productId
     * @param int $rating
     * @param ?string $authorFirstName
     * @param ?string $authorLastName
     * @param ?string $body
     * @param ?string $contactId
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $orderId
     * @param ?string $productName
     * @param ?string $publishedAt
     * @param ?string $sku
     * @param ?ReviewsReviewsCreateSource $source
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?ReviewsReviewsCreateState $state
     * @param ?string $title
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsCreate(string $productId, int $rating, ?string $authorFirstName = null, ?string $authorLastName = null, ?string $body = null, ?string $contactId = null, ?string $externalId = null, ?array $externalRefs = null, ?string $locale = null, ?string $market = null, ?string $orderId = null, ?string $productName = null, ?string $publishedAt = null, ?string $sku = null, ?ReviewsReviewsCreateSource $source = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?ReviewsReviewsCreateState $state = null, ?string $title = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews'
        );

        $apiParams = [];
        $apiParams['product_id'] = $productId;
        $apiParams['rating'] = $rating;
        $apiParams['author_first_name'] = $authorFirstName;
        $apiParams['author_last_name'] = $authorLastName;
        $apiParams['body'] = $body;
        $apiParams['contact_id'] = $contactId;

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }

        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        $apiParams['locale'] = $locale;
        $apiParams['market'] = $market;
        $apiParams['order_id'] = $orderId;
        $apiParams['product_name'] = $productName;
        $apiParams['published_at'] = $publishedAt;
        $apiParams['sku'] = $sku;
        $apiParams['source'] = $source;

        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }

        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        $apiParams['state'] = $state;
        $apiParams['title'] = $title;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsBackfillProducts(?string $after = null, ?int $limit = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/backfill-products'
        );

        $apiParams = [];

        if (!is_null($after)) {
            $apiParams['after'] = $after;
        }

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Every review in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsEmptyTrash(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/trash/empty'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * What the nightly purge does, callable by hand: every review in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsPurge(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/trash/purge'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/reviews/reviews/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/reviews/reviews/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Clears the trash marks on the review. Its parts were never touched, so they
     * come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function reviewsReviewsRestore(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/reviews/reviews/{id}/restore'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
