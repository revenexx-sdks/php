<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AddItemRequestPriceReason;
use Revenexx\Enums\PriceItemRequestPriceReason;

class QuotesPricing extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Moves every quote past its validity to expired. Runs on a schedule and on
     * demand, and is idempotent — a quote already expired is not touched twice.
     * Switching the sweep off does NOT soften the deadline: acceptance past
     * `valid_until` is refused either way.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingExpire(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/quotes/expire'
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

    /**
     * The follow-up backfill. Closes the open task of every decided or expired
     * quote that still names one, and logs a task on the contact for every open
     * quote whose follow-up customers does not know yet — one set before 1.2.0,
     * or one whose task customers could not take at the time. An open task of the
     * quote for that day is reused. Bounded (`limit`, default 25, at most 100
     * quotes of each kind per call) and idempotent: a settled quote is not
     * selected again, so repeated calls work through the rest. It also closes the
     * task an open quote still holds as a pending close — a follow-up cleared
     * while customers could not close its task. One quote whose task keeps
     * failing holds up no other; a customers app that does not answer, or a run
     * past its time budget (8 s), stops it (`stopped`). The hourly expiry sweep
     * runs it too.
     *
     * @param ?int $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingSyncFollowUps(?int $limit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/quotes/follow-ups/sync'
        );

        $apiQuery = [];

        $apiParams = [];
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
     * Removes one position while its quote is `requested` or `in_review`, and
     * re-totals the quote. The last position stays: a quote with nothing on it is
     * declined or rejected instead. A SALES USER needs `revenexx.quotes.manage`
     * (403 `permission_missing` without it) and reaches only the quotes of the
     * organizations in the data scope the gateway states for that key; any other
     * quote is a 404, and a quote they open names a customer in that scope. They
     * act as the seller, and the trail records them as `rep:<code>`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingRemoveItem(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/items/{id}/remove'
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

    /**
     * Sets or clears `follow_up_at` on an open quote and writes it to the
     * internal trail. The buyer is not told; nothing happens on the day by
     * itself. Where the quote names a contact, the follow-up is also a task with
     * that due date on the contact in customers (`follow_up_event_id`), so the
     * desk works one list of follow-ups and marks each done there. A task of this
     * quote still open for the same day (and the same assignee, when one is
     * named) is reused, so a retry logs nothing new; every other open task of the
     * quote is closed, and a close that fails is named in the trail
     * (`close_failed_event_ids`). Moving the day without an assignee keeps the
     * one the task had. A new task is logged first: when customers refuses or
     * cannot be reached, the quote is left as it was. A contact customers no
     * longer knows keeps the day on the quote alone. Accepting the whole quote,
     * declining, rejecting or expiring it closes the task. A SALES USER needs
     * `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches
     * only the quotes of the organizations in the data scope the gateway states
     * for that key; any other quote is a 404, and a quote they open names a
     * customer in that scope. They act as the seller, and the trail records them
     * as `rep:<code>`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $assignee
     * @param string|\Revenexx\Omitted|null $followUpAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingFollowUp(string $id, string|\Revenexx\Omitted|null $assignee = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $followUpAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/follow-up'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($assignee !== \Revenexx\Omitted::Value) {
            $apiParams['assignee'] = $assignee;
        }
        if ($followUpAt !== \Revenexx\Omitted::Value) {
            $apiParams['follow_up_at'] = $followUpAt;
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
     * Adds one position while the quote is `requested` or `in_review`. The line
     * is the shape a quote's lines always take — the caller names the article
     * (`name`, else `sku`, is required); this app does not read the catalogue. It
     * goes in after the last position and the quote re-totals. A sent quote takes
     * no new position: it changes by pricing it again, which leaves a revision. A
     * SALES USER needs `revenexx.quotes.manage` (403 `permission_missing` without
     * it) and reaches only the quotes of the organizations in the data scope the
     * gateway states for that key; any other quote is a 404, and a quote they
     * open names a customer in that scope. They act as the seller, and the trail
     * records them as `rep:<code>`.
     *
     * @param string $id
     * @param ?array $configuration
     * @param ?float $discountPercent
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?int $leadTimeDays
     * @param ?float $listPrice
     * @param ?array $metadata
     * @param ?string $name
     * @param ?int $position
     * @param ?AddItemRequestPriceReason $priceReason
     * @param ?string $productId
     * @param ?float $quantity
     * @param ?float $quotedPrice
     * @param ?string $sku
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?float $taxRate
     * @param ?string $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingAddItem(string $id, ?array $configuration = null, ?float $discountPercent = null, ?string $externalId = null, ?array $externalRefs = null, ?int $leadTimeDays = null, ?float $listPrice = null, ?array $metadata = null, ?string $name = null, ?int $position = null, ?AddItemRequestPriceReason $priceReason = null, ?string $productId = null, ?float $quantity = null, ?float $quotedPrice = null, ?string $sku = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?float $taxRate = null, ?string $unit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/items'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($configuration)) {
            $apiParams['configuration'] = $configuration;
        }
        if (!is_null($discountPercent)) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($leadTimeDays)) {
            $apiParams['lead_time_days'] = $leadTimeDays;
        }
        if (!is_null($listPrice)) {
            $apiParams['list_price'] = $listPrice;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($priceReason)) {
            $apiParams['price_reason'] = $priceReason;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if (!is_null($quotedPrice)) {
            $apiParams['quoted_price'] = $quotedPrice;
        }
        if (!is_null($sku)) {
            $apiParams['sku'] = $sku;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($taxRate)) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if (!is_null($unit)) {
            $apiParams['unit'] = $unit;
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
     * The desk calculating line by line. Sets the quantity, the negotiated price
     * (or the discount on the list price, which moves it), its reason and the
     * lead time of one position, re-totals the line and the quote, and tells
     * nobody: no event, no trail entry, no status change. Allowed while the quote
     * is `requested` or `in_review`; the buyer learns of it when the quote is
     * sent through `POST /quotes/quotes/{id}/price`. A sent quote keeps the
     * figures the buyer holds: it is priced again through that route, which
     * leaves a revision. A key left out keeps what it has; `null` clears it, and
     * a position without a negotiated price counts at its list price. A SALES
     * USER needs `revenexx.quotes.price` (403 `permission_missing` without it)
     * and reaches only the quotes of the organizations in the data scope the
     * gateway states for that key; any other quote is a 404.
     *
     * @param string $id
     * @param string $itemId
     * @param float|\Revenexx\Omitted|null $discountPercent
     * @param float|\Revenexx\Omitted|null $effectiveDiscountPercent
     * @param int|\Revenexx\Omitted|null $leadTimeDays
     * @param PriceItemRequestPriceReason|\Revenexx\Omitted|null $priceReason
     * @param ?float $quantity
     * @param float|\Revenexx\Omitted|null $quotedPrice
     * @param float|\Revenexx\Omitted|null $unitPrice
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingItem(string $id, string $itemId, float|\Revenexx\Omitted|null $discountPercent = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $effectiveDiscountPercent = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $leadTimeDays = \Revenexx\Omitted::Value, PriceItemRequestPriceReason|\Revenexx\Omitted|null $priceReason = \Revenexx\Omitted::Value, ?float $quantity = null, float|\Revenexx\Omitted|null $quotedPrice = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $unitPrice = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{item_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($itemId, false, false))],
            '/v1/quotes/quotes/{id}/items/{item_id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($discountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if ($effectiveDiscountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['effective_discount_percent'] = $effectiveDiscountPercent;
        }
        if ($leadTimeDays !== \Revenexx\Omitted::Value) {
            $apiParams['lead_time_days'] = $leadTimeDays;
        }
        if ($priceReason !== \Revenexx\Omitted::Value) {
            $apiParams['price_reason'] = $priceReason;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if ($quotedPrice !== \Revenexx\Omitted::Value) {
            $apiParams['quoted_price'] = $quotedPrice;
        }
        if ($unitPrice !== \Revenexx\Omitted::Value) {
            $apiParams['unit_price'] = $unitPrice;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * The merchant's side of the desk, and THE designated override point of this
     * app: a tenant whose prices come out of an ERP replaces this one capability
     * at the gateway and keeps everything else. Sets a negotiated price per
     * position, a validity, and the note the customer reads. Re-pricing a quote
     * the buyer has already seen writes a new revision by default, so every round
     * of a negotiation stays readable. A SALES USER needs `revenexx.quotes.price`
     * (403 `permission_missing` without it) and reaches only the quotes of the
     * organizations in the data scope the gateway states for that key; any other
     * quote is a 404. Sending binds the discount limits: no position may be
     * discounted above the tenant's central limit (setting
     * `max_discount_percent`, 422 `discount_above_limit`), whoever sends it. A
     * sales user is held to their own limit from their roles (`discount_percent`,
     * never above the central one; the central one when they have none); above it
     * they need `revenexx.quotes.release`, or a release granted for exactly the
     * positions they send (`POST /quotes/quotes/{id}/release-request`), else 403
     * `discount_release_required` with the open release in `details.release`. A
     * refused round writes nothing. Sending closes the quote's open releases: the
     * one it went out under is `used`, any other `lapsed`.
     *
     * @param string $id
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?array $items
     * @param ?string $sellerNote
     * @param ?string $senderCountry
     * @param ?float $shippingAmount
     * @param ?float $shippingTaxRate
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingPrice(string $id, ?string $externalId = null, ?array $externalRefs = null, ?array $items = null, ?string $sellerNote = null, ?string $senderCountry = null, ?float $shippingAmount = null, ?float $shippingTaxRate = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/price'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if (!is_null($sellerNote)) {
            $apiParams['seller_note'] = $sellerNote;
        }
        if (!is_null($senderCountry)) {
            $apiParams['sender_country'] = $senderCountry;
        }
        if (!is_null($shippingAmount)) {
            $apiParams['shipping_amount'] = $shippingAmount;
        }
        if (!is_null($shippingTaxRate)) {
            $apiParams['shipping_tax_rate'] = $shippingTaxRate;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($validUntil)) {
            $apiParams['valid_until'] = $validUntil;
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
     * Claims a request: it moves out of the unattended queue and gets an owner,
     * which is what a sales worklist filters by. A SALES USER needs
     * `revenexx.quotes.price` (403 `permission_missing` without it) and reaches
     * only the quotes of the organizations in the data scope the gateway states
     * for that key; any other quote is a 404.
     *
     * @param string $id
     * @param ?string $ownerId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingReview(string $id, ?string $ownerId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/review'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($ownerId)) {
            $apiParams['owner_id'] = $ownerId;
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
     * Announces `quote.expiring` now, with `manual: true`, instead of waiting for
     * the sweep — so whatever mails the expiry warning mails this too — and
     * writes it to the trail the buyer reads. Only for a quote the buyer holds
     * (`quoted`, `partially_accepted`). A SALES USER needs
     * `revenexx.quotes.manage` (403 `permission_missing` without it) and reaches
     * only the quotes of the organizations in the data scope the gateway states
     * for that key; any other quote is a 404, and a quote they open names a
     * customer in that scope. They act as the seller, and the trail records them
     * as `rep:<code>`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesPricingRemind(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/send-reminder'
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
