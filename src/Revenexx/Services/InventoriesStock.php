<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Tone;
use Revenexx\Enums\AvailabilityStateTone;
use Revenexx\Enums\InventoriesMovementsListType;
use Revenexx\Enums\InventoriesVocabulariesGetName;

class InventoriesStock extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The batch correction route — a stocktake, breakage, shrinkage — and the
     * manual way `on_hand` is ever put right. Quantities are SIGNED: a positive
     * one adds to the balance, a negative one takes it away, and neither is
     * written onto the row directly. Each item is booked into the movements
     * ledger as an `adjustment` and the balance follows, so a correction leaves a
     * record of who changed what and why instead of a number that silently
     * differs from yesterday's. A batch is all-or-nothing: every item is judged
     * against both guards before the first is booked, and a refusal books
     * nothing. An item is named once with its whole correction; two lines for one
     * item are refused. A reason is mandatory unless movement_reason_required is
     * 'none'.
     *
     * @param string|\Revenexx\Omitted|null $externalRef
     * @param ?array $items
     * @param string|\Revenexx\Omitted|null $locationCode
     * @param string|\Revenexx\Omitted|null $productId
     * @param float|\Revenexx\Omitted|null $quantity
     * @param string|\Revenexx\Omitted|null $reason
     * @param string|\Revenexx\Omitted|null $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAdjust(string|\Revenexx\Omitted|null $externalRef = \Revenexx\Omitted::Value, ?array $items = null, string|\Revenexx\Omitted|null $locationCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $quantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_ref'] = $externalRef;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if ($locationCode !== \Revenexx\Omitted::Value) {
            $apiParams['location_code'] = $locationCode;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($quantity !== \Revenexx\Omitted::Value) {
            $apiParams['quantity'] = $quantity;
        }
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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
     * THE stock call of this app, and a batch one: name any number of items and
     * each comes back with `on_hand`, `reserved` and the derived `available`
     * (their difference), summed across the locations in scope and broken down
     * per location, plus `orderable` — whether this much of it can be promised
     * at this moment. An item this app has never seen is NOT an error: it comes
     * back tracked:false, and the storefront decides whether an untracked item
     * sells freely. It answers the two facts a buyer would otherwise telephone
     * sales about, per location and rolled up for the item: `expected_at`, when
     * it is due back, and `availability_code`, what the source system says about
     * it as one of the codes this tenant keeps — and `orderable` weighs that
     * code's `orderable` policy as well as the quantity, with
     * `unorderable_reason` saying which of the two said no. It is also the most
     * customised surface this product has in the field. A tenant whose stock
     * really lives in an ERP — SAP live stock is the ordinary case, not the
     * exotic one — replaces exactly this one capability, 1:1, with a custom app
     * through the gateway's capability override, while every other route here
     * keeps doing the stock-keeping CRUD unchanged. That is why the request and
     * response shapes below read as a contract to be implemented rather than as
     * an implementation detail: whatever ends up answering this path has to
     * answer in these terms, these six fields included.
     *
     * A SALES USER (a caller the Sales Portal or the Sales Companion asserts)
     * reads this holding `revenexx.inventories.availability.read`, and is refused
     * with 403 `missing_permission` without it. Stock has no customer of its own:
     * a sales user reads the tenant's figures, as a storefront does. A tenant
     * that replaces this capability with an ERP override has to accept the caller
     * kind `rep` there too.
     *
     * @param ?array $items
     * @param string|\Revenexx\Omitted|null $locationCode
     * @param string|\Revenexx\Omitted|null $productId
     * @param float|\Revenexx\Omitted|null $quantity
     * @param string|\Revenexx\Omitted|null $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAvailability(?array $items = null, string|\Revenexx\Omitted|null $locationCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $quantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/availability'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if ($locationCode !== \Revenexx\Omitted::Value) {
            $apiParams['location_code'] = $locationCode;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($quantity !== \Revenexx\Omitted::Value) {
            $apiParams['quantity'] = $quantity;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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
     * An availability state is one of the codes THIS TENANT keeps for what a
     * source system says about an article: a stock row stores one in
     * `availability_code`, and the row's `expected_at` says when the article is
     * due back. The set is a table rather than a fixed list because the number a
     * source system delivers for availability is that system's number and what it
     * means is the merchant's to state. Each value carries `orderable` —
     * whether an item in this state may still be ordered — which is the fact a
     * storefront needs in order to offer or withhold the order button without
     * keeping a list of its own. This is the operator's view of the set — the
     * rows, filterable and paged, in whatever order you ask for. A CLIENT that
     * only wants to render a code does not want this route: GET
     * /inventories/vocabularies/availability-states answers the same set keyed by
     * code, ordered by `position`, with the titles per language and the
     * `orderable` flag already merged, and it is the shape every other vocabulary
     * in this platform is read in. A tenant who has never been seeded reads an
     * EMPTY list here, because the seed runs on install and on POST
     * /inventories/locations/defaults; the vocabulary route seeds on an empty
     * read and this one does not.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $title
     * @param ?string $description
     * @param ?string $labels
     * @param ?string $descriptions
     * @param ?bool $orderable
     * @param ?bool $isDefault
     * @param ?bool $active
     * @param ?Tone $tone
     * @param ?int $position
     * @param ?bool $isSystem
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAvailabilityStatesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $title = null, ?string $description = null, ?string $labels = null, ?string $descriptions = null, ?bool $orderable = null, ?bool $isDefault = null, ?bool $active = null, ?Tone $tone = null, ?int $position = null, ?bool $isSystem = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/availability-states'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($title)) {
            Client::appendQuery($apiQuery, 'title', $title, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($descriptions)) {
            Client::appendQuery($apiQuery, 'descriptions', $descriptions, 'form', true, false);
        }
        if (!is_null($orderable)) {
            Client::appendQuery($apiQuery, 'orderable', $orderable, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($tone)) {
            Client::appendQuery($apiQuery, 'tone', $tone, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($isSystem)) {
            Client::appendQuery($apiQuery, 'is_system', $isSystem, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * An availability state is one of the codes THIS TENANT keeps for what a
     * source system says about an article: a stock row stores one in
     * `availability_code`, and the row's `expected_at` says when the article is
     * due back. The set is a table rather than a fixed list because the number a
     * source system delivers for availability is that system's number and what it
     * means is the merchant's to state. Each value carries `orderable` —
     * whether an item in this state may still be ordered — which is the fact a
     * storefront needs in order to offer or withhold the order button without
     * keeping a list of its own. Reach for this when a source system
     * distinguishes something the four seeded states do not — a partial
     * delivery, a made-to-order line, a stock held for one customer. A create
     * cannot omit `code` and `title`; every other column is optional or defaulted
     * by the database. Two rows of this tenant may not share `code` — that is
     * the 409, and it answers an update that moves a row onto a sibling's value
     * exactly as it answers a second insert. Two fields decide what the state
     * DOES rather than how it reads: `orderable`, which defaults to true and is
     * what a shop acts on, and `code`, which is what a stock row stores and
     * should be treated as permanent — nothing points at it, so renaming it
     * later leaves every row carrying the old one. Creating a state changes
     * nothing on its own: a stock row has to carry its code before it means
     * anything, and the mapping from a source system's own values onto these
     * codes is made where the import runs.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param ?bool $isSystem
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?bool $orderable
     * @param ?int $position
     * @param ?AvailabilityStateTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAvailabilityStatesCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, ?bool $isSystem = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?bool $orderable = null, ?int $position = null, ?AvailabilityStateTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/availability-states'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($isSystem)) {
            $apiParams['is_system'] = $isSystem;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($orderable)) {
            $apiParams['orderable'] = $orderable;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Removes one of the tenant's availability codes. An availability state is
     * one of the codes THIS TENANT keeps for what a source system says about an
     * article: a stock row stores one in `availability_code`, and the row's
     * `expected_at` says when the article is due back. The set is a table rather
     * than a fixed list because the number a source system delivers for
     * availability is that system's number and what it means is the merchant's to
     * state. Each value carries `orderable` — whether an item in this state may
     * still be ordered — which is the fact a storefront needs in order to offer
     * or withhold the order button without keeping a list of its own. Nothing
     * points at it by foreign key, so the database takes nothing else with it.
     * Read that carefully before calling it, because the thing that is NOT
     * checked is the thing that matters: a stock row stores the CODE and not this
     * id, so nothing refuses the delete while rows still carry it, and those rows
     * keep a code the vocabulary no longer resolves. The vocabulary is `closed`,
     * so a client reads such a value as stale data rather than as a missing label
     * — but it reads no `orderable` for it either, and a shop that was
     * withholding the order button on that state stops knowing to. Move the rows
     * onto another code first (PUT /inventories/stock/{id}), or leave the state
     * in place and give it a `title` that says it is retired. Deleting all of
     * them leaves the tenant with an empty set: no read seeds it back. POST
     * /inventories/locations/defaults restores the shipped codes.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAvailabilityStatesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/availability-states/{id}'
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
     * An availability state is one of the codes THIS TENANT keeps for what a
     * source system says about an article: a stock row stores one in
     * `availability_code`, and the row's `expected_at` says when the article is
     * due back. The set is a table rather than a fixed list because the number a
     * source system delivers for availability is that system's number and what it
     * means is the merchant's to state. Each value carries `orderable` —
     * whether an item in this state may still be ordered — which is the fact a
     * storefront needs in order to offer or withhold the order button without
     * keeping a list of its own. This reads one of them by ROW ID, which is what
     * an editor holds after listing the set and is not what anything else stores:
     * a stock row carries the CODE. A caller holding a code cannot use this route
     * — filter the collection with `?code=`, or read GET
     * /inventories/vocabularies/availability-states, which is keyed the way the
     * rest of the platform refers to these values.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAvailabilityStatesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/availability-states/{id}'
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
     * Partial update: send the fields that change. An availability state is one
     * of the codes THIS TENANT keeps for what a source system says about an
     * article: a stock row stores one in `availability_code`, and the row's
     * `expected_at` says when the article is due back. The set is a table rather
     * than a fixed list because the number a source system delivers for
     * availability is that system's number and what it means is the merchant's to
     * state. Each value carries `orderable` — whether an item in this state may
     * still be ordered — which is the fact a storefront needs in order to offer
     * or withhold the order button without keeping a list of its own. The safe
     * edits are the readable ones — `title`, `labels`, `description`,
     * `descriptions`, `tone`, `position` — and they reach every screen at once,
     * which is the point of the set living here. `orderable` is the consequential
     * one: flipping it to false takes the order button away from every article in
     * this state on the next read, with no stock row touched and no movement
     * booked. `code` is the one to leave alone — a stock row stores the code,
     * nothing in the database points at it, so moving it orphans every row that
     * names the old value. Two rows of this tenant may not share `code` — that
     * is the 409, and it answers an update that moves a row onto a sibling's
     * value exactly as it answers a second insert.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param ?bool $isSystem
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?bool $orderable
     * @param ?int $position
     * @param ?string $title
     * @param ?AvailabilityStateTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesAvailabilityStatesUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, ?bool $isSystem = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?bool $orderable = null, ?int $position = null, ?string $title = null, ?AvailabilityStateTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/availability-states/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($isSystem)) {
            $apiParams['is_system'] = $isSystem;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($orderable)) {
            $apiParams['orderable'] = $orderable;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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

    /**
     * The movements ledger, read end to end. Every stock change this app has ever
     * made is a booking row in it — a receipt, a correction, a hold, a release,
     * a shipment, a return — which is what lets one list be an audit trail and
     * an event feed at the same time: these are the rows the
     * `stock_movement.created` event carries, so a consumer that missed an event
     * catches up by paging here. Append-only: the ledger has no update and no
     * delete, because a correction is another booking. `order=created_at.desc` is
     * the feed order.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $locationId
     * @param ?string $productId
     * @param ?string $sku
     * @param ?InventoriesMovementsListType $type
     * @param ?float $quantity
     * @param ?string $orderRef
     * @param ?string $reason
     * @param ?string $metadata
     * @param ?string $externalRef
     * @param ?string $createdAt
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesMovementsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $locationId = null, ?string $productId = null, ?string $sku = null, ?InventoriesMovementsListType $type = null, ?float $quantity = null, ?string $orderRef = null, ?string $reason = null, ?string $metadata = null, ?string $externalRef = null, ?string $createdAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/movements'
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
        if (!is_null($locationId)) {
            Client::appendQuery($apiQuery, 'location_id', $locationId, 'form', true, false);
        }
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($sku)) {
            Client::appendQuery($apiQuery, 'sku', $sku, 'form', true, false);
        }
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }
        if (!is_null($quantity)) {
            Client::appendQuery($apiQuery, 'quantity', $quantity, 'form', true, false);
        }
        if (!is_null($orderRef)) {
            Client::appendQuery($apiQuery, 'order_ref', $orderRef, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
        }
        if (!is_null($metadata)) {
            Client::appendQuery($apiQuery, 'metadata', $metadata, 'form', true, false);
        }
        if (!is_null($externalRef)) {
            Client::appendQuery($apiQuery, 'external_ref', $externalRef, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * A movement is one booking row in the ledger, and the ledger is append-only:
     * there is no update and no delete, because a correction is another booking.
     * `quantity` is SIGNED and its sign follows the `type` — a receipt books +5
     * and the reserve that promises those goods books −5, even though the
     * reservation it created carries +5 as a positive hold. GET
     * /inventories/vocabularies/movement-types is the list of types with the
     * words for them. A booking says what changed, not what the balance became:
     * it carries no running total, so the row's story is read by listing the
     * ledger for that location and item rather than by fetching one id.
     * `location_id` is a plain uuid and not a foreign key, so a booking outlives
     * the location it was made at and this route will happily hand back one whose
     * location no longer resolves — that is the audit trail doing its job, not
     * a broken row. Fixing a wrong booking is another booking (POST
     * /inventories/adjust); nothing here can be edited or removed.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesMovementsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/movements/{id}'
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
     * Books a delivery into the receiving location (the caller's location_code,
     * else the default_location_code setting), creating the stock row if the item
     * is new. A reason is optional unless movement_reason_required is 'all'.
     * Takes a batch or one item inline.
     *
     * @param string|\Revenexx\Omitted|null $externalRef
     * @param ?array $items
     * @param string|\Revenexx\Omitted|null $locationCode
     * @param string|\Revenexx\Omitted|null $productId
     * @param float|\Revenexx\Omitted|null $quantity
     * @param string|\Revenexx\Omitted|null $reason
     * @param string|\Revenexx\Omitted|null $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesReceive(string|\Revenexx\Omitted|null $externalRef = \Revenexx\Omitted::Value, ?array $items = null, string|\Revenexx\Omitted|null $locationCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $quantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/receive'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_ref'] = $externalRef;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if ($locationCode !== \Revenexx\Omitted::Value) {
            $apiParams['location_code'] = $locationCode;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($quantity !== \Revenexx\Omitted::Value) {
            $apiParams['quantity'] = $quantity;
        }
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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
     * The replenishment worklist: the stock rows that have run down far enough
     * that somebody has to order more, in one list rather than as a query a
     * caller has to build. Computed on read, so it is never stale: a row alerts
     * when available (on_hand − reserved) has fallen to or below its own
     * reorder_point, or the reorder_point_default setting when it carries none. A
     * point of 0 never alerts. Answers enabled:false with an empty list when
     * reorder_alert_enabled is off — a tenant replenishing from an ERP should
     * not be told twice.
     *
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesReorderAlerts(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/reorder-alerts'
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
     * Publishes `stock_level.low` on the event bus for every row GET
     * /inventories/reorder-alerts currently lists, so replenishment can be driven
     * by a subscriber instead of by somebody refreshing that page. Also runs
     * hourly as the `reorder-scan` schedule; this route is for driving it on
     * demand. The event id is derived from the stock row and the day, so a re-run
     * — a second click, a retried cron tick — publishes nothing new and
     * returns the ids the first run produced. Nothing is written to the app's own
     * data: this reads the same figures the alerts list computes and hands them
     * to the bus. Answers enabled:false without publishing when
     * reorder_alert_enabled is off.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesReorderScan(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/reorder-alerts/scan'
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
     * Whether a return rejoins sellable stock follows restock_on_return_default,
     * overridable per call with 'restock'. When the answer is no the response
     * says restocked:false and nothing moves — there is no movement to book,
     * because no stock moved. That branch is why this route answers 200 and its
     * sibling `receive` answers 201: a restock may legitimately create nothing.
     *
     * @param string|\Revenexx\Omitted|null $externalRef
     * @param ?array $items
     * @param string|\Revenexx\Omitted|null $locationCode
     * @param string|\Revenexx\Omitted|null $orderRef
     * @param string|\Revenexx\Omitted|null $productId
     * @param float|\Revenexx\Omitted|null $quantity
     * @param string|\Revenexx\Omitted|null $reason
     * @param bool|\Revenexx\Omitted|null $restock
     * @param string|\Revenexx\Omitted|null $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesRestock(string|\Revenexx\Omitted|null $externalRef = \Revenexx\Omitted::Value, ?array $items = null, string|\Revenexx\Omitted|null $locationCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $orderRef = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $quantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $restock = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/restock'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_ref'] = $externalRef;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if ($locationCode !== \Revenexx\Omitted::Value) {
            $apiParams['location_code'] = $locationCode;
        }
        if ($orderRef !== \Revenexx\Omitted::Value) {
            $apiParams['order_ref'] = $orderRef;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($quantity !== \Revenexx\Omitted::Value) {
            $apiParams['quantity'] = $quantity;
        }
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
        }
        if ($restock !== \Revenexx\Omitted::Value) {
            $apiParams['restock'] = $restock;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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
     * A stock level is ONE item at ONE location, and it carries two numbers,
     * neither of which is the sellable one: `on_hand` is what is physically there
     * INCLUDING everything already promised, and `reserved` is what has been
     * promised — it never reduces `on_hand`. What may still be sold is their
     * difference, `available`, which the database works out from the two on every
     * write (a generated column): it can be read, filtered and ordered by, and
     * never written. `below_reorder` beside it is true while `available` is at or
     * below the row's OWN `reorder_point` (above 0); the tenant default is not
     * part of it, which is what GET /inventories/reorder-alerts adds. This is the
     * operator's view — the whole book, filtered by location or by item — not
     * the shop's: a storefront asking "can I sell five of this" wants POST
     * /inventories/availability, which sums an item across locations and answers
     * `orderable` instead of leaving the caller to subtract. Two things this list
     * will not do: it has no range filters, so "everything running low" is GET
     * /inventories/reorder-alerts (which also applies the tenant default) or, for
     * rows with their own point, `?below_reorder=true`; and it does not promise
     * one row per item per location — no unique index enforces that. POST
     * /inventories/stock refuses a duplicate with a 409, but that is a check and
     * not a constraint, so a row written past it, or one that predates the guard,
     * still splits an item's balance in two, and the write routes find and update
     * whichever of them the database returns first.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $locationId
     * @param ?string $productId
     * @param ?string $sku
     * @param ?float $onHand
     * @param ?float $reserved
     * @param ?float $available
     * @param ?bool $belowReorder
     * @param ?float $reorderPoint
     * @param ?string $expectedAt
     * @param ?string $availabilityCode
     * @param ?string $metadata
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $locationId = null, ?string $productId = null, ?string $sku = null, ?float $onHand = null, ?float $reserved = null, ?float $available = null, ?bool $belowReorder = null, ?float $reorderPoint = null, ?string $expectedAt = null, ?string $availabilityCode = null, ?string $metadata = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/stock'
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
        if (!is_null($locationId)) {
            Client::appendQuery($apiQuery, 'location_id', $locationId, 'form', true, false);
        }
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($sku)) {
            Client::appendQuery($apiQuery, 'sku', $sku, 'form', true, false);
        }
        if (!is_null($onHand)) {
            Client::appendQuery($apiQuery, 'on_hand', $onHand, 'form', true, false);
        }
        if (!is_null($reserved)) {
            Client::appendQuery($apiQuery, 'reserved', $reserved, 'form', true, false);
        }
        if (!is_null($available)) {
            Client::appendQuery($apiQuery, 'available', $available, 'form', true, false);
        }
        if (!is_null($belowReorder)) {
            Client::appendQuery($apiQuery, 'below_reorder', $belowReorder, 'form', true, false);
        }
        if (!is_null($reorderPoint)) {
            Client::appendQuery($apiQuery, 'reorder_point', $reorderPoint, 'form', true, false);
        }
        if (!is_null($expectedAt)) {
            Client::appendQuery($apiQuery, 'expected_at', $expectedAt, 'form', true, false);
        }
        if (!is_null($availabilityCode)) {
            Client::appendQuery($apiQuery, 'availability_code', $availabilityCode, 'form', true, false);
        }
        if (!is_null($metadata)) {
            Client::appendQuery($apiQuery, 'metadata', $metadata, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($externalRefs)) {
            Client::appendQuery($apiQuery, 'external_refs', $externalRefs, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($sourceData)) {
            Client::appendQuery($apiQuery, 'source_data', $sourceData, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Registers an item at a location. The row is born at ZERO and never gets a
     * balance from this call: `on_hand` and `reserved` are NOT accepted, because
     * they are the running total of the movements ledger, so an opening balance
     * is a receipt (POST /inventories/receive) rather than a field here, and the
     * only thing that ever moves either number afterwards is another booking.
     * What this row carries is its identity (location + `product_id`/`sku`), its
     * `reorder_point` and its metadata. `location_id` is the only field a create
     * cannot omit; every other column is optional or defaulted by the database.
     * The one rule that is a CHECK rather than a column is that a row has to
     * identify its item, so `product_id` or `sku` has to be there as well. Mostly
     * you do not need this route at all — every stock call creates the row it
     * is missing — and a second row for an item this location already tracks is
     * answered 409: no unique index enforces one row per item per location, so
     * that row would split the item's balance across two rows the write routes
     * cannot tell apart, each of them updating whichever the database returns
     * first. That guard is a check before the insert and not a constraint, so it
     * closes a double click or a re-run import and does not claim to close a race
     * between two simultaneous creates.
     *
     * @param string $locationId
     * @param string|\Revenexx\Omitted|null $availabilityCode
     * @param string|\Revenexx\Omitted|null $expectedAt
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $productId
     * @param float|\Revenexx\Omitted|null $reorderPoint
     * @param string|\Revenexx\Omitted|null $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockCreate(string $locationId, string|\Revenexx\Omitted|null $availabilityCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $expectedAt = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $reorderPoint = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/stock'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($availabilityCode !== \Revenexx\Omitted::Value) {
            $apiParams['availability_code'] = $availabilityCode;
        }
        if ($expectedAt !== \Revenexx\Omitted::Value) {
            $apiParams['expected_at'] = $expectedAt;
        }
        $apiParams['location_id'] = $locationId;
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($reorderPoint !== \Revenexx\Omitted::Value) {
            $apiParams['reorder_point'] = $reorderPoint;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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
     * A one-off, by-hand migration (RAD-386). A stock row or a reservation may
     * name its item by SKU alone, and such a record shows no product in any list
     * that labels it by product. Since 3.9.0 a new record is linked when it is
     * written; this route links the records written before that.
     *
     * It walks the stock rows, then the reservations, that carry a SKU and no
     * `product_id`, in id order, and asks the products app (`products.batch`)
     * which product carries each SKU — an exact match, whatever market the
     * product is assigned to. Caller-driven and chunked: one call works for about
     * six seconds, stopping between records once its time is up, and answers a
     * `cursor`; send it back until `done` is true.
     *
     * `dry_run` defaults to TRUE, so a call that forgets it writes nothing and
     * answers what it would link. A real run (`dry_run: false`) writes each link
     * with a compare-and-set on `product_id is null`: a record somebody linked in
     * the meantime keeps its link, and a second run links nothing twice. A SKU
     * the catalogue does not know is left as it is and named in
     * `unresolved_skus`. A SKU the products app cannot look up (it answers an
     * error for it, not an outage) is left as it is, counted under `failed` and
     * named in `failed_skus`, and the cursor moves past it. A record whose link
     * would split a balance — a stock row whose location already keeps a row
     * for that product, or a reservation whose product would make it match a
     * different stock row than the one it was booked against — is left as it
     * is, counted under `conflicts` and named in `conflict_records`, for a person
     * to merge. The ledger of movements is not rewritten: a booking is written
     * once, and a new one already names the product its stock row names.
     *
     * Every linked stock row is an update, so it publishes `stock_level.updated`
     * like any other.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockMigrateProducts(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/stock/migrate-products'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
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
     * Stops tracking one item at one location. A stock level is ONE item at ONE
     * location, and it carries two numbers, neither of which is the sellable one:
     * `on_hand` is what is physically there INCLUDING everything already
     * promised, and `reserved` is what has been promised — it never reduces
     * `on_hand`. What may still be sold is their difference, `available`, which
     * the database works out from the two on every write (a generated column): it
     * can be read, filtered and ordered by, and never written. `below_reorder`
     * beside it is true while `available` is at or below the row's OWN
     * `reorder_point` (above 0); the tenant default is not part of it, which is
     * what GET /inventories/reorder-alerts adds. A deleted balance is not
     * recoverable: the ledger is the audit trail, not the source of truth, and
     * nothing in this app ever replays it to rebuild a number — so the next
     * receipt for the same item here creates a FRESH row at zero, standing next
     * to movements that say otherwise. That used to be a trap a caller discovered
     * afterwards. It is a stated property now, because the route REFUSES while
     * the row still holds anything, and answers 409 with what it holds. The two
     * things that block are the location delete's two, asked of one row. A
     * reservation still `active` against this item at this location is the
     * sharper one: /release and /commit look their stock row up by (location,
     * item) on the very next call and would find nothing, so the hold would lower
     * no `reserved` and /commit would book the whole quantity as a shortfall —
     * orphaned immediately rather than eventually. `on_hand` above zero is the
     * stronger one: deleting a LOCATION at least meant "close this warehouse" and
     * took the balances as a side effect of the cascade, while this row IS the
     * balance, so the delete can only ever mean "no longer tracked here" — true
     * once the number is zero and a lie while it is not. POST
     * /inventories/stock/{id}/adjust to zero is the operation that makes it true,
     * and it BOOKS the movement, so the stock leaves through the ledger instead
     * of vanishing with the row. Nothing points at it by foreign key, so the
     * database takes nothing else with it. History therefore never blocks and is
     * never deleted — the ledger is keyed on (location, item) and never on this
     * id, so its bookings survive a row that is gone, BY DESIGN, exactly as they
     * survive a location that is gone.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/stock/{id}'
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
     * A stock level is ONE item at ONE location, and it carries two numbers,
     * neither of which is the sellable one: `on_hand` is what is physically there
     * INCLUDING everything already promised, and `reserved` is what has been
     * promised — it never reduces `on_hand`. What may still be sold is their
     * difference, `available`, which the database works out from the two on every
     * write (a generated column): it can be read, filtered and ordered by, and
     * never written. `below_reorder` beside it is true while `available` is at or
     * below the row's OWN `reorder_point` (above 0); the tenant default is not
     * part of it, which is what GET /inventories/reorder-alerts adds. Read it to
     * see one item's position at one place, and to get the id the two row-scoped
     * routes take: POST /inventories/stock/{id}/adjust corrects this balance, and
     * GET /inventories/reorder-alerts reports it by this id. What it does not
     * answer is how the balance got here — that is GET /inventories/movements
     * filtered by the location and item on this row, because a movement points at
     * (location, item) and never at a stock row id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/stock/{id}'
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
     * Partial update of everything on the row EXCEPT its balance and its
     * location: reorder_point, metadata, availability, and the item it names.
     * on_hand and reserved are dropped from the body — every stock change is a
     * movement, and a body carrying nothing else is answered 422 with the route
     * that was meant (POST /inventories/stock/{id}/adjust). `location_id` may be
     * repeated as the row holds it and is then dropped; another location is
     * refused, because moving a balance to another place is a booking. The item
     * (`product_id`, `sku`) may be corrected, but never onto an item another row
     * of the same location already tracks.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $availabilityCode
     * @param string|\Revenexx\Omitted|null $expectedAt
     * @param ?string $locationId
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $productId
     * @param float|\Revenexx\Omitted|null $reorderPoint
     * @param string|\Revenexx\Omitted|null $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockUpdate(string $id, string|\Revenexx\Omitted|null $availabilityCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $expectedAt = \Revenexx\Omitted::Value, ?string $locationId = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $reorderPoint = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/stock/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($availabilityCode !== \Revenexx\Omitted::Value) {
            $apiParams['availability_code'] = $availabilityCode;
        }
        if ($expectedAt !== \Revenexx\Omitted::Value) {
            $apiParams['expected_at'] = $expectedAt;
        }
        if (!is_null($locationId)) {
            $apiParams['location_id'] = $locationId;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($reorderPoint !== \Revenexx\Omitted::Value) {
            $apiParams['reorder_point'] = $reorderPoint;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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

    /**
     * Corrects the balance of ONE stock row, and only that one. It is the
     * row-scoped twin of POST /inventories/adjust: the row already knows its
     * location and item, so a caller owes nothing but a SIGNED delta on `on_hand`
     * — positive to add, negative to take away — and a reason for it. The
     * delta is not written onto the balance either; it is booked into the
     * movements ledger as an `adjustment` and the balance follows, which is why
     * the answer hands back the row at its new value instead of an
     * acknowledgement. This is the route that replaced the Cockpit's editable
     * on_hand field.
     *
     * @param string $id
     * @param float $quantity
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesStockAdjust(string $id, float $quantity, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/inventories/stock/{id}/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['quantity'] = $quantity;
        if ($reason !== \Revenexx\Omitted::Value) {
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
     * Discovery for the vocabulary routes: the enums this app publishes, each
     * with its name, its title and its description and deliberately WITHOUT its
     * values, so finding out what exists costs one small call and not one per
     * vocabulary. Names: availability-states, location-types, movement-types,
     * reservation-statuses. Fetch one with GET /inventories/vocabularies/{name};
     * a client holding the qualified pair 'inventories.<name>' builds that URL
     * from the pair alone.
     *
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/inventories/vocabularies'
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
     * One vocabulary in full: every permitted value, each carrying the title and
     * description a person reads for it and the badge tone a UI colours it with,
     * so a client renders a status or a movement type without a hard-coded table
     * of its own. `source` says who OWNS the set. 'schema' — the values are
     * read out of the column's CHECK constraint, so the served set IS the
     * enforced set and the two cannot drift; a value added to the constraint
     * appears here even before anyone labels it, titled from its own key, and
     * they come back in constraint order, which is lifecycle order for a status.
     * 'table' — the values are the TENANT's own rows, read per request and
     * ordered by the position they gave them, so a merchant extends the set
     * without waiting for a release of this app; those values carry `orderable`,
     * `is_default`, `is_system` and their per-language labels as well. Reading
     * the set never writes it: the shipped one is seeded on install and by POST
     * /inventories/locations/defaults, and a tenant that cleared its set reads it
     * empty. 'closed' is true either way: the set is exhaustive at this moment,
     * so a value outside it is stale data rather than a missing label. Names:
     * availability-states, location-types, movement-types, reservation-statuses.
     *
     * @param InventoriesVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function inventoriesVocabulariesGet(InventoriesVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/inventories/vocabularies/{name}'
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
