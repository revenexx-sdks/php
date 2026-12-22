<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PriceCheckRequestLang;
use Revenexx\Enums\PriceEntryType;
use Revenexx\Enums\PriceListStatus;
use Revenexx\Enums\PriceListKind;
use Revenexx\Enums\PriceListTaxBasis;
use Revenexx\Enums\PriceListTrashed;
use Revenexx\Enums\PriceListCopyRequestParts;
use Revenexx\Enums\PriceEndingRule;
use Revenexx\Enums\PriceEntriesBulkMode;
use Revenexx\Enums\PricesVocabulariesGetName;

class Prices extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The answer to "what does this item cost this customer in this market, and
     * why?" for one item: the price, the list that won, its tier, the reason it
     * won, the line total, and every other list that would have priced the item
     * with the reason it lost. The resolution is exactly the one `POST
     * /prices/resolve` runs — same candidate lists, same groups, same tier
     * rule, same tie-break — so the answer matches what the shop quotes.
     *
     * Configuration, not a buyer route: it names lists a buyer must not learn
     * about. The market is the one `market` names, else the active market of the
     * request; a market other than the request's is read through its own
     * market-scoped view. Texts (`winning_list`, `tier`, `reason`, `why`,
     * `summary`) are German or English after `lang`, else the first
     * Accept-Language tag, else German; the `*_code` fields beside them are
     * stable. Segments are taken as stated in `segment_codes`, not looked up from
     * the organization.
     *
     * @param ?string $at
     * @param ?string $channelId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?PriceCheckRequestLang $lang
     * @param ?string $market
     * @param ?string $organizationId
     * @param ?string $productId
     * @param ?float $quantity
     * @param ?array $segmentCodes
     * @param ?string $sku
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesCheck(?string $at = null, ?string $channelId = null, ?string $contactId = null, ?string $currency = null, ?PriceCheckRequestLang $lang = null, ?string $market = null, ?string $organizationId = null, ?string $productId = null, ?float $quantity = null, ?array $segmentCodes = null, ?string $sku = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/check'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($at)) {
            $apiParams['at'] = $at;
        }
        if (!is_null($channelId)) {
            $apiParams['channel_id'] = $channelId;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($lang)) {
            $apiParams['lang'] = $lang;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if (!is_null($segmentCodes)) {
            $apiParams['segment_codes'] = $segmentCodes;
        }
        if (!is_null($sku)) {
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
     * The same add as `POST /prices/lists/{list_id}/entries`, with the list named
     * in the body instead of the path — the address the Cockpit writes a new
     * entry through, because a form knows the list as a field it filled in, not
     * as part of a route. Every rule of the nested add applies unchanged: the
     * product named for a SKU-only entry, the write rules, the trash check and
     * the `price_list.entries_changed` event.
     *
     * `price_list_id` is required and must name a list of this tenant; a list id
     * nobody has answers 404 rather than attaching a price to nothing. The
     * `unit_price` default of 0 warned about on the nested add applies here too.
     *
     * @param string $priceListId
     * @param string|\Revenexx\Omitted|null $description
     * @param float|\Revenexx\Omitted|null $discountPercent
     * @param array|\Revenexx\Omitted|null $metadata
     * @param float|\Revenexx\Omitted|null $priceQuantity
     * @param string|\Revenexx\Omitted|null $priceQuantityUnit
     * @param ?PriceEntryType $priceType
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantityMin
     * @param float|\Revenexx\Omitted|null $referencePrice
     * @param string|\Revenexx\Omitted|null $sku
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?float $unitPrice
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntryCreate(string $priceListId, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $discountPercent = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $priceQuantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $priceQuantityUnit = \Revenexx\Omitted::Value, ?PriceEntryType $priceType = null, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantityMin = null, float|\Revenexx\Omitted|null $referencePrice = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?float $unitPrice = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/entries'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($discountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['price_list_id'] = $priceListId;
        if ($priceQuantity !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity'] = $priceQuantity;
        }
        if ($priceQuantityUnit !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity_unit'] = $priceQuantityUnit;
        }
        if (!is_null($priceType)) {
            $apiParams['price_type'] = $priceType;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantityMin)) {
            $apiParams['quantity_min'] = $quantityMin;
        }
        if ($referencePrice !== \Revenexx\Omitted::Value) {
            $apiParams['reference_price'] = $referencePrice;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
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
     * A one-off, by-hand migration (RAD-387). An entry may name its item by SKU
     * alone, and such an entry shows no product in any list that labels it by
     * product. Since 3.4.0 an entry written through this app is linked when it is
     * written; this route links the entries written before that, across every
     * list of the tenant.
     *
     * It walks the entries that carry a SKU and no `product_id`, in id order, and
     * asks the products app (`products.batch`) which product carries each SKU —
     * an exact match. Caller-driven and chunked: one call works for about six
     * seconds and answers a `cursor`; send it back until `done` is true.
     *
     * `dry_run` defaults to TRUE, so a call that forgets it writes nothing and
     * answers what it would link. A real run (`dry_run: false`) writes each link
     * with a compare-and-set on `product_id is null`: an entry somebody linked in
     * the meantime keeps its link, and a second run links nothing twice. A SKU
     * the catalogue does not know is left as it is and named in
     * `unresolved_skus`; an entry of a list in the trash is counted under
     * `in_trash` and not written until the list is restored.
     *
     * A real run publishes one `price_list.entries_changed` (operation
     * `link_products`) per list it linked rungs of: a resolve by product id finds
     * those rungs from now on.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesMigrateProducts(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/entries/migrate-products'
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
     * The same delete as `DELETE /prices/lists/{list_id}/entries/{id}`, addressed
     * by the entry alone — the address the Cockpit removes an entry through.
     * What removing a tier does to the price a buyer sees is described there:
     * below the first remaining tier the first one applies, and an item whose
     * last tier goes falls through to the next list or comes back on request,
     * never €0.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntryDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/entries/{id}'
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
     * The same partial update as `PUT /prices/lists/{list_id}/entries/{id}`,
     * addressed by the entry alone — the address every Cockpit surface writes
     * an entry through, a single edited cell as much as the edit form, because a
     * surface writing one entry always knows its id and not always its list. Send
     * only what changes; `null` clears an optional field. An entry left without a
     * product names the catalogue product of its SKU, as on the nested update.
     *
     * An entry stays on its list: `price_list_id` may be echoed as stored and is
     * refused with 400 `entry_list_fixed` when it names another list, because the
     * amount is quoted in the list's currency and on its basis and a move would
     * reinterpret it.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $description
     * @param float|\Revenexx\Omitted|null $discountPercent
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $priceListId
     * @param float|\Revenexx\Omitted|null $priceQuantity
     * @param string|\Revenexx\Omitted|null $priceQuantityUnit
     * @param ?PriceEntryType $priceType
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantityMin
     * @param float|\Revenexx\Omitted|null $referencePrice
     * @param string|\Revenexx\Omitted|null $sku
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?float $unitPrice
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntryUpdate(string $id, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $discountPercent = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $priceListId = null, float|\Revenexx\Omitted|null $priceQuantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $priceQuantityUnit = \Revenexx\Omitted::Value, ?PriceEntryType $priceType = null, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantityMin = null, float|\Revenexx\Omitted|null $referencePrice = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?float $unitPrice = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/entries/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($discountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($priceListId)) {
            $apiParams['price_list_id'] = $priceListId;
        }
        if ($priceQuantity !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity'] = $priceQuantity;
        }
        if ($priceQuantityUnit !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity_unit'] = $priceQuantityUnit;
        }
        if (!is_null($priceType)) {
            $apiParams['price_type'] = $priceType;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantityMin)) {
            $apiParams['quantity_min'] = $quantityMin;
        }
        if ($referencePrice !== \Revenexx\Omitted::Value) {
            $apiParams['reference_price'] = $referencePrice;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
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
     * One page of the tenant's price list HEADERS — code, currency, tax basis,
     * status, priority, validity window, buyer scope and the default flag. Never
     * the prices themselves: those are a separate page per list (`GET
     * /prices/lists/{list_id}/entries`).
     *
     * Every filter is an EXACT match on a column, ANDed together; a query key
     * that is not a column is dropped in silence, which is why the answer echoes
     * `filter`. The scope, currency and status filters are the useful ones,
     * because between them they narrow the set to the candidates a resolve call
     * in a given currency for a given buyer can draw on at all.
     *
     * Market is deliberately not among them: a list is scoped to a market by an
     * assignment, not a column, and the `X-Revenexx-Market` header is what
     * narrows the set — this admin listing shows the tenant's lists whatever
     * their market.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $description
     * @param ?string $currency
     * @param ?PriceListStatus $status
     * @param ?PriceListKind $kind
     * @param ?int $priority
     * @param ?bool $isDefault
     * @param ?PriceListTaxBasis $taxBasis
     * @param ?bool $taxIncluded
     * @param ?bool $requiresAuth
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $segmentCode
     * @param ?string $channelId
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?PriceListTrashed $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsList(?string $id = null, ?string $code = null, ?string $name = null, ?string $description = null, ?string $currency = null, ?PriceListStatus $status = null, ?PriceListKind $kind = null, ?int $priority = null, ?bool $isDefault = null, ?PriceListTaxBasis $taxBasis = null, ?bool $taxIncluded = null, ?bool $requiresAuth = null, ?string $contactId = null, ?string $organizationId = null, ?string $segmentCode = null, ?string $channelId = null, ?string $validFrom = null, ?string $validUntil = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?PriceListTrashed $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/lists'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($priority)) {
            Client::appendQuery($apiQuery, 'priority', $priority, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($taxBasis)) {
            Client::appendQuery($apiQuery, 'tax_basis', $taxBasis, 'form', true, false);
        }
        if (!is_null($taxIncluded)) {
            Client::appendQuery($apiQuery, 'tax_included', $taxIncluded, 'form', true, false);
        }
        if (!is_null($requiresAuth)) {
            Client::appendQuery($apiQuery, 'requires_auth', $requiresAuth, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($segmentCode)) {
            Client::appendQuery($apiQuery, 'segment_code', $segmentCode, 'form', true, false);
        }
        if (!is_null($channelId)) {
            Client::appendQuery($apiQuery, 'channel_id', $channelId, 'form', true, false);
        }
        if (!is_null($validFrom)) {
            Client::appendQuery($apiQuery, 'valid_from', $validFrom, 'form', true, false);
        }
        if (!is_null($validUntil)) {
            Client::appendQuery($apiQuery, 'valid_until', $validUntil, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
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
     * Opens an empty book, and states in one row the four things that decide
     * whether it will ever price anything: its currency, its priority within a
     * specificity group, its validity window, and its buyer scope (contact,
     * organization or channel — leave all three empty for a list open to
     * everyone).
     *
     * `code` and `name` are the only fields required — they are the two columns
     * with no default — and `code` is unique per tenant, so a code already in
     * use is a 409 rather than an overwrite of prices somebody is selling on.
     *
     * Everything else has a default, and two of them are worth choosing rather
     * than accepting. `currency` defaults to EUR and is the currency of every
     * amount in the list, since entries carry none; a resolve call only considers
     * lists in the currency it is asked about, and nothing is ever converted.
     * `tax_basis` defaults to NOTHING, which means the amounts inherit the
     * tenant's `tax_inclusive_default` — state net or gross here and the answer
     * stops depending on a tenant setting somebody may change later.
     *
     * `is_default: true` is taken only while no list of the tenant carries the
     * flag — the first list, the seed. Once a default exists the create is
     * refused with 409 `default_exists`: create the list without the flag, then
     * move it with `POST /prices/lists/{list_id}/make-default`, which demotes the
     * incumbent in the same call. That is what keeps the flag on exactly one
     * list.
     *
     * A new list prices nothing at all until it has entries, so it is inert until
     * you add them — which makes it safe to create one ahead of the prices that
     * will fill it.
     *
     * @param string $code
     * @param string $name
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param ?bool $isDefault
     * @param ?PriceListKind $kind
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?int $priority
     * @param ?bool $requiresAuth
     * @param string|\Revenexx\Omitted|null $segmentCode
     * @param ?PriceListStatus $status
     * @param PriceListTaxBasis|\Revenexx\Omitted|null $taxBasis
     * @param ?bool $taxIncluded
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsCreate(string $code, string $name, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?bool $isDefault = null, ?PriceListKind $kind = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?int $priority = null, ?bool $requiresAuth = null, string|\Revenexx\Omitted|null $segmentCode = \Revenexx\Omitted::Value, ?PriceListStatus $status = null, PriceListTaxBasis|\Revenexx\Omitted|null $taxBasis = \Revenexx\Omitted::Value, ?bool $taxIncluded = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/lists'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        $apiParams['code'] = $code;
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if (!is_null($requiresAuth)) {
            $apiParams['requires_auth'] = $requiresAuth;
        }
        if ($segmentCode !== \Revenexx\Omitted::Value) {
            $apiParams['segment_code'] = $segmentCode;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($taxBasis !== \Revenexx\Omitted::Value) {
            $apiParams['tax_basis'] = $taxBasis;
        }
        if (!is_null($taxIncluded)) {
            $apiParams['tax_included'] = $taxIncluded;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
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
     * Gives a tenant the one open list every tenant needs, so nothing has to
     * exist before the first price can be written. Almost nobody calls it: the
     * app runs it by itself on `app.installed`, and the route is the manual
     * re-run — for a tenant installed before that hook existed, or one whose
     * standard list was deleted. Because it is idempotent it is also safe to call
     * from a provisioning script that cannot know which of the two is the case.
     *
     * What it writes comes from settings, not from constants: the code is the
     * tenant's `default_price_list_code`, the currency its `default_currency`,
     * and the seeded list STATES its tax basis from `tax_inclusive_default`
     * instead of inheriting it, because the one list every tenant gets should not
     * be the ambiguous one.
     *
     * Idempotent twice over — by that code, and by the existence of ANY default
     * list. So calling it repeatedly is free, changing `default_price_list_code`
     * later never produces a second list, and a tenant that has made some other
     * list the default is left exactly as it is (the answer names that list under
     * `existing`). It writes nothing else: it never demotes, never touches
     * entries, and never repairs a list that is already there.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/lists/defaults'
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
     * Empties the trash: each list in it is deleted for good on its own, exactly
     * as a second delete would, and a list something still needs stays with its
     * reason. The answer lists both halves, so a partial success is visible.
     * Nothing is recoverable afterwards.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsEmptyTrash(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/lists/trash/empty'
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
     * The first delete moves the list to the TRASH: it keeps its entries, prices
     * nothing from the next resolve call on, is left out of the list read,
     * refuses every write, and keeps its code reserved. The answer counts the
     * entries that stay with it under `warnings`. Only the default list is
     * refused (409 `default_price_list`) — every fallback price comes from it,
     * so make another list the default first.
     *
     * A delete of a list that is already in the trash deletes it for good. Only
     * then do its entries go — `price_entries.price_list_id` cascades — and
     * only then does `price_list.deleted` fire. Carts, quotes and orders carry
     * the resolved price as a snapshot and no list id, so nothing elsewhere
     * blocks it. The daily purge does the same after the tenant's trash
     * retention.
     *
     * This is still not the way to take a list out of circulation for a while:
     * `status: "inactive"` does that and keeps the list editable. The trash is
     * for a list that should go; `POST /prices/lists/{id}/restore` is the way
     * back while it is there.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{id}'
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
     * The list HEADER, never its prices: currency, tax basis, buyer scope,
     * priority, validity window and the default flag — the settings that decide
     * WHETHER this list prices a given buyer, before any amount is looked at. Its
     * entries are a separate page (`GET /prices/lists/{list_id}/entries`),
     * because a price book runs to thousands of rows and no read of a list should
     * carry them. This is the admin view and it reads the base table rather than
     * the market-scoped one the resolve call uses, so a list that is invisible in
     * the active market is still returned here.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{id}'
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
     * A partial update: send only what changes, omitted fields keep their value,
     * and a payload with no updatable column at all is refused rather than
     * answered with an unchanged row. There is no draft and no publish step —
     * the next resolve call reads what this one wrote.
     *
     * Three edits do more than their field names suggest. `currency` is the
     * currency of every amount in the list, and entries carry none of their own,
     * so once the list holds a non-zero amount a change to another currency is
     * refused with 409 `currency_immutable`, naming the list and the currency it
     * stays in — nothing converts, and a re-denomination would silently
     * re-price the whole book. `status: "inactive"` takes the list out of every
     * quote immediately while keeping its prices — the reversible way to stop
     * selling on a list, and the one to reach for instead of deleting it. `code`
     * is the handle imports and integrations address the list by, and a code
     * another list already holds is a 409.
     *
     * `is_default` may be restated as it stands, never changed: a change that
     * sets or clears it is refused with 400 `default_via_make_default`. `POST
     * /prices/lists/{list_id}/make-default` moves the flag and demotes in the
     * same call. On every write rule a change is checked only where a value
     * changes, so a list stored before a rule existed can be saved back as it is.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $channelId
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param ?bool $isDefault
     * @param ?PriceListKind $kind
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?int $priority
     * @param ?bool $requiresAuth
     * @param string|\Revenexx\Omitted|null $segmentCode
     * @param ?PriceListStatus $status
     * @param PriceListTaxBasis|\Revenexx\Omitted|null $taxBasis
     * @param ?bool $taxIncluded
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsUpdate(string $id, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, ?string $code = null, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?bool $isDefault = null, ?PriceListKind $kind = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?int $priority = null, ?bool $requiresAuth = null, string|\Revenexx\Omitted|null $segmentCode = \Revenexx\Omitted::Value, ?PriceListStatus $status = null, PriceListTaxBasis|\Revenexx\Omitted|null $taxBasis = \Revenexx\Omitted::Value, ?bool $taxIncluded = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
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
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if (!is_null($requiresAuth)) {
            $apiParams['requires_auth'] = $requiresAuth;
        }
        if ($segmentCode !== \Revenexx\Omitted::Value) {
            $apiParams['segment_code'] = $segmentCode;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($taxBasis !== \Revenexx\Omitted::Value) {
            $apiParams['tax_basis'] = $taxBasis;
        }
        if (!is_null($taxIncluded)) {
            $apiParams['tax_included'] = $taxIncluded;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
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
     * A new price list from this one (PE-1053, „Kopie anlegen“). It keeps
     * every setting of the source — name, labels, currency, tax basis, buyer
     * scope, priority, validity — starts `inactive` and never as the default,
     * and takes the source's entries when `parts` names `prices`. Sync columns
     * (`external_id`, `external_refs`, `source_*`) stay behind: the copy is
     * nobody's import. The market assignment lives in the platform's scope
     * registry, not on the row, so the copy starts global. A failure after the
     * new list was written deletes it again, entries included.
     *
     * @param string $id
     * @param string $code
     * @param ?array $parts
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsCopy(string $id, string $code, ?array $parts = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{id}/copy'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if (!is_null($parts)) {
            $apiParams['parts'] = $parts;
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
     * Brings a list in the trash back as it was, entries included: from the next
     * resolve call it prices again. Everything trashed in the same action comes
     * back with it. Takes the same right as deleting. A list that is not in the
     * trash answers 409 `not_in_trash`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsRestore(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{id}/restore'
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
     * The prices inside one list, a page at a time. An entry is a rung rather
     * than "the price of a product": it carries a quantity threshold, an amount
     * and a unit, its own validity window, and — where the answer is
     * deliberately no number at all — an `on_request` marker instead of one. So
     * this page is where the quantity tiers, the promo windows and the "ask us"
     * markers of a book are read.
     *
     * The ladder of one item is the set of entries sharing an identity, so
     * `?product_id=…` (or `?sku=…`) is how a caller reads the Staffel a
     * resolve answer was built from, and `?price_type=on_request` is how the
     * markers are audited. The response also carries `page` and `filter` like
     * every other list, and an unknown list_id answers 404 instead of an empty
     * page.
     *
     * @param string $listId
     * @param ?string $id
     * @param ?string $productId
     * @param ?string $sku
     * @param ?PriceEntryType $priceType
     * @param ?float $quantityMin
     * @param ?float $unitPrice
     * @param ?string $unit
     * @param ?float $priceQuantity
     * @param ?string $priceQuantityUnit
     * @param ?float $referencePrice
     * @param ?float $discountPercent
     * @param ?string $description
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesList(string $listId, ?string $id = null, ?string $productId = null, ?string $sku = null, ?PriceEntryType $priceType = null, ?float $quantityMin = null, ?float $unitPrice = null, ?string $unit = null, ?float $priceQuantity = null, ?string $priceQuantityUnit = null, ?float $referencePrice = null, ?float $discountPercent = null, ?string $description = null, ?string $validFrom = null, ?string $validUntil = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/entries'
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
        if (!is_null($priceType)) {
            Client::appendQuery($apiQuery, 'price_type', $priceType, 'form', true, false);
        }
        if (!is_null($quantityMin)) {
            Client::appendQuery($apiQuery, 'quantity_min', $quantityMin, 'form', true, false);
        }
        if (!is_null($unitPrice)) {
            Client::appendQuery($apiQuery, 'unit_price', $unitPrice, 'form', true, false);
        }
        if (!is_null($unit)) {
            Client::appendQuery($apiQuery, 'unit', $unit, 'form', true, false);
        }
        if (!is_null($priceQuantity)) {
            Client::appendQuery($apiQuery, 'price_quantity', $priceQuantity, 'form', true, false);
        }
        if (!is_null($priceQuantityUnit)) {
            Client::appendQuery($apiQuery, 'price_quantity_unit', $priceQuantityUnit, 'form', true, false);
        }
        if (!is_null($referencePrice)) {
            Client::appendQuery($apiQuery, 'reference_price', $referencePrice, 'form', true, false);
        }
        if (!is_null($discountPercent)) {
            Client::appendQuery($apiQuery, 'discount_percent', $discountPercent, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($validFrom)) {
            Client::appendQuery($apiQuery, 'valid_from', $validFrom, 'form', true, false);
        }
        if (!is_null($validUntil)) {
            Client::appendQuery($apiQuery, 'valid_until', $validUntil, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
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
     * Adds ONE rung to one item's quantity ladder in this list. The only thing an
     * entry must have is an identity — `product_id` or `sku`, which the row
     * CHECK enforces; everything else defaults, and one of those defaults
     * deserves a warning.
     *
     * `unit_price` defaults to **0**. That is the one door through which a zero
     * price enters an app whose whole doctrine is that a missing price is
     * `on_request` and never €0: a create that forgets the amount publishes a
     * free item, and the storefront shows 0.00 instead of "price on request".
     * Send the amount, or send `price_type: "on_request"` where there genuinely
     * is none. The amount is per ONE unit of `unit`, in the LIST's currency
     * (entries carry none) and on the LIST's tax basis, as a decimal in major
     * units — 19.90, never 1990.
     *
     * Nothing enforces one rung per (item, quantity) on this route: create the
     * same `quantity_min` twice and both rows come back in the resolved `tiers`,
     * with the last of them setting the price — an ambiguous ladder no error
     * ever mentions (a replace or an import refuses such a payload as
     * `duplicate_tier`). `quantity_min` defaults to 1 and `price_type` to
     * `standard`.
     *
     * This route is for a rung at a time. A whole ladder in one call is `POST
     * …/entries/ladder`, an import is `POST …/entries/bulk`, and a complete
     * rewrite of the book is `PUT …/entries`. An unknown `list_id` answers 404
     * rather than attaching a price to nothing.
     *
     * @param string $listId
     * @param string|\Revenexx\Omitted|null $description
     * @param float|\Revenexx\Omitted|null $discountPercent
     * @param array|\Revenexx\Omitted|null $metadata
     * @param float|\Revenexx\Omitted|null $priceQuantity
     * @param string|\Revenexx\Omitted|null $priceQuantityUnit
     * @param ?PriceEntryType $priceType
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantityMin
     * @param float|\Revenexx\Omitted|null $referencePrice
     * @param string|\Revenexx\Omitted|null $sku
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?float $unitPrice
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesCreate(string $listId, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $discountPercent = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $priceQuantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $priceQuantityUnit = \Revenexx\Omitted::Value, ?PriceEntryType $priceType = null, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantityMin = null, float|\Revenexx\Omitted|null $referencePrice = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?float $unitPrice = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/entries'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($discountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($priceQuantity !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity'] = $priceQuantity;
        }
        if ($priceQuantityUnit !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity_unit'] = $priceQuantityUnit;
        }
        if (!is_null($priceType)) {
            $apiParams['price_type'] = $priceType;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantityMin)) {
            $apiParams['quantity_min'] = $quantityMin;
        }
        if ($referencePrice !== \Revenexx\Omitted::Value) {
            $apiParams['reference_price'] = $referencePrice;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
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
     * Set semantics over the WHOLE list, not over one item: every entry of the
     * list is deleted and the payload becomes the complete new book. It exists
     * for the two callers that genuinely hold the whole book in hand — the
     * Cockpit's table editor, whose save is this call, and a small import.
     * `entries: []` is a legal payload and empties the list — the items it
     * priced then resolve from the next candidate list, or come back
     * `on_request`.
     *
     * Two consequences of "insert, then delete". Every row is inserted fresh, so
     * all entry ids change and anything holding one is stale afterwards. And it
     * is not a transaction: the new rows go out in bulk first and the old ones
     * are removed after, so a write the store refuses leaves the list as it was,
     * and a failure between the two leaves both sets — repeat the call. The
     * whole payload is normalized and validated BEFORE the first write — a
     * malformed row is a 400 with the list untouched.
     *
     * For a book of any size, or for adding to one you want to keep, use `POST
     * …/entries/bulk`: it upserts in chunks and never wipes.
     *
     * @param string $listId
     * @param array $entries
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesReplace(string $listId, array $entries, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/entries'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['entries'] = $entries;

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
     * Moves every priced entry of the list at once, in whichever of the two ways
     * a merchant thinks about a price change: `percent` for a relative one (5
     * raises everything by 5 %) or `amount` for a flat one added to every unit
     * price. One or the other, never both, and `sku_prefix` narrows the change to
     * part of the book. On-request entries are never touched, because a
     * percentage of "ask us" is not a number.
     *
     * The other half of a bulk change is what the arithmetic leaves behind: a 7 %
     * increase turns 19.90 into 21.293, which no merchant prints. Results are
     * therefore rounded to the tenant's price_precision/rounding_mode and then
     * snapped to a declared merchant price ending — x.99, x.95, a whole number
     * — either the one this call names or the tenant's `bulk_adjust_rounding`.
     * dry_run answers the same preview and writes nothing, which is what the
     * Cockpit dialog shows before it commits.
     *
     * @param string $listId
     * @param float|\Revenexx\Omitted|null $amount
     * @param bool|\Revenexx\Omitted|null $dryRun
     * @param float|\Revenexx\Omitted|null $percent
     * @param PriceEndingRule|\Revenexx\Omitted|null $rounding
     * @param string|\Revenexx\Omitted|null $skuPrefix
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesAdjust(string $listId, float|\Revenexx\Omitted|null $amount = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $dryRun = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $percent = \Revenexx\Omitted::Value, PriceEndingRule|\Revenexx\Omitted|null $rounding = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $skuPrefix = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/entries/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($amount !== \Revenexx\Omitted::Value) {
            $apiParams['amount'] = $amount;
        }
        if ($dryRun !== \Revenexx\Omitted::Value) {
            $apiParams['dry_run'] = $dryRun;
        }
        if ($percent !== \Revenexx\Omitted::Value) {
            $apiParams['percent'] = $percent;
        }
        if ($rounding !== \Revenexx\Omitted::Value) {
            $apiParams['rounding'] = $rounding;
        }
        if ($skuPrefix !== \Revenexx\Omitted::Value) {
            $apiParams['sku_prefix'] = $skuPrefix;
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
     * Adds entries to a list without wiping it, and UPSERTS rather than inserts:
     * a row naming a rung the list already has (same product_id/sku AND
     * quantity_min) updates that rung, so re-running an import corrects prices
     * instead of duplicating the ladder. `mode: 'append'` keeps the old
     * insert-everything behaviour. Inserts go out as one PostgREST bulk write per
     * 1000 rows.
     *
     * This is the route for a large price book, and a large book arrives in
     * chunks: a call carries at most 5000 entries and a longer payload is refused
     * with 400 rather than truncated, so an importer of 200 000 prices sends
     * forty calls. Because the upsert is keyed on the rung rather than on a row
     * id, the chunks may be re-sent and re-ordered freely — a chunk that lands
     * twice writes the same prices twice.
     *
     * @param string $listId
     * @param array $entries
     * @param PriceEntriesBulkMode|\Revenexx\Omitted|null $mode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesBulk(string $listId, array $entries, PriceEntriesBulkMode|\Revenexx\Omitted|null $mode = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/entries/bulk'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['entries'] = $entries;
        if ($mode !== \Revenexx\Omitted::Value) {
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
     * Writes a whole quantity-tier ladder (Staffelpreise) for ONE item in one
     * call, instead of typing a rung at a time. Tiers are a flat quantity_min
     * column on purpose — the ladder IS the set of entries sharing an identity,
     * and resolve returns it sorted as one array. What was missing was the
     * gesture: "19.90 from 1, 5 % off per tier at 10 and 50". Prices are rounded
     * and snapped exactly as a bulk adjust is.
     *
     * @param string $listId
     * @param float $basePrice
     * @param float|\Revenexx\Omitted|null $discountPercent
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?mixed $quantities
     * @param bool|\Revenexx\Omitted|null $replace
     * @param PriceEndingRule|\Revenexx\Omitted|null $rounding
     * @param string|\Revenexx\Omitted|null $sku
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesLadder(string $listId, float $basePrice, float|\Revenexx\Omitted|null $discountPercent = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, mixed $quantities = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $replace = \Revenexx\Omitted::Value, PriceEndingRule|\Revenexx\Omitted|null $rounding = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/entries/ladder'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['base_price'] = $basePrice;
        if ($discountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if ($quantities !== \Revenexx\Omitted::Value) {
            $apiParams['quantities'] = $quantities;
        }
        if ($replace !== \Revenexx\Omitted::Value) {
            $apiParams['replace'] = $replace;
        }
        if ($rounding !== \Revenexx\Omitted::Value) {
            $apiParams['rounding'] = $rounding;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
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
     * Removes ONE rung. The item keeps its other rungs and stays priced — which
     * is exactly what makes the lowest rung the dangerous one to delete.
     *
     * Below the first threshold the FIRST rung's price applies (a minimum
     * quantity belongs to the catalog, not to the price ladder). So deleting the
     * "from 1" rung of a 1/10/50 ladder does not make single units unpriced: it
     * sells them at the 10-up volume price, silently, from the next resolve call
     * onwards. Nothing in the answer marks that the ladder no longer starts where
     * it used to.
     *
     * Delete an item's LAST rung and this list stops pricing it altogether: the
     * item falls through to the next candidate list, or comes back `on_request`
     * — never €0. To retire a price without losing it, set the rung's
     * `price_type` to `on_request` instead, or deactivate the list. An entry
     * belonging to another list answers 404 rather than being deleted through the
     * wrong parent.
     *
     * @param string $listId
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesDelete(string $listId, string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{list_id}/entries/{id}'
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
     * One rung of one ladder, exactly as stored — nothing is rounded, converted
     * or taxed on the way out. `unit_price` is the price of `price_quantity`
     * units of `unit` (of ONE where it is null), in the LIST's currency and on
     * the LIST's tax basis; the entry itself carries neither, which is why a rung
     * read on its own is not yet a price you can show a buyer. `POST
     * /prices/resolve` is what turns it into one: it picks the rung that applies
     * to a quantity, names the basis, and adds the net/gross pair and the tax
     * rate. The id is checked against the list in the path, so an entry belonging
     * to another list answers 404 rather than being read through the wrong
     * parent.
     *
     * @param string $listId
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesGet(string $listId, string $id): array
    {
        $apiPath = str_replace(
            ['{list_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{list_id}/entries/{id}'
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
     * A partial update of one rung: send only what changes, a payload with no
     * updatable column at all is refused, and the next resolve call reads what
     * this one wrote.
     *
     * Two edits reach further than the field they touch. Moving `quantity_min`
     * moves the rung within the ladder and may land on a threshold the item
     * already has — nothing stops it, and both rows then sit in the resolved
     * `tiers`. Setting `price_type: "on_request"` on ONE rung takes the WHOLE
     * item off price in this list: resolution stops there and answers "price on
     * request" even though the other rungs still carry amounts, and even where a
     * less specific list would have priced it. That is the intended way to say
     * "ask us" for an item, and a surprise if you meant to retire a single tier.
     *
     * What this route cannot change is what the amount MEANS: currency and tax
     * basis belong to the list, so re-denominating or switching net/gross is a
     * list edit, not an entry edit. An entry of another list answers 404.
     *
     * @param string $listId
     * @param string $id
     * @param string|\Revenexx\Omitted|null $description
     * @param float|\Revenexx\Omitted|null $discountPercent
     * @param array|\Revenexx\Omitted|null $metadata
     * @param float|\Revenexx\Omitted|null $priceQuantity
     * @param string|\Revenexx\Omitted|null $priceQuantityUnit
     * @param ?PriceEntryType $priceType
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?float $quantityMin
     * @param float|\Revenexx\Omitted|null $referencePrice
     * @param string|\Revenexx\Omitted|null $sku
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?float $unitPrice
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesEntriesUpdate(string $listId, string $id, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $discountPercent = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $priceQuantity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $priceQuantityUnit = \Revenexx\Omitted::Value, ?PriceEntryType $priceType = null, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?float $quantityMin = null, float|\Revenexx\Omitted|null $referencePrice = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?float $unitPrice = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/prices/lists/{list_id}/entries/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($discountPercent !== \Revenexx\Omitted::Value) {
            $apiParams['discount_percent'] = $discountPercent;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($priceQuantity !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity'] = $priceQuantity;
        }
        if ($priceQuantityUnit !== \Revenexx\Omitted::Value) {
            $apiParams['price_quantity_unit'] = $priceQuantityUnit;
        }
        if (!is_null($priceType)) {
            $apiParams['price_type'] = $priceType;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($quantityMin)) {
            $apiParams['quantity_min'] = $quantityMin;
        }
        if ($referencePrice !== \Revenexx\Omitted::Value) {
            $apiParams['reference_price'] = $referencePrice;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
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
     * Promotes this list AND demotes whoever held the flag, in one call. The flag
     * is a single answer, not a per-row opinion: resolution uses it as the last
     * tie-break, so two defaults leave the winner to row order and none leaves a
     * tie unsettled. Promote-then-demote as two PATCHes from a client produces
     * exactly those two states whenever the second call does not land.
     *
     * The write is as small as the change: exactly one write per row whose flag
     * was wrong, and none at all for the rows that were already right. A tenant
     * already in this state is therefore not written to, which is what makes
     * repeating the call free. The answer is this list as it now stands plus the
     * codes it demoted — empty when it already held the flag.
     *
     * @param string $listId
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesListsMakeDefault(string $listId, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{list_id}'],
            [\rawurlencode(Client::simpleValue($listId, false, false))],
            '/v1/prices/lists/{list_id}/make-default'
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
     * The live price call. Everything else in this app configures prices; this is
     * the one route that ANSWERS them, and a storefront reaches it on every
     * listing, every product page and every cart. Send up to 200 items and the
     * buyer context they are for — contact, organization, market and channel
     * — and get back, per item, the unit price this buyer pays, the net/gross
     * pair, the tax rate, the list that decided it and that item's full quantity
     * ladder.
     *
     * Which price wins when several match is the whole value of this app, and it
     * is not guessable from the field types. The order, in full:
     *
     * 1. **Candidates.** A list is a candidate when it is `active`, its currency
     * EQUALS the currency of the call (nothing is ever converted — a list in
     * another currency simply does not price the item), the instant `at` falls
     * inside its validity window, it is visible in the buyer’s market (the
     * `X-Revenexx-Market` header scopes the list view; lists assigned to no
     * market are global and always visible), and its buyer scope matches or is
     * open. A `requires_auth` list is dropped for a buyer with neither
     * `contact_id` nor `organization_id`.
     * 2. **Specificity decides first, and priority never overrules it.**
     * contact-scoped beats organization-scoped beats segment-scoped beats
     * channel-scoped beats open. An organization list at `priority: 0` therefore
     * wins over an open list at `priority: 100`.
     * 3. **Within one specificity level:** `priority` descending, then
     * non-default before default — the default list is deliberately last, so it
     * prices only what nothing else did.
     * 4. **A genuine tie** (same specificity, same priority, same default flag)
     * is settled by the tenant’s `price_list_priority_tiebreak` setting —
     * `lowest_price`, `highest_price`, `newest` or `code` — never by the order
     * the database happened to return rows in. The setting in force is echoed in
     * `basis.price_list_priority_tiebreak`.
     * 5. **The first list that prices the item wins, and the search stops there**
     * — even if a later, less specific list is cheaper. Its FULL tier ladder
     * comes back in `tiers`; the rung with the highest `quantity_min` at or below
     * the requested `quantity` sets `unit_price`, and below the first rung the
     * first rung applies.
     * 6. **An `on_request` entry stops the search too**, and inside a tie it
     * outranks every price: a list that says "ask us" for this buyer is
     * authoritative, and cannot be undercut by a list that happens to sort after
     * it.
     * 7. **Nothing found → `on_request`, never 0**, with a reason
     * (`not_priced`, `on_request_entry`, `unit_not_convertible`,
     * `anonymous_denied`, `no_identity`). A storefront shows "price on request";
     * it must never show €0.
     *
     * Amounts: `unit_price` is per ONE unit of the entry’s `unit` — a rung
     * stated per `price_quantity` units is divided by it and rounded to
     * `basis.price_precision` — in `currency`, as a decimal in MAJOR units
     * (19.90) — never minor units/cents — and on the basis `tax_basis` names.
     * `tax_basis` comes from the list’s own column, else from a legacy
     * `tax_included: true` on it, else from the tenant’s
     * `tax_inclusive_default`; `tax_basis_source` says which of the three. Read
     * `unit_price_net`/`unit_price_gross` where you need an unambiguous number.
     *
     * Whose prices: a request acting for a contact (the gateway resolved the
     * principal) is priced for THAT contact and its organization, taken from the
     * platform. The body may restate them; a `contact_id` or `organization_id`
     * naming anybody else is refused with 400 `buyer_mismatch`, and
     * `segment_codes` with 400 `segments_not_accepted`, because the platform does
     * not state segment membership yet. A call acting for no contact — the back
     * office, another app — states its buyer context in the body. The market
     * and the channel are the caller's to choose on either plane.
     *
     * Tax is never guessed. The market comes from the `X-Revenexx-Market` header
     * (a market CODE) or from `market_id` in the body; with several markets whose
     * rates differ and no signal, the answer is `tax.resolved: false`, `reason:
     * market_required` rather than another market’s VAT. `tax_rate: null` means
     * UNKNOWN, not 0 %.
     *
     * An item that cannot be priced never fails the call: it comes back
     * on_request with its reason, so one bad line in a cart does not cost the
     * other lines their prices.
     *
     * One last thing worth knowing before you build on it. This is the most
     * customised surface this app has in the field: pricing is where a tenant's
     * ERP usually has the last word, and a tenant whose prices are computed there
     * does not want this app's resolution order at all. So the route is
     * deliberately shaped to be REPLACED — one required field, no rejection of
     * an item the caller got wrong, an answer that stands on its own — and it
     * is designed to be swapped 1:1 for a custom app through the gateway's
     * capability override. An ERP-priced tenant overrides `prices.resolve` alone:
     * the same path, the same request and the same response, answered by their
     * own service, while every configuration route here (lists, entries, ladders,
     * bulk changes, vocabularies) stays standard and keeps working. That is why
     * the contract below is smaller than the machinery behind it, and why it
     * changes reluctantly. A SALES USER (subject `sales_user`) needs
     * `revenexx.prices.read` (403 `permission_missing` without it) and prices for
     * one of the organizations in the scope the gateway states for that key,
     * named in `organization_id`, or with none for the prices anyone may see. An
     * organization outside the scope is answered 404 `organization_not_found` and
     * never priced; a sales user names no `contact_id` and no `segment_codes`
     * (400). A buyer is not asked for the key.
     *
     * @param array $items
     * @param string|\Revenexx\Omitted|null $at
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $marketId
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param array|\Revenexx\Omitted|null $segmentCodes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pricesResolve(array $items, string|\Revenexx\Omitted|null $at = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $marketId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $segmentCodes = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/resolve'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($at !== \Revenexx\Omitted::Value) {
            $apiParams['at'] = $at;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['items'] = $items;
        if ($marketId !== \Revenexx\Omitted::Value) {
            $apiParams['market_id'] = $marketId;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($segmentCodes !== \Revenexx\Omitted::Value) {
            $apiParams['segment_codes'] = $segmentCodes;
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
     * Discovery for the vocabulary routes: the enums this app enforces, each with
     * its name, its title and its description — and deliberately WITHOUT its
     * values, so a UI can cache this one small answer and then fetch only the
     * value sets it actually renders. Names: list-kinds, list-statuses,
     * price-types, tax-bases. Fetch one with GET /prices/vocabularies/{name}; a
     * client holding the qualified pair 'prices.<name>' builds that URL from the
     * pair alone.
     *
     * @throws RevenexxException
     * @return array
     */
    public function pricesVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/prices/vocabularies'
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
     * One vocabulary in full: every permitted value, each with the title and
     * description a human reads for it and the badge tone a UI colours it with
     * — enough to render a select or a status chip without keeping a private
     * copy of an enum this app enforces. The values are read out of the column's
     * CHECK constraint, so the served set IS the enforced set and the two cannot
     * drift — a value added to the constraint appears here even before anyone
     * labels it, titled from its own key. Values come back in constraint order,
     * which is the order a select should offer. 'closed' says the set is
     * exhaustive, so a value outside it is stale data rather than a missing
     * label. Answers 404 for an unknown name. Names: list-kinds, list-statuses,
     * price-types, tax-bases.
     *
     * @param PricesVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function pricesVocabulariesGet(PricesVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/prices/vocabularies/{name}'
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
