<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\OrderListKindTone;
use Revenexx\Enums\OrderlistsVocabulariesGetName;
use Revenexx\Enums\OrderListCartMode;

class Orderlists extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * What a caller may see is a UNION, not an intersection: the lists this
     * contact owns, plus the lists their organization shares — `owner_id = X OR
     * (organization_id = Y AND shared)`. A list that satisfies both sides is
     * merged by id and counted once. Where the gateway resolved an acting
     * contact, that contact and their organization ARE the scope and neither
     * `owner_id` nor `organization_id` in the query can widen it; without a
     * resolved principal — a back-office caller holding the tenant key — the
     * two are read from the query, and a call that names neither sees every list
     * the tenant keeps. Three filters are read in all — `owner_id`,
     * `organization_id`, `kind` — and any OTHER query key is ignored rather
     * than refused, which is what the `filter` echo makes visible: a key that is
     * missing there was not applied. When only one side of the predicate is in
     * play the database pages the rows and reports the true total; when both are,
     * each side is read separately and bounded at a thousand rows, merged, and
     * paged after the merge, so `total` is the size of the merged set rather than
     * a database count. The default sort is `updated_at.desc`, which is why
     * adding a position moves its list to the front of the page. Every row
     * carries `item_count`. Without it the only way to render a per-list badge
     * was to read the positions of every list on the page — thousands of rows
     * to draw twenty numbers. The count is bounded the way the page is: at most
     * 200 lists, each capped by the tenant's max_items_per_list. A SALES USER
     * (holding revenexx.orderlists.read) reads every list, private or shared, of
     * the customers in that key's data scope; `owner_id` and `organization_id`
     * are plain filters inside it, never a union, and a customer outside the
     * scope answers an empty page.
     *
     * @param ?string $ownerId
     * @param ?string $organizationId
     * @param ?string $kind
     * @param ?string $externalId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsList(?string $ownerId = null, ?string $organizationId = null, ?string $kind = null, ?string $externalId = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists'
        );

        $apiQuery = [];
        if (!is_null($ownerId)) {
            Client::appendQuery($apiQuery, 'owner_id', $ownerId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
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
     * Three fields are required, and they are exactly the columns the database
     * will not fill in: `name`, `owner_id` and `owner_name`. Everything else has
     * an answer already — `kind` resolves to the caller's value (which must be
     * a kind the tenant keeps: an unknown one is a 400, never a silent
     * fall-back), else the market's `default_kind` setting, else the kind the
     * tenant flagged; `shared` is false; `organization_id` is null, which makes
     * `shared` meaningless because there is then nobody to share with. Nothing
     * about a list is unique: one owner may keep two lists with the same name,
     * and the same article may appear in as many lists as the buyer wants. The
     * list may be created empty or pre-filled in the same call: an optional
     * `items` array is written as the list's positions with the row, so a
     * twenty-line list is one request rather than a create followed by twenty
     * adds, and the array order is the position order. Those initial `items` are
     * normalized and article-checked BEFORE the list row is written, and both
     * caps are checked first as well — the tenant's `max_items_per_list`
     * against the array, and its `max_lists_per_owner` against what this contact
     * already keeps — so a rejected position never leaves an empty list behind
     * and a contact at their limit is refused before anything is inserted. The
     * owner is set once — no route moves a list to another contact. With an
     * acting contact (a storefront buyer) the list is theirs: `owner_id` must
     * name that contact and `organization_id`, when sent, their organization —
     * anything else is a 400, so a storefront cannot file a list under a
     * colleague or share it into a foreign organization — and the organization
     * is always the acting contact's. A back-office caller asserts no person and
     * names both itself. A SALES USER (holding revenexx.orderlists.manage)
     * creates a list for a buyer: `organization_id` is required (400
     * `organization_required`) and must be a customer in that key's data scope
     * (404 otherwise), `owner_id` must be a contact of that customer as the
     * customers app holds it (400 `owner_not_in_organization`; 502 when customers
     * cannot answer), `owner_name` is the name customers gives the contact, and
     * the provenance fields are refused. The answer's `created_by` says who made
     * the list.
     *
     * @param string $name
     * @param string $ownerId
     * @param string $ownerName
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?array $items
     * @param ?string $kind
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?bool $shared
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsCreate(string $name, string $ownerId, string $ownerName, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?array $items = null, ?string $kind = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?bool $shared = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['owner_id'] = $ownerId;
        $apiParams['owner_name'] = $ownerName;
        if (!is_null($shared)) {
            $apiParams['shared'] = $shared;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * Lists created before 4.1.0 may carry the owner's e-mail address as
     * `owner_name`, which every list and detail screen shows as the owner. This
     * walks the tenant's lists one page per call, in creation order, and renames
     * a list to its owner's first and last name when its stored name is exactly
     * that contact's address (trimmed, case-insensitive) and the customers app
     * (customers.contacts.get, once per owner per call) knows a name. Any other
     * name is left alone, an `@` in it included; a contact without a name keeps
     * the address; an owner the customers app cannot answer for is counted in
     * `failed` and left for the next run. Renaming a row does not move it in the
     * walk, so call again with `next_offset` until it is null; a second pass
     * renames nothing. Back office only: a call with an acting contact is a 403.
     * Only `owner_name` is written.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsBackfillOwnerNames(?int $limit = null, ?int $offset = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/backfill-owner-names'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }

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
     * Seeds the two kinds a fresh tenant starts with — `shopping` and `label`
     * — and gives `shopping` the default flag. Idempotent by code: `created`
     * names the kinds this call wrote, `existing` the ones that were already
     * there and were left exactly as the tenant keeps them, renamed, retoned and
     * reordered included. On a settled tenant `created` is empty. It is rarely
     * the call you need — the `app.installed` event runs the same seed, and the
     * first read of GET /orderlists/kinds on an empty table seeds before it
     * answers. It never removes a kind and never restores one a merchant deleted.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/defaults'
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
     * The add of POST /orderlists/{list_id}/items for a caller that names the
     * list in the body rather than the path. Everything else is that route: the
     * owner rule, the tenant's `max_items_per_list`, the article check where
     * `reject_unknown_articles` is on, the next free position, the touched list.
     *
     * @param string $listId
     * @param string $name
     * @param string|\Revenexx\Omitted|null $categorySlug
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $customSku
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $image
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $position
     * @param ?mixed $positionTexts
     * @param float|\Revenexx\Omitted|null $price
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantity
     * @param string|\Revenexx\Omitted|null $sku
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $subcategorySlug
     * @param float|\Revenexx\Omitted|null $taxRate
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemCreate(string $listId, string $name, string|\Revenexx\Omitted|null $categorySlug = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customSku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $image = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $position = null, mixed $positionTexts = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $price = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantity = null, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subcategorySlug = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $taxRate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/items'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($categorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['category_slug'] = $categorySlug;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($customSku !== \Revenexx\Omitted::Value) {
            $apiParams['custom_sku'] = $customSku;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($image !== \Revenexx\Omitted::Value) {
            $apiParams['image'] = $image;
        }
        $apiParams['list_id'] = $listId;
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($positionTexts !== \Revenexx\Omitted::Value) {
            $apiParams['position_texts'] = $positionTexts;
        }
        if ($price !== \Revenexx\Omitted::Value) {
            $apiParams['price'] = $price;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($subcategorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['subcategory_slug'] = $subcategorySlug;
        }
        if ($taxRate !== \Revenexx\Omitted::Value) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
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
     * The removal of DELETE /orderlists/{list_id}/items/{id}, addressed by the
     * position alone, for a caller that holds the position and not its list — a
     * delete dialog, a rollback. The owner rule of the list the position is on
     * applies exactly as under the list, the list is touched, and nothing else
     * goes with the position.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/items/{id}'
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
     * The partial update of PUT /orderlists/{list_id}/items/{id}, addressed by
     * the position alone. The list is the stored one: `list_id` may be echoed as
     * stored, and naming another list is a 400 (`item_list_fixed`) — a position
     * is added to the other list and removed here instead. An edit form's echo of
     * the row (`id`, the times, the read-only columns) is accepted; only the
     * columns a position update writes are taken from it.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $categorySlug
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $customSku
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $image
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param ?int $position
     * @param ?mixed $positionTexts
     * @param float|\Revenexx\Omitted|null $price
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantity
     * @param string|\Revenexx\Omitted|null $sku
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $subcategorySlug
     * @param float|\Revenexx\Omitted|null $taxRate
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemUpdate(string $id, string|\Revenexx\Omitted|null $categorySlug = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customSku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $image = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, mixed $positionTexts = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $price = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantity = null, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subcategorySlug = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $taxRate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/items/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($categorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['category_slug'] = $categorySlug;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($customSku !== \Revenexx\Omitted::Value) {
            $apiParams['custom_sku'] = $customSku;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($image !== \Revenexx\Omitted::Value) {
            $apiParams['image'] = $image;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($positionTexts !== \Revenexx\Omitted::Value) {
            $apiParams['position_texts'] = $positionTexts;
        }
        if ($price !== \Revenexx\Omitted::Value) {
            $apiParams['price'] = $price;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($subcategorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['subcategory_slug'] = $subcategorySlug;
        }
        if ($taxRate !== \Revenexx\Omitted::Value) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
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
     * What a saved list may be FOR — the tenant's own taxonomy, and the set
     * every `kind` on a list is drawn from. This used to be a CHECK constraint,
     * which meant a merchant who keeps reagent lists or sample lists needed a
     * release of this app to say so — and the app never branched on the value,
     * it only checked membership. The set is the tenant's rows now. Reading this
     * route on a tenant that has none seeds them, so it never answers an empty
     * set on a fresh install and a client may treat the first read as the install
     * step it no longer has to make. Rows come back in `position` order,
     * ascending, which is the order a select should offer them in, and each
     * carries the `is_default` flag that decides what a create with no `kind`
     * falls back to. Its one filter is `active`: omitted, every kind is answered,
     * the retired ones included, so a screen rendering a list's stored kind finds
     * it; `?active=true` is what a picker for a new list reads. Besides it,
     * `limit` and `offset` are the only query keys it reads, and any other is
     * ignored rather than refused — which is also why this collection answers
     * no `filter` echo. The `code` on each row, not the `id`, is what
     * `lists.kind` stores and what `?kind=` on GET /orderlists matches. A SALES
     * USER reads it with revenexx.orderlists.read.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsKindsList(?int $limit = null, ?int $offset = null, ?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/kinds'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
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
     * Adds a kind to the tenant's own taxonomy — reagent lists, sample lists,
     * whatever a merchant sorts their saved lists by — without a release of
     * this app, because nothing here branches on the value. `code` and `title`
     * are required, and they are exactly the two columns of `list_kinds` the
     * database will not fill in. The code is lowercased on the way in and
     * immutable afterwards: renaming it would orphan every list carrying it,
     * since a list stores the code and not the id. `is_default: true` promotes
     * the new kind and demotes whoever held the flag. Creating a kind changes no
     * existing list.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?OrderListKindTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsKindsCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?OrderListKindTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/kinds'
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
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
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
     * There is no foreign key behind `lists.kind` — it is a plain text column
     * holding a code, and nothing in the database points at `list_kinds` — so
     * this route's own 409 is the whole of the referential integrity. It reads
     * whether any list still carries the code and refuses if one does, and
     * refuses again when this is the last kind left, because a list must have
     * one. Nothing cascades and no list is rewritten. Two gaps the guard leaves:
     * it is a read followed by a delete with no lock between them, so a list
     * written with the code in that window survives it; and the market-scoped
     * `default_kind` SETTING is neither consulted nor cleared, so deleting the
     * kind it names leaves the setting pointing at nothing while creates fall
     * through to whichever kind holds the default flag. A list that does end up
     * naming a code nothing defines is not broken, only stranded: it is still
     * returned by GET /orderlists and GET /orderlists/{id} carrying the bare
     * code, the vocabulary no longer offers that value so a UI renders the code
     * itself, `?kind=` refuses it with a 400 naming the codes that remain, and
     * the way back is PUT /orderlists/{id} with a kind the tenant keeps. Deleting
     * the flag-holder hands the flag to the first remaining kind. The answer is
     * `{deleted, id}`, like every other delete here.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsKindsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/kinds/{id}'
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
     * One kind, by the id this route takes. The `code` is the OTHER identity and
     * the one that matters to the data: `lists.kind` stores the code and never
     * this id, so a list is joined to its kind by code while every
     * /orderlists/kinds/{id} route is addressed by uuid. A fresh tenant starts
     * with two — `shopping` and `label`, seeded on install — and everything
     * beyond them is the merchant's own. A kind seeded before 0.15.0 may hold a
     * serialized locale map in `title` and `description` where plain text
     * belongs; those rows were left as they stand, because repairing them is a
     * data change.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsKindsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/kinds/{id}'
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
     * Everything a kind has except its code: the title a person reads, the
     * sentence underneath it, the localized forms of both, the badge tone, and
     * where it sits in a select. The code is not among them and cannot be reached
     * from here at all: sending a different one is a 400 rather than a silent
     * no-op, because `lists.kind` stores the code and a rename would orphan every
     * list that carries it with no foreign key to stop it. So a rename is never
     * how a list comes to name a code nothing defines — only a delete can do
     * that. Renaming the TITLE touches no list, for the same reason. A blank
     * title, an unknown tone and a body that changes nothing are 400s; an
     * explicit null clears the description; `labels` and `descriptions` replace
     * the whole map rather than merging into it. `is_default: true` makes the
     * same move POST /orderlists/kinds/{id}/make-default makes on its own. A
     * system kind is editable like any other.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?OrderListKindTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsKindsUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?OrderListKindTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/kinds/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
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
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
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
     * One call MOVES the flag: the kind in the path is promoted and whoever held
     * the flag before is demoted in the same request, because the flag is a
     * single answer and not a per-row opinion. It is what a list created without
     * a kind falls back to, so two defaults leave the result to row order and
     * none leaves it to whatever sorts first — which is exactly why promotion
     * and demotion cannot be two calls a client makes in sequence. PUT with
     * is_default already moved it, but only as a side effect of an edit, and a
     * client promoting and then demoting by hand produces those two broken states
     * whenever one of the pair does not land. Every kind the tenant keeps is
     * walked, and only the rows whose flag is wrong are written — the new
     * default if it was not already set, the old one if it was — so the call
     * costs at most two writes and repeating it costs none, which makes it safe
     * to retry. The kind's other fields are untouched and no existing list is
     * rewritten: lists that already name a kind keep it, since the flag decides
     * only what a FUTURE create with no `kind` resolves to. The market-scoped
     * `default_kind` setting still wins where it is set; this flag is the
     * tenant-wide answer underneath it.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsKindsMakeDefault(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/kinds/{id}/make-default'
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
     * Whether this contact wants the daily mail naming the products on their
     * order lists that went on promotion. A contact who never set it has it off:
     * nobody is enrolled by default. An acting contact (a storefront buyer)
     * reaches only their own switch; another contact's answers 404. The mail also
     * needs the tenant's own switch (`promotion_alerts_enabled`) and a confirmed
     * marketing subscription, asked when it is sent.
     *
     * @param string $contactId
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsPreferencesGet(string $contactId): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/orderlists/preferences/{contact_id}'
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
     * The buyer's own consent to the promotion notice, set from their account.
     * On, the daily notice may mail them about products on their own order lists
     * that went on promotion; off, it never does. Setting the value it already
     * has changes nothing and keeps `promotion_alerts_changed_at`. An acting
     * contact reaches only their own switch; the back office may set anyone's.
     *
     * @param string $contactId
     * @param bool $promotionAlerts
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsPreferencesUpdate(string $contactId, bool $promotionAlerts, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/orderlists/preferences/{contact_id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['promotion_alerts'] = $promotionAlerts;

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
     * What the `promotion-digest` schedule does every morning at 06:00 UTC,
     * started by hand from the back office. The promotions recorded since the
     * last notice (from the promotions app's `promotion.updated` event, for
     * promotions that run and that every shopper can get, decided only once
     * promotions has synced them) are matched against the positions on every
     * list, and promotions is asked again right before sending
     * (promotions.evaluation.products); what it no longer runs for the product is
     * withdrawn. Each list owner who switched the notice on gets one marketing
     * mail through the mail service, under the tenant's
     * `promotion_alert_template` or, left empty, the notice the app ships
     * (template `orderlists-promotion-alert`, German and English, declared in the
     * manifest's `messages`), only when marketing-consents allows a send of
     * `promotion_alert_subscription_type` to them now. A buyer gets at most one
     * notice a day and each product of a promotion once; a second run the same
     * day mails nobody twice. A promotion that ended before the run is not
     * mailed. Without the tenant's switch nothing happens. A buyer whose mail
     * could not be handed over (another app unreachable), a wrong subscription
     * type or template setting (or the shipped notice not yet in the tenant's
     * templates), and a run that ran out of time (`complete: false`) keep the
     * products for the next run. Back office only: a call with an acting contact
     * is a 403.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsPromotionDigestRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/promotion-digest'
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
     * Discovery for the vocabulary routes, and nothing more: every enum this app
     * publishes, each as a name plus the words a person reads for it — its
     * title and its description — and never the values, which are one call
     * further down at GET /orderlists/vocabularies/{name}. It exists so that a
     * client holding a qualified pair like 'orderlists.kinds' can build that URL
     * from the pair alone and keep no copy of an enum of its own. Names:
     * digest-statuses, kinds. The split is deliberate rather than an economy: the
     * set of NAMES is fixed by a release of this app, so a client may cache this
     * answer for as long as it caches the contract, while the values under
     * 'kinds' are the tenant's own rows and change without a release — which is
     * why this route says nothing about them and why a UI building a select must
     * make the second call rather than read the values off here. Title and
     * description come back either as a plain string or as a locale map keyed by
     * language tag, so a client reads the tag it wants and falls back to `en` —
     * the same shape every localized field in this app carries.
     *
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orderlists/vocabularies'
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
     * One named enum with every value it permits, and enough about each value to
     * render it without a second source: the `key` the database stores and
     * enforces, the title and the description a person reads, and the semantic
     * badge `tone` a UI colours it with — which is why no client needs a colour
     * map of its own, and why the Cockpit's hand-kept one could go. A value that
     * names no tone of its own inherits the vocabulary's `default_tone`, so the
     * field is never empty. 'kinds' is table-backed: the tenant's own rows ARE
     * the value set, so a value they added appears here without a release of this
     * app, and each value carries its `labels`, `descriptions` and the
     * `is_default` flag besides. Values come back in `position` order, which is
     * the order a select should offer. 'closed' says the set is exhaustive at
     * this moment, so a value outside it is stale data rather than a missing
     * label — what changed with the move to a table is WHO may extend it, not
     * whether the set is closed. `source` says which: 'schema' where a CHECK
     * constraint owns the values, 'table' where the tenant's rows do. Names:
     * digest-statuses, kinds.
     *
     * @param OrderlistsVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsVocabulariesGet(OrderlistsVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/orderlists/vocabularies/{name}'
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
     * Takes every position with it, in the database: `items.list_id` is the app's
     * only foreign key and it is ON DELETE CASCADE, and the handler removes the
     * positions explicitly first besides. Nothing survives the list, there is no
     * soft delete and no undo — and the answer carries no count, so read the
     * list (or its `item_count`) BEFORE the call if you need to know how much
     * went. What it does NOT take is what the list has already produced: a cart
     * line built by the cart conversion (or an order position built by the order
     * route removed in 0.23.0) carries `order_list_id`, `order_list_name` and
     * `order_list_item_id` in its snapshot, and those are jsonb values inside
     * another app rather than foreign keys — ADR-0055 forbids a cross-app FK,
     * so nothing cascades there and nothing is nulled. The cart and the order are
     * unharmed, because every position was copied as a snapshot rather than
     * referenced; the provenance link is what dangles, permanently.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{id}'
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
     * The whole list in one call: the row plus every position inline, in
     * `position` order, up to a thousand of them. The nested positions collection
     * exists to CHANGE the positions, not to page them, so this is the read a
     * detail view makes. Reading is wider than writing here — an acting contact
     * sees their own lists and their organization's shared ones, and a list that
     * is neither answers 404 rather than 403, so an outsider learns nothing from
     * the difference. A SALES USER (holding revenexx.orderlists.read) reads any
     * list of a customer in that key's data scope, private ones included; any
     * other list is a 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{id}'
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
     * Rename, share or reclassify — the whole of what a list says about itself,
     * plus `metadata`. Positions go through the items routes. `owner_id` and
     * `organization_id` are fixed at create: sending the value the list has is
     * accepted as no change, any other value is a 400. A `kind` this tenant does
     * not keep is a 400, as on the create and the collection filter. An empty
     * body, a field of the wrong type, and a body that names no field this route
     * changes are all 400s rather than a no-op that only moves `updated_at`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?string $kind
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?string $ownerId
     * @param ?bool $shared
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsUpdate(string $id, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?string $kind = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?string $ownerId = null, ?bool $shared = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($ownerId)) {
            $apiParams['owner_id'] = $ownerId;
        }
        if (!is_null($shared)) {
            $apiParams['shared'] = $shared;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * The reason a buyer keeps a list at all: every position of the list goes
     * into a cart in one call. The cart is either one the caller names or one
     * this call makes. Sending 'cart_id' adds to that existing cart — whose
     * cart it is, is the carts app's rule, not checked here; omitting it creates
     * a cart named after the list for the BUYER. With an acting contact (a
     * storefront buyer) that is the acting contact — a colleague converting a
     * shared list gets the cart, not the list's owner — and it becomes their
     * current cart, because a cart the buyer cannot see is not 'added to cart';
     * without one (a back-office caller) the cart is the list owner's and is not
     * made current, so staff never displace the cart the customer is working in.
     * Which of the two happened is not left to be inferred: `cart_created` says
     * so and `cart_id` names the cart either way. 'append' (the default,
     * tenant-configurable through `cart_merge_mode`) lets the carts app merge
     * each line by product and price so quantities accumulate, and is sent one
     * line at a time precisely because that merge happens on add; 'replace' makes
     * the list the cart's whole contents in one call. Every line is priced NOW:
     * the positions go to the prices app first (one prices.resolve call per 200
     * positions, for the acting contact or else the list's owner and
     * organization, in `currency` when given), and each line carries the unit
     * price and tax rate it quotes — always the current ones. When the prices
     * app cannot tax the call (`tax.resolved: false`: several markets and none
     * named, an unknown market, no markets or tax classes set up) the conversion
     * is refused before any cart write, never sent at the saved rate or without
     * one (which the carts app reads as 0 %). Name the market with `market` where
     * the caller has no market header; it is sent to the prices app and to every
     * carts call, so the cart sits in the market its lines were priced for. The
     * price a position was saved with is informational and rides in the snapshot
     * as `saved_price`, never as the line's price: a line the prices app cannot
     * price (on request) is left out and named in `skipped` with reason
     * `no_current_price` — or, when `on_missing_article` is 'fail', the call is
     * refused. A prices app that fails is a 502, never a silent fall-back to the
     * saved price. What the cart has no column for — cost centre, custom SKU,
     * position texts — rides in each line's snapshot together with the list it
     * came from. The list itself is never touched: it is read, not emptied, so
     * the same list converts again next month. There is no direct list → order
     * route: the cart goes through the normal checkout, where approval and the
     * cost-centre budget apply. Cross-app: prices.resolve, carts.create,
     * carts.items.create, carts.items.replace.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $cartId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $market
     * @param ?OrderListCartMode $mode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsToCart(string $id, string|\Revenexx\Omitted|null $cartId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $market = \Revenexx\Omitted::Value, ?OrderListCartMode $mode = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{id}/cart'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cartId !== \Revenexx\Omitted::Value) {
            $apiParams['cart_id'] = $cartId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($market !== \Revenexx\Omitted::Value) {
            $apiParams['market'] = $market;
        }
        if (!is_null($mode)) {
            $apiParams['mode'] = $mode;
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
     * The buyer who kept a list has left, and the list is still how the company
     * orders: this hands it to another contact of the same organization, with its
     * positions, kind and sharing exactly as they were. Back office only — a
     * buyer can neither give a list away nor take a colleague's, so a call with
     * an acting contact is a 403. The new owner has to be a contact the customers
     * app knows and, when the list belongs to an organization, one of that
     * organization's contacts; only the customers app can say either, so this
     * route asks it (customers.contacts.get) and refuses when it cannot be asked
     * rather than moving a list out of the account it is shared in. The stored
     * owner name follows the new owner. Naming the owner the list already has
     * changes nothing and answers the list. The tenant's `max_lists_per_owner`
     * applies to the new owner as it does on a create. This is the only way a
     * list changes owner: PUT /orderlists/{id} refuses `owner_id`.
     *
     * @param string $id
     * @param string $ownerId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsTransferOwner(string $id, string $ownerId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{id}/transfer-owner'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['owner_id'] = $ownerId;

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
     * Every column of a position is an exact-match filter — eighteen of them,
     * which is the whole row — and they combine as AND. `list_id` is not among
     * them: it comes from the path and overwrites anything the query says. The
     * list must be one the caller may READ — a colleague's private list answers
     * 404 here exactly as it does on GET /orderlists/{id}, so an acting contact
     * cannot reach its positions through this collection. The default sort is
     * `position.asc`, and `position` is neither dense nor unique: removing a
     * position leaves its number behind while the next add takes the list's
     * current COUNT, so a delete from the middle followed by an add produces two
     * rows sharing a number and the tie falls to whatever the database returns
     * first. Sort by `created_at` where the order has to be unambiguous. A SALES
     * USER (holding revenexx.orderlists.read) reads the positions of any list of
     * a customer in that key's data scope; any other list is a 404.
     *
     * @param string $listId
     * @param ?string $id
     * @param ?string $productId
     * @param ?string $sku
     * @param ?string $name
     * @param ?string $image
     * @param ?float $quantity
     * @param ?string $unit
     * @param ?float $price
     * @param ?string $currency
     * @param ?float $taxRate
     * @param ?string $costCenterId
     * @param ?string $positionTexts
     * @param ?string $customSku
     * @param ?string $categorySlug
     * @param ?string $subcategorySlug
     * @param ?int $position
     * @param ?string $metadata
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemsList(string $listId, ?string $id = null, ?string $productId = null, ?string $sku = null, ?string $name = null, ?string $image = null, ?float $quantity = null, ?string $unit = null, ?float $price = null, ?string $currency = null, ?float $taxRate = null, ?string $costCenterId = null, ?string $positionTexts = null, ?string $customSku = null, ?string $categorySlug = null, ?string $subcategorySlug = null, ?int $position = null, ?string $metadata = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/orderlists/{list_id}/items'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($sku)) {
            Client::appendQuery($apiQuery, 'sku', $sku, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($image)) {
            Client::appendQuery($apiQuery, 'image', $image, 'form', true, false);
        }
        if (!is_null($quantity)) {
            Client::appendQuery($apiQuery, 'quantity', $quantity, 'form', true, false);
        }
        if (!is_null($unit)) {
            Client::appendQuery($apiQuery, 'unit', $unit, 'form', true, false);
        }
        if (!is_null($price)) {
            Client::appendQuery($apiQuery, 'price', $price, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($taxRate)) {
            Client::appendQuery($apiQuery, 'tax_rate', $taxRate, 'form', true, false);
        }
        if (!is_null($costCenterId)) {
            Client::appendQuery($apiQuery, 'cost_center_id', $costCenterId, 'form', true, false);
        }
        if (!is_null($positionTexts)) {
            Client::appendQuery($apiQuery, 'position_texts', $positionTexts, 'form', true, false);
        }
        if (!is_null($customSku)) {
            Client::appendQuery($apiQuery, 'custom_sku', $customSku, 'form', true, false);
        }
        if (!is_null($categorySlug)) {
            Client::appendQuery($apiQuery, 'category_slug', $categorySlug, 'form', true, false);
        }
        if (!is_null($subcategorySlug)) {
            Client::appendQuery($apiQuery, 'subcategory_slug', $subcategorySlug, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * A position is a whole saved line, not a pointer at a product. `name` is
     * required and one of `product_id` / `sku` must be set — the two things the
     * database itself insists on — and everything else is a snapshot of what
     * the buyer saw. Nothing here deduplicates: adding the same article twice
     * makes two positions, because it is the CART that merges lines by product
     * and price, not the list. The new row takes the list's current position
     * COUNT unless the payload names a `position` of its own, so it collides with
     * an existing number whenever an earlier position was deleted from the
     * middle. The list's `updated_at` is touched, which is what the default sort
     * of GET /orderlists reads. A SALES USER (holding revenexx.orderlists.manage)
     * adds to any list of a customer in that key's data scope; any other list is
     * a 404.
     *
     * @param string $listId
     * @param string $name
     * @param string|\Revenexx\Omitted|null $categorySlug
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $customSku
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $image
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $position
     * @param ?mixed $positionTexts
     * @param float|\Revenexx\Omitted|null $price
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantity
     * @param string|\Revenexx\Omitted|null $sku
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $subcategorySlug
     * @param float|\Revenexx\Omitted|null $taxRate
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemsCreate(string $listId, string $name, string|\Revenexx\Omitted|null $categorySlug = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customSku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $image = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $position = null, mixed $positionTexts = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $price = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantity = null, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subcategorySlug = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $taxRate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/orderlists/{list_id}/items'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($categorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['category_slug'] = $categorySlug;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($customSku !== \Revenexx\Omitted::Value) {
            $apiParams['custom_sku'] = $customSku;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($image !== \Revenexx\Omitted::Value) {
            $apiParams['image'] = $image;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($positionTexts !== \Revenexx\Omitted::Value) {
            $apiParams['position_texts'] = $positionTexts;
        }
        if ($price !== \Revenexx\Omitted::Value) {
            $apiParams['price'] = $price;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($subcategorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['subcategory_slug'] = $subcategorySlug;
        }
        if ($taxRate !== \Revenexx\Omitted::Value) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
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
     * Set semantics: what you send becomes the list's positions and everything
     * else is deleted. Ids are NOT preserved — every row is dropped and
     * rewritten, so a client holding position ids must re-read them — and an
     * empty array empties the list. Both guards run before the first delete, so
     * an oversized or unknown-article replace answers 400 with the list still
     * holding exactly what it held. It is not a renumbering call: an entry that
     * names no `position` takes its array index, one that names its own keeps it,
     * so the array order is the default rather than an override. Writing is
     * narrower than reading: the owner may always replace, and anyone else only
     * when the list is shared with their own organization AND the tenant turned
     * `shared_lists_editable` on — otherwise a caller who can READ the list
     * through the sharing rule is answered 403 here. The delete-then-insert is
     * not wrapped in a transaction of its own, so a client should treat a failed
     * replace as a list of unknown contents and re-read it rather than retry
     * blind. The answer is the whole new set in the same paged envelope every
     * other collection uses, with `limit`, `offset` and `total` describing
     * exactly what was written; the list's `updated_at` is touched, which moves
     * it to the front of the default GET /orderlists page.
     *
     * @param string $listId
     * @param array $items
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemsReplace(string $listId, array $items, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/orderlists/{list_id}/items'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['items'] = $items;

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
     * Removes one saved line and takes nothing with it — no foreign key in this
     * app points at a position. What it leaves behind is the gap: every remaining
     * row keeps the number it had, and the next add takes the list's COUNT as its
     * `position`, so a removal from the middle sets up a later collision. A bulk
     * replace is the only call that rewrites the sequence. Outside this app, a
     * cart line or order position built from this row still carries
     * `order_list_item_id` in its snapshot — a jsonb value, not a reference —
     * so it is simply left naming a row that is gone. The list's `updated_at` is
     * touched.
     *
     * @param string $listId
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemsDelete(string $listId, string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{list_id}/items/{id}'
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
     * One saved line by its own id, in exactly the shape the collection returns
     * — there is nothing here the collection does not already give you, so this
     * is the read for a client that holds a position id and nothing else. The
     * list in the path is enforced rather than decorative: a position that
     * belongs to a different list answers 404 rather than the row, which is what
     * stops an id lifting a position out of a list the caller may not read. An
     * unknown or unreadable list is a 404 before the position is looked at.
     *
     * @param string $listId
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemsGet(string $listId, string $id): array
    {
        $apiPath = str_replace(
            ['{list_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{list_id}/items/{id}'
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
     * A partial update: omitted fields keep the value they have, and an explicit
     * null is the only way to clear one. `quantity` is re-checked (> 0), and
     * where `reject_unknown_articles` is on the article is checked only when the
     * change names another one — a new `sku` or `product_id` — against the
     * row as it will stand. A change that keeps the article (a quantity, a note)
     * passes even when the catalogue no longer knows it, so a discontinued line
     * can still be corrected; the create, the replace and an import check every
     * position they write. `position` is set, not shifted: writing 3 puts this
     * row at 3 and moves nothing else, which is the other way two positions come
     * to share a number. The list's `updated_at` is touched.
     *
     * @param string $listId
     * @param string $id
     * @param string|\Revenexx\Omitted|null $categorySlug
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $customSku
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $image
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param ?int $position
     * @param ?mixed $positionTexts
     * @param float|\Revenexx\Omitted|null $price
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantity
     * @param string|\Revenexx\Omitted|null $sku
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $subcategorySlug
     * @param float|\Revenexx\Omitted|null $taxRate
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function orderlistsItemsUpdate(string $listId, string $id, string|\Revenexx\Omitted|null $categorySlug = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customSku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $image = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, mixed $positionTexts = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $price = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantity = null, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subcategorySlug = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $taxRate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orderlists/{list_id}/items/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($categorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['category_slug'] = $categorySlug;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($customSku !== \Revenexx\Omitted::Value) {
            $apiParams['custom_sku'] = $customSku;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($image !== \Revenexx\Omitted::Value) {
            $apiParams['image'] = $image;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($positionTexts !== \Revenexx\Omitted::Value) {
            $apiParams['position_texts'] = $positionTexts;
        }
        if ($price !== \Revenexx\Omitted::Value) {
            $apiParams['price'] = $price;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($subcategorySlug !== \Revenexx\Omitted::Value) {
            $apiParams['subcategory_slug'] = $subcategorySlug;
        }
        if ($taxRate !== \Revenexx\Omitted::Value) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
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
