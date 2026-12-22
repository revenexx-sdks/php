<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ProductsTrashed;
use Revenexx\Enums\ProductsKind;
use Revenexx\Enums\ProductsListStatus;
use Revenexx\Enums\ProductsStatus;
use Revenexx\Enums\ProductsProductClassificationsListSource;
use Revenexx\Enums\ProductsProductClassificationsListCheckState;
use Revenexx\Enums\ProductClassificationsSource;
use Revenexx\Enums\ProductsTextMappingsListApplyState;
use Revenexx\Enums\ProductChannelsAssignRequestMode;
use Revenexx\Enums\ProductCopyRequestParts;

class Products extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The catalog itself. A product row carries only what every product has —
     * SKU, kind, family, enabled, tax class — and everything the tenant
     * modelled lives in the `attribute_values` jsonb document, keyed by attribute
     * CODE inside one of four scope buckets (common, per locale, per channel, per
     * channel and locale). `label` is a generated column, maintained by the
     * database so a grid of twenty thousand rows can sort and filter on a name
     * with no join. `kind` says where the row sits in the variant hierarchy: a
     * `model` carries what its variants share and is never sold itself.
     *
     * Every column of `products` is an exact-match query parameter, `order` sorts
     * by one column, and `limit`/`offset` page through `page.total`. A query key
     * that is NOT a column is dropped rather than refused, and the `filter`
     * object echoes the ones that were understood — that echo is the only way
     * to tell an unfiltered answer from an empty one. It reads rows exactly as
     * they are stored: no join is resolved, no jsonb value is unpacked.
     *
     * Records in the trash are left out: `trashed=only` reads the trash itself,
     * `trashed=include` both. Any other value of `trashed` is refused with 400.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?ProductsTrashed $trashed
     * @param ?string $id
     * @param ?string $sku
     * @param ?ProductsKind $kind
     * @param ?string $parentId
     * @param ?string $familyId
     * @param ?string $familyVariantId
     * @param ?string $manufacturerId
     * @param ?bool $enabled
     * @param ?ProductsListStatus $status
     * @param ?string $statusChangedAt
     * @param ?string $channelRelease
     * @param ?string $channels
     * @param ?string $taxClass
     * @param ?string $baseValues
     * @param ?string $attributeValues
     * @param ?string $label
     * @param ?string $quantifiedAssociations
     * @param ?string $completeness
     * @param ?bool $manufacturerGpsrComplete
     * @param ?string $thumbnail
     * @param ?bool $classificationPending
     * @param ?string $highlightAttributes
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @throws RevenexxException
     * @return array
     */
    public function productsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?ProductsTrashed $trashed = null, ?string $id = null, ?string $sku = null, ?ProductsKind $kind = null, ?string $parentId = null, ?string $familyId = null, ?string $familyVariantId = null, ?string $manufacturerId = null, ?bool $enabled = null, ?ProductsListStatus $status = null, ?string $statusChangedAt = null, ?string $channelRelease = null, ?string $channels = null, ?string $taxClass = null, ?string $baseValues = null, ?string $attributeValues = null, ?string $label = null, ?string $quantifiedAssociations = null, ?string $completeness = null, ?bool $manufacturerGpsrComplete = null, ?string $thumbnail = null, ?bool $classificationPending = null, ?string $highlightAttributes = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products'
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
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($sku)) {
            Client::appendQuery($apiQuery, 'sku', $sku, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($parentId)) {
            Client::appendQuery($apiQuery, 'parent_id', $parentId, 'form', true, false);
        }
        if (!is_null($familyId)) {
            Client::appendQuery($apiQuery, 'family_id', $familyId, 'form', true, false);
        }
        if (!is_null($familyVariantId)) {
            Client::appendQuery($apiQuery, 'family_variant_id', $familyVariantId, 'form', true, false);
        }
        if (!is_null($manufacturerId)) {
            Client::appendQuery($apiQuery, 'manufacturer_id', $manufacturerId, 'form', true, false);
        }
        if (!is_null($enabled)) {
            Client::appendQuery($apiQuery, 'enabled', $enabled, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($statusChangedAt)) {
            Client::appendQuery($apiQuery, 'status_changed_at', $statusChangedAt, 'form', true, false);
        }
        if (!is_null($channelRelease)) {
            Client::appendQuery($apiQuery, 'channel_release', $channelRelease, 'form', true, false);
        }
        if (!is_null($channels)) {
            Client::appendQuery($apiQuery, 'channels', $channels, 'form', true, false);
        }
        if (!is_null($taxClass)) {
            Client::appendQuery($apiQuery, 'tax_class', $taxClass, 'form', true, false);
        }
        if (!is_null($baseValues)) {
            Client::appendQuery($apiQuery, 'base_values', $baseValues, 'form', true, false);
        }
        if (!is_null($attributeValues)) {
            Client::appendQuery($apiQuery, 'attribute_values', $attributeValues, 'form', true, false);
        }
        if (!is_null($label)) {
            Client::appendQuery($apiQuery, 'label', $label, 'form', true, false);
        }
        if (!is_null($quantifiedAssociations)) {
            Client::appendQuery($apiQuery, 'quantified_associations', $quantifiedAssociations, 'form', true, false);
        }
        if (!is_null($completeness)) {
            Client::appendQuery($apiQuery, 'completeness', $completeness, 'form', true, false);
        }
        if (!is_null($manufacturerGpsrComplete)) {
            Client::appendQuery($apiQuery, 'manufacturer_gpsr_complete', $manufacturerGpsrComplete, 'form', true, false);
        }
        if (!is_null($thumbnail)) {
            Client::appendQuery($apiQuery, 'thumbnail', $thumbnail, 'form', true, false);
        }
        if (!is_null($classificationPending)) {
            Client::appendQuery($apiQuery, 'classification_pending', $classificationPending, 'form', true, false);
        }
        if (!is_null($highlightAttributes)) {
            Client::appendQuery($apiQuery, 'highlight_attributes', $highlightAttributes, 'form', true, false);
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
        if (!is_null($deletedAt)) {
            Client::appendQuery($apiQuery, 'deleted_at', $deletedAt, 'form', true, false);
        }
        if (!is_null($deletedBy)) {
            Client::appendQuery($apiQuery, 'deleted_by', $deletedBy, 'form', true, false);
        }
        if (!is_null($deletedById)) {
            Client::appendQuery($apiQuery, 'deleted_by_id', $deletedById, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
        }
        if (!is_null($purgeAt)) {
            Client::appendQuery($apiQuery, 'purge_at', $purgeAt, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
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
     * Creates one product and answers 201 with the stored row, including the id
     * and the timestamps the database filled in — a client never sends an id,
     * it reads one back and uses it in the path of every later call.
     *
     * The catalog itself. A product row carries only what every product has —
     * SKU, kind, family, enabled, tax class — and everything the tenant
     * modelled lives in the `attribute_values` jsonb document, keyed by attribute
     * CODE inside one of four scope buckets (common, per locale, per channel, per
     * channel and locale). `label` is a generated column, maintained by the
     * database so a grid of twenty thousand rows can sort and filter on a name
     * with no join. `kind` says where the row sits in the variant hierarchy: a
     * `model` carries what its variants share and is never sold itself.
     *
     * `sku` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `sku` answers
     * 409. This app owns the create: `enabled` defaults from the
     * `new_products_enabled_by_default` tenant setting rather than blindly to
     * true, so an import cannot publish twenty thousand unfinished products the
     * moment it lands, and a product that names no family gets the
     * `default_product_family` one. An explicit value in the body always wins
     * over both. It also takes three keys that are no column — `name`,
     * `category_id` and `copy_from` — for the two-step create, and stamps
     * `status_changed_at`.
     *
     * @param string $sku
     * @param ?mixed $attributeValues
     * @param ?mixed $baseValues
     * @param ?string $categoryId
     * @param ?mixed $channelRelease
     * @param ?array $channels
     * @param ?string $copyFrom
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param ?bool $enabled
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $familyId
     * @param string|\Revenexx\Omitted|null $familyVariantId
     * @param ?mixed $highlightAttributes
     * @param ?ProductsKind $kind
     * @param string|\Revenexx\Omitted|null $manufacturerId
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $parentId
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param ?mixed $quantifiedAssociations
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?ProductsStatus $status
     * @param string|\Revenexx\Omitted|null $taxClass
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCreate(string $sku, mixed $attributeValues = null, mixed $baseValues = null, ?string $categoryId = null, mixed $channelRelease = \Revenexx\Omitted::Value, ?array $channels = null, ?string $copyFrom = null, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, ?bool $enabled = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $familyId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $familyVariantId = \Revenexx\Omitted::Value, mixed $highlightAttributes = \Revenexx\Omitted::Value, ?ProductsKind $kind = null, string|\Revenexx\Omitted|null $manufacturerId = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, mixed $quantifiedAssociations = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?ProductsStatus $status = null, string|\Revenexx\Omitted|null $taxClass = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($attributeValues)) {
            $apiParams['attribute_values'] = $attributeValues;
        }
        if (!is_null($baseValues)) {
            $apiParams['base_values'] = $baseValues;
        }
        if (!is_null($categoryId)) {
            $apiParams['category_id'] = $categoryId;
        }
        if ($channelRelease !== \Revenexx\Omitted::Value) {
            $apiParams['channel_release'] = $channelRelease;
        }
        if (!is_null($channels)) {
            $apiParams['channels'] = $channels;
        }
        if (!is_null($copyFrom)) {
            $apiParams['copy_from'] = $copyFrom;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($familyId !== \Revenexx\Omitted::Value) {
            $apiParams['family_id'] = $familyId;
        }
        if ($familyVariantId !== \Revenexx\Omitted::Value) {
            $apiParams['family_variant_id'] = $familyVariantId;
        }
        if ($highlightAttributes !== \Revenexx\Omitted::Value) {
            $apiParams['highlight_attributes'] = $highlightAttributes;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($manufacturerId !== \Revenexx\Omitted::Value) {
            $apiParams['manufacturer_id'] = $manufacturerId;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($quantifiedAssociations !== \Revenexx\Omitted::Value) {
            $apiParams['quantified_associations'] = $quantifiedAssociations;
        }
        $apiParams['sku'] = $sku;
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($taxClass !== \Revenexx\Omitted::Value) {
            $apiParams['tax_class'] = $taxClass;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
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
     * Answers four fields — id, sku, tax_class and the resolved display name
     * — for a list of ids and/or SKUs in ONE call. It exists for the app on the
     * other side of a product reference: the prices app holds SKUs and needs a
     * tax class, a feed builder holds ids and needs names, and neither should
     * page through the catalog or fire a request per line. Ask by either
     * identifier or both; the two are unioned and a product named twice comes
     * back once. At most 500 of each per call; more is refused with 400 rather
     * than cut short.
     *
     * With `full: true` each item is the whole row instead — what `GET
     * /products/{id}` answers, every column and the complete `attribute_values`
     * document, with `label` still the resolved name. That mode is for a caller
     * that has to hand a product on and cannot know in advance which fields it
     * will need: punchout's hand-back writes whatever columns and attribute codes
     * a merchant's field mappings name, for every line of a cart, and needs them
     * in one read. Leave it off when four fields will do; the short shape is
     * unchanged by it.
     *
     * Either way it answers what it FOUND: an id or SKU that names nothing is
     * simply absent from `items` rather than an error, so compare the length of
     * what you sent with what came back if a miss matters. For a scannable list
     * use `GET /products/grid`.
     *
     * A SALES USER (a caller the Sales Portal or the Sales Companion asserts)
     * reads this holding `revenexx.products.read`, and is refused with 403
     * `missing_permission` without it. The free-text search is the search
     * service's (`POST /v1/search/query`), not a route of this app.
     *
     * @param ?bool $badges
     * @param ?bool $full
     * @param ?array $ids
     * @param ?array $skus
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBatch(?bool $badges = null, ?bool $full = null, ?array $ids = null, ?array $skus = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/batch'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($badges)) {
            $apiParams['badges'] = $badges;
        }
        if (!is_null($full)) {
            $apiParams['full'] = $full;
        }
        if (!is_null($ids)) {
            $apiParams['ids'] = $ids;
        }
        if (!is_null($skus)) {
            $apiParams['skus'] = $skus;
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
     * One read for the classifications app's overview page. Coverage: products in
     * total, with a classification, without one, and with a class the standard
     * does not know (`check_state: missing`); per standard the products and the
     * check states; the completeness average over every measured classification
     * and how many fall below `below`; the `top` classes by products with their
     * completeness. The work list: every value kept marked — free text in a
     * choice (`unresolved`, with its most frequent texts), the wrong kind
     * (`invalid` with its reason), a code outside the class (`outside_class`),
     * not verified (`unverified`) — per attribute, with how many values and
     * products and up to five product ids. Filter suggestions: for the five
     * classes with the most products, the classification attributes of that
     * standard whose value type can be filtered on (select, number, range,
     * boolean) that at least half of the class's products hold with at least two
     * distinct values (an `invalid` value does not count), up to eight per class,
     * best share first, with `is_filterable` as it stands. Nothing is switched
     * here: making an attribute filterable is `PUT /products/attributes/{id}`
     * with `{"is_filterable": true}`, on a person's click (E37). Products in the
     * trash do not count. The coverage and the completeness are counted by the
     * data store over every classification (a completeness without a numeric
     * ratio is not measured); the work list and the filter suggestions are drawn
     * from the values of up to 200 live products of each of the five most-used
     * classes, and `scanned.truncated` is true when that sample is smaller than
     * the classified products.
     *
     * @param ?float $below
     * @param ?int $top
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationSummary(?float $below = null, ?int $top = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/classification-summary'
        );

        $apiQuery = [];
        if (!is_null($below)) {
            Client::appendQuery($apiQuery, 'below', $below, 'form', true, false);
        }
        if (!is_null($top)) {
            Client::appendQuery($apiQuery, 'top', $top, 'form', true, false);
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
     * The one resolution path a product write takes, for up to 200 products at
     * once and WITHOUT writing a product — what a bulk import (baseline-io)
     * calls before it writes through its own channel. Each item names its
     * classifications and its values, by attribute code (`attributes`) or by the
     * feature as the import knows it (`features`: `{system, feature, value |
     * values, unit}`; ETIM's BMEcat id `EF000008EU570448` carries the unit).
     * Answered per item: the values to store under the attribute codes, whether
     * the product waits for the standards, each classification checked with its
     * release and completeness, and the report. An attribute missing for a
     * feature is created (unless `create_attributes` is false), and a feature the
     * class does not foresee is added to it as the merchant's own (unless
     * `create_own_features` is false). Nothing is refused for a value.
     *
     * @param array $items
     * @param ?string $correlationId
     * @param ?bool $createAttributes
     * @param ?bool $createOwnFeatures
     * @param ?string $language
     * @param ?array $languages
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationValuesResolve(array $items, ?string $correlationId = null, ?bool $createAttributes = null, ?bool $createOwnFeatures = null, ?string $language = null, ?array $languages = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/classification-values/resolve'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($correlationId)) {
            $apiParams['correlation_id'] = $correlationId;
        }
        if (!is_null($createAttributes)) {
            $apiParams['create_attributes'] = $createAttributes;
        }
        if (!is_null($createOwnFeatures)) {
            $apiParams['create_own_features'] = $createOwnFeatures;
        }
        $apiParams['items'] = $items;
        if (!is_null($language)) {
            $apiParams['language'] = $language;
        }
        if (!is_null($languages)) {
            $apiParams['languages'] = $languages;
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
     * Resolves again every product waiting for the classification standards
     * (`classification_pending`), a page at a time while the budget lasts: values
     * stored while the standards could not be reached are resolved,
     * classifications that could not be checked are checked. Caller-driven: send
     * the answered `cursor` back until `done`. Changes nothing, and says so,
     * while the classifications app is not installed (`installed: false`) or
     * cannot be reached (`standards_reachable: false`). The nightly
     * `settle-classification-values` schedule runs the same pass.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationValuesSettle(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/classification-values/settle'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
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
     * The list a merchant can actually scan, as opposed to `GET /products`, which
     * answers SKUs and a jsonb blob. Every row arrives already flattened: its
     * resolved display name and where that name came from, its family code, its
     * stored completeness, and the value of every attribute the catalog marks
     * `usable_in_grid` — no join, no second call. `q` is a case-insensitive
     * substring of the stored `label` column, which falls back to the SKU, so one
     * box finds a product by either. Soft-deleted products are excluded here,
     * unlike `GET /products`.
     *
     * It filters on `q`, `kind`, `enabled` and `family_id`, and on NOTHING ELSE
     * — a query parameter it does not accept is refused with 400 rather than
     * dropped. That matters because of `filters`: the array reports the
     * attributes marked `is_filterable`, which is what a filter bar should OFFER,
     * and it is not a query surface. Filtering on an attribute value is not
     * offered by this API at all — the values live inside a four-bucket jsonb
     * document and are read through a fallback chain, so it is a feature with a
     * design of its own rather than a parameter that was forgotten.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $q
     * @param ?ProductsKind $kind
     * @param ?bool $enabled
     * @param ?string $familyId
     * @throws RevenexxException
     * @return array
     */
    public function productsGrid(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $q = null, ?ProductsKind $kind = null, ?bool $enabled = null, ?string $familyId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/grid'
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
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($enabled)) {
            Client::appendQuery($apiQuery, 'enabled', $enabled, 'form', true, false);
        }
        if (!is_null($familyId)) {
            Client::appendQuery($apiQuery, 'family_id', $familyId, 'form', true, false);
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
     * Sets the own highlight list (`highlight_attributes`) of up to 200 products
     * per call, from their SKUs and the labels of the features a product page
     * shows first — what a supplier's file names. A file is sent in batches.
     * Each label maps to a product attribute whose German label equals it, case
     * and whitespace aside, and that the product holds a value for; `codes` name
     * attributes directly. The list keeps the row's order, each attribute once,
     * at most 20. A row whose labels and codes none map leaves the product's list
     * as it is and is counted skipped; a row naming no highlight is skipped too,
     * unless `clear_empty` is true: then the list is stored as null, so the
     * family's highlights apply. A product whose list is already so is not
     * written, so a repeat changes nothing. A write the store refuses is counted
     * with its SKU; the other writes and the report go on.
     *
     * When several attributes match a label, the first step that decides wins: 1
     * `class_feature`, a feature of the product's class (with the classifications
     * app and a classified product); 2 `family_order`, the attribute the
     * product's family lists, the one higher in its order; 3
     * `classification_first`, a classification attribute before an own one; 4
     * `majority`, the attribute `prefer` names for the label, else the one chosen
     * most often for it in the rest of the call; 5 `alphabetical`, the first
     * code. A label without an attribute or without a value is left out and
     * reported; nothing aborts the call. When the classifications app cannot be
     * read, step 1 is skipped and `class_features` says `unavailable`.
     *
     * `dry_run: true` answers the same report and writes nothing. Its `tally`
     * counts, per label, the attributes chosen without steps 4 and 5: summed over
     * a file's dry-run batches, the most chosen code per label is what `prefer`
     * sends with the writing calls, so the whole file's majority decides. The
     * field is no source-led one: a product an import leads is written too.
     *
     * @param array $rows
     * @param ?bool $clearEmpty
     * @param ?bool $dryRun
     * @param ?array $prefer
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsHighlightsAssign(array $rows, ?bool $clearEmpty = null, ?bool $dryRun = null, ?array $prefer = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/highlights/assign'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($clearEmpty)) {
            $apiParams['clear_empty'] = $clearEmpty;
        }
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        if (!is_null($prefer)) {
            $apiParams['prefer'] = $prefer;
        }
        $apiParams['rows'] = $rows;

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
     * What is this product CALLED? A product's name is an attribute rather than a
     * column, and which attribute it is, is per family — so no plain read can
     * answer it. This resolves up to 500 products at once, by id and/or SKU; more
     * than 500 of either is refused with 400 rather than cut short. It reads
     * families.label_attribute (falling back to the default_label_attribute
     * setting, then to the conventional `name`) and looks the value up through
     * the scoped attribute_values document — common, then locale_specific in
     * the label_locales order, then the channel buckets.
     *
     * With `channel`, that channel's own name wins: its channel_specific value,
     * then its channel_locale_specific values in the label_locales order, before
     * everything else. A product that carries no name of its own in the channel
     * resolves as without one. Without `channel` the answer is unchanged.
     *
     * It reports WHERE the name was found, which is the half that matters:
     * `source: "sku"` means the catalog holds no name for this product and the
     * SKU is standing in for one, so show it as a missing name rather than as a
     * name. Writes nothing, and answers only what it found.
     *
     * A SALES USER (a caller the Sales Portal or the Sales Companion asserts)
     * reads this holding `revenexx.products.read`, and is refused with 403
     * `missing_permission` without it. The free-text search is the search
     * service's (`POST /v1/search/query`), not a route of this app.
     *
     * @param ?string $channel
     * @param ?array $ids
     * @param ?array $skus
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsLabels(?string $channel = null, ?array $ids = null, ?array $skus = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/labels'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        if (!is_null($ids)) {
            $apiParams['ids'] = $ids;
        }
        if (!is_null($skus)) {
            $apiParams['skus'] = $skus;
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
     * One relation from one product to another, of a declared type: this drill's
     * accessories, this bundle's parts, this article's cross-sells. `quantity` is
     * the number in "this bundle contains 4 casters" and is meaningful only when
     * the association type carries `is_quantified`. This relational surface is
     * the one this app serves; the `products.quantified_associations` column is
     * an importer's blob that no route here reads or writes.
     *
     * Every column of `product_associations` is an exact-match query parameter,
     * `order` sorts by one column, and `limit`/`offset` page through
     * `page.total`. A query key that is NOT a column is dropped rather than
     * refused, and the `filter` object echoes the ones that were understood —
     * that echo is the only way to tell an unfiltered answer from an empty one.
     * It reads rows exactly as they are stored: no join is resolved, no jsonb
     * value is unpacked.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $productId
     * @param ?string $associationTypeId
     * @param ?string $targetProductId
     * @param ?float $quantity
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsProductAssociationsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $productId = null, ?string $associationTypeId = null, ?string $targetProductId = null, ?float $quantity = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_associations'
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
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($associationTypeId)) {
            Client::appendQuery($apiQuery, 'association_type_id', $associationTypeId, 'form', true, false);
        }
        if (!is_null($targetProductId)) {
            Client::appendQuery($apiQuery, 'target_product_id', $targetProductId, 'form', true, false);
        }
        if (!is_null($quantity)) {
            Client::appendQuery($apiQuery, 'quantity', $quantity, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * Creates one product association and answers 201 with the stored row,
     * including the id and the timestamps the database filled in — a client
     * never sends an id, it reads one back and uses it in the path of every later
     * call.
     *
     * One relation from one product to another, of a declared type: this drill's
     * accessories, this bundle's parts, this article's cross-sells. `quantity` is
     * the number in "this bundle contains 4 casters" and is meaningful only when
     * the association type carries `is_quantified`. This relational surface is
     * the one this app serves; the `products.quantified_associations` column is
     * an importer's blob that no route here reads or writes.
     *
     * `product_id`, `association_type_id`, `target_product_id` are the only
     * columns the database refuses the row without; everything else has a default
     * or is nullable. A second row with the same `product_id`,
     * `association_type_id`, `target_product_id` answers 409.
     *
     * @param string $associationTypeId
     * @param string $productId
     * @param string $targetProductId
     * @param ?int $position
     * @param float|\Revenexx\Omitted|null $quantity
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductAssociationsCreate(string $associationTypeId, string $productId, string $targetProductId, ?int $position = null, float|\Revenexx\Omitted|null $quantity = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_associations'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['association_type_id'] = $associationTypeId;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['product_id'] = $productId;
        if ($quantity !== \Revenexx\Omitted::Value) {
            $apiParams['quantity'] = $quantity;
        }
        $apiParams['target_product_id'] = $targetProductId;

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
     * Deletes one product association by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no product association of this tenant carries answers 404; there is
     * no 409, because every foreign key pointing at this entity resolves itself
     * on delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductAssociationsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_associations/{id}'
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
     * Reads one product association by its id — the whole row, every column, as
     * it is stored.
     *
     * One relation from one product to another, of a declared type: this drill's
     * accessories, this bundle's parts, this article's cross-sells. `quantity` is
     * the number in "this bundle contains 4 casters" and is meaningful only when
     * the association type carries `is_quantified`. This relational surface is
     * the one this app serves; the `products.quantified_associations` column is
     * an importer's blob that no route here reads or writes.
     *
     * An id no product association of this tenant carries answers 404, and so
     * does one belonging to another tenant: row-level security makes that row
     * invisible rather than forbidden. A malformed id answers 400 before the
     * route is reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsProductAssociationsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_associations/{id}'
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
     * Updates one product association by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * One relation from one product to another, of a declared type: this drill's
     * accessories, this bundle's parts, this article's cross-sells. `quantity` is
     * the number in "this bundle contains 4 casters" and is meaningful only when
     * the association type carries `is_quantified`. This relational surface is
     * the one this app serves; the `products.quantified_associations` column is
     * an importer's blob that no route here reads or writes.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `product_id`, `association_type_id`, `target_product_id` answers 409.
     *
     * @param string $id
     * @param ?string $associationTypeId
     * @param ?int $position
     * @param ?string $productId
     * @param float|\Revenexx\Omitted|null $quantity
     * @param ?string $targetProductId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductAssociationsUpdate(string $id, ?string $associationTypeId = null, ?int $position = null, ?string $productId = null, float|\Revenexx\Omitted|null $quantity = \Revenexx\Omitted::Value, ?string $targetProductId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_associations/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($associationTypeId)) {
            $apiParams['association_type_id'] = $associationTypeId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        if ($quantity !== \Revenexx\Omitted::Value) {
            $apiParams['quantity'] = $quantity;
        }
        if (!is_null($targetProductId)) {
            $apiParams['target_product_id'] = $targetProductId;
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
     * One classification of one product: a class of a standard (ETIM, ECLASS,
     * UNSPSC, GS1 GPC, the tenant's own) in a release. A product carries any
     * number of them — several standards side by side, next to its own
     * categories and attributes (RAD-574). Every write that changes the class
     * asks the classifications app and keeps the answer in `check_state` instead
     * of refusing; giving a product a class resolves the values it already holds
     * in that standard; `completeness` says how many of the class's features it
     * fills. The classification values themselves are attributes of type
     * `classification` in `attribute_values`.
     *
     * Every column of `product_classifications` is an exact-match query
     * parameter, `order` sorts by one column, and `limit`/`offset` page through
     * `page.total`. A query key that is NOT a column is dropped rather than
     * refused, and the `filter` object echoes the ones that were understood —
     * that echo is the only way to tell an unfiltered answer from an empty one.
     * It reads rows exactly as they are stored: no join is resolved, no jsonb
     * value is unpacked.
     *
     * The classifications of products in the trash are left out, and `page.total`
     * does not count them: a product in the trash keeps its classifications for a
     * restore, but acts nowhere. Read by its id, such a classification still
     * answers.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $productId
     * @param ?string $system
     * @param ?string $release
     * @param ?string $classCode
     * @param ?ProductsProductClassificationsListSource $source
     * @param ?ProductsProductClassificationsListCheckState $checkState
     * @param ?string $completeness
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsProductClassificationsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $productId = null, ?string $system = null, ?string $release = null, ?string $classCode = null, ?ProductsProductClassificationsListSource $source = null, ?ProductsProductClassificationsListCheckState $checkState = null, ?string $completeness = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_classifications'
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
        if (!is_null($productId)) {
            Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        }
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($release)) {
            Client::appendQuery($apiQuery, 'release', $release, 'form', true, false);
        }
        if (!is_null($classCode)) {
            Client::appendQuery($apiQuery, 'class_code', $classCode, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($checkState)) {
            Client::appendQuery($apiQuery, 'check_state', $checkState, 'form', true, false);
        }
        if (!is_null($completeness)) {
            Client::appendQuery($apiQuery, 'completeness', $completeness, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * Creates one product classification and answers 201 with the stored row,
     * including the id and the timestamps the database filled in — a client
     * never sends an id, it reads one back and uses it in the path of every later
     * call.
     *
     * One classification of one product: a class of a standard (ETIM, ECLASS,
     * UNSPSC, GS1 GPC, the tenant's own) in a release. A product carries any
     * number of them — several standards side by side, next to its own
     * categories and attributes (RAD-574). Every write that changes the class
     * asks the classifications app and keeps the answer in `check_state` instead
     * of refusing; giving a product a class resolves the values it already holds
     * in that standard; `completeness` says how many of the class's features it
     * fills. The classification values themselves are attributes of type
     * `classification` in `attribute_values`.
     *
     * `product_id`, `system`, `class_code` are the only columns the database
     * refuses the row without; everything else has a default or is nullable. A
     * second row with the same `product_id`, `system`, `release` answers 409.
     *
     * @param string $classCode
     * @param string $productId
     * @param string $system
     * @param ?int $position
     * @param ?string $release
     * @param ?ProductClassificationsSource $source
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductClassificationsCreate(string $classCode, string $productId, string $system, ?int $position = null, ?string $release = null, ?ProductClassificationsSource $source = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_classifications'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['class_code'] = $classCode;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['product_id'] = $productId;
        if (!is_null($release)) {
            $apiParams['release'] = $release;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        $apiParams['system'] = $system;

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
     * Deletes one product classification by id. It is a hard delete — the row
     * is gone, and the answer is a confirmation rather than a result to branch
     * on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no product classification of this tenant carries answers 404; there
     * is no 409, because every foreign key pointing at this entity resolves
     * itself on delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductClassificationsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_classifications/{id}'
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
     * Reads one product classification by its id — the whole row, every column,
     * as it is stored.
     *
     * One classification of one product: a class of a standard (ETIM, ECLASS,
     * UNSPSC, GS1 GPC, the tenant's own) in a release. A product carries any
     * number of them — several standards side by side, next to its own
     * categories and attributes (RAD-574). Every write that changes the class
     * asks the classifications app and keeps the answer in `check_state` instead
     * of refusing; giving a product a class resolves the values it already holds
     * in that standard; `completeness` says how many of the class's features it
     * fills. The classification values themselves are attributes of type
     * `classification` in `attribute_values`.
     *
     * An id no product classification of this tenant carries answers 404, and so
     * does one belonging to another tenant: row-level security makes that row
     * invisible rather than forbidden. A malformed id answers 400 before the
     * route is reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsProductClassificationsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_classifications/{id}'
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
     * Updates one product classification by id. A partial patch: the body names
     * only the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * One classification of one product: a class of a standard (ETIM, ECLASS,
     * UNSPSC, GS1 GPC, the tenant's own) in a release. A product carries any
     * number of them — several standards side by side, next to its own
     * categories and attributes (RAD-574). Every write that changes the class
     * asks the classifications app and keeps the answer in `check_state` instead
     * of refusing; giving a product a class resolves the values it already holds
     * in that standard; `completeness` says how many of the class's features it
     * fills. The classification values themselves are attributes of type
     * `classification` in `attribute_values`.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `product_id`, `system`, `release` answers 409.
     *
     * @param string $id
     * @param ?string $classCode
     * @param ?int $position
     * @param ?string $productId
     * @param ?string $release
     * @param ?ProductClassificationsSource $source
     * @param ?string $system
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductClassificationsUpdate(string $id, ?string $classCode = null, ?int $position = null, ?string $productId = null, ?string $release = null, ?ProductClassificationsSource $source = null, ?string $system = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_classifications/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($classCode)) {
            $apiParams['class_code'] = $classCode;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($release)) {
            $apiParams['release'] = $release;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($system)) {
            $apiParams['system'] = $system;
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
     * Releases, once per tenant, the products that were live before the release
     * status existed: every product that is `enabled`, still `draft`, and whose
     * status nobody has moved since (`status_changed_at` is empty) becomes
     * `released`. A product a merchant created or moved since carries a status
     * time and is left alone, as is every other status and every switched-off
     * product. Each release is an ordinary update, so the product's history keeps
     * an entry for it, with a note saying what it was.
     *
     * **Run by hand, never on its own.** Nothing calls this route but a person; a
     * deploy does not.
     *
     * **Dry run by default.** Without `"dry_run": false` nothing is written and
     * `would_release` counts what a real run would release among the products
     * this call walked.
     *
     * **Chunked and caller-driven**, like the manufacturer migration: a call
     * walks those products in id order for as long as the gateway budget allows,
     * and answers `done` and, while there is more, the `cursor` to send back.
     * Counts are per call. Idempotent: a product is released with a
     * compare-and-set on all three conditions, so one moved in the meantime is
     * skipped, and a second run finds nothing to release.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReleaseMigration(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/release-migration'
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
     * What this app needs once before it is ready, as the checklist the Cockpit's
     * „Einrichtung“ shows: every step of `cockpit.json#setup`, done or not. A
     * step is done when what it names exists — at least one live row of a
     * table, or a setting with a value — or when somebody marked it done by
     * hand (`PUT /products/setup/{key}`); `by` says which.
     *
     * @throws RevenexxException
     * @return array
     */
    public function productsSetup(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/setup'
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
     * Removes the mark `PUT /products/setup/{key}` set, so the step answers what
     * its data says again: done with `by: 'data'` when what it names exists, open
     * otherwise. Removing a mark that is not there changes nothing. Answers the
     * whole checklist as `GET /products/setup` does.
     *
     * @param string $key
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsSetupUnmark(string $key, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/products/setup/{key}'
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
     * Marks one step of the setup checklist done by hand, for a step that is
     * settled outside this app or that a merchant decides to skip. The step then
     * answers done with `by: 'hand'` whatever its data says, until the mark is
     * removed. Marking a marked step again changes nothing. Answers the whole
     * checklist as `GET /products/setup` does.
     *
     * @param string $key
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsSetupMark(string $key, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/products/setup/{key}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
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
     * markets.tax_classes is the source of record for the rate and a product
     * points at it by CODE in `tax_class` — a variant is a product row and
     * carries its own. It is not a foreign key and could not be (ADR-0055), so
     * integrity is a question one app asks the other, and this is the answering
     * half: markets calls it when an operator tries to delete a tax class, and a
     * count above zero is what stops the delete. A tax class is unique per
     * market, so 'reduced' may exist in several: the caller names the class's
     * market in `x-revenexx-market`, and only the products visible in that market
     * count — the ones assigned to it plus the unassigned ones, which are sold
     * in every market and so are taxed through its class too. Without the header
     * every product of the tenant counts. Products in the trash count as well,
     * because a restore brings them back naming the class; `trashed` says how
     * many of them are. Reports at most 1000 products and names the first 20 by
     * SKU. Every code answers, used or not — a code nobody points at is
     * `in_use: false`, never a 404.
     *
     * @param string $code
     * @throws RevenexxException
     * @return array
     */
    public function productsTaxClassesUsage(string $code): array
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/products/tax-classes/{code}/usage'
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
     * A free text mapped to a value of a classification standard, once, for every
     * product (E46): an import kept "Anthrazit" as free text in the colour
     * feature, and this says it means the standard's value for anthracite — in
     * every class, per language or for every language. Every write resolves the
     * text through it from then on, and creating one rewrites the products that
     * already hold the text at once (`apply_state`; what a request's budget does
     * not finish, the `apply-text-mappings` schedule does). A value it placed
     * keeps the original text beside its code (`mapped_from`). Deleting one stops
     * it resolving and gives the text back to every value that still holds the
     * code with that text — at once while the request's budget lasts, the same
     * schedule finishes the rest; a value changed since keeps what it holds.
     *
     * Every column of `text_mappings` is an exact-match query parameter, `order`
     * sorts by one column, and `limit`/`offset` page through `page.total`. A
     * query key that is NOT a column is dropped rather than refused, and the
     * `filter` object echoes the ones that were understood — that echo is the
     * only way to tell an unfiltered answer from an empty one. It reads rows
     * exactly as they are stored: no join is resolved, no jsonb value is
     * unpacked.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $system
     * @param ?string $feature
     * @param ?string $attributeCode
     * @param ?string $locale
     * @param ?string $text
     * @param ?string $textKey
     * @param ?string $valueCode
     * @param ?string $featureLabel
     * @param ?string $valueLabel
     * @param ?ProductsTextMappingsListApplyState $applyState
     * @param ?string $applyCursor
     * @param ?int $appliedProducts
     * @param ?string $appliedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsTextMappingsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $system = null, ?string $feature = null, ?string $attributeCode = null, ?string $locale = null, ?string $text = null, ?string $textKey = null, ?string $valueCode = null, ?string $featureLabel = null, ?string $valueLabel = null, ?ProductsTextMappingsListApplyState $applyState = null, ?string $applyCursor = null, ?int $appliedProducts = null, ?string $appliedAt = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/text_mappings'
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
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($feature)) {
            Client::appendQuery($apiQuery, 'feature', $feature, 'form', true, false);
        }
        if (!is_null($attributeCode)) {
            Client::appendQuery($apiQuery, 'attribute_code', $attributeCode, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($text)) {
            Client::appendQuery($apiQuery, 'text', $text, 'form', true, false);
        }
        if (!is_null($textKey)) {
            Client::appendQuery($apiQuery, 'text_key', $textKey, 'form', true, false);
        }
        if (!is_null($valueCode)) {
            Client::appendQuery($apiQuery, 'value_code', $valueCode, 'form', true, false);
        }
        if (!is_null($featureLabel)) {
            Client::appendQuery($apiQuery, 'feature_label', $featureLabel, 'form', true, false);
        }
        if (!is_null($valueLabel)) {
            Client::appendQuery($apiQuery, 'value_label', $valueLabel, 'form', true, false);
        }
        if (!is_null($applyState)) {
            Client::appendQuery($apiQuery, 'apply_state', $applyState, 'form', true, false);
        }
        if (!is_null($applyCursor)) {
            Client::appendQuery($apiQuery, 'apply_cursor', $applyCursor, 'form', true, false);
        }
        if (!is_null($appliedProducts)) {
            Client::appendQuery($apiQuery, 'applied_products', $appliedProducts, 'form', true, false);
        }
        if (!is_null($appliedAt)) {
            Client::appendQuery($apiQuery, 'applied_at', $appliedAt, 'form', true, false);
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
     * Creates one text mapping and answers 201 with the stored row, including the
     * id and the timestamps the database filled in — a client never sends an
     * id, it reads one back and uses it in the path of every later call.
     *
     * A free text mapped to a value of a classification standard, once, for every
     * product (E46): an import kept "Anthrazit" as free text in the colour
     * feature, and this says it means the standard's value for anthracite — in
     * every class, per language or for every language. Every write resolves the
     * text through it from then on, and creating one rewrites the products that
     * already hold the text at once (`apply_state`; what a request's budget does
     * not finish, the `apply-text-mappings` schedule does). A value it placed
     * keeps the original text beside its code (`mapped_from`). Deleting one stops
     * it resolving and gives the text back to every value that still holds the
     * code with that text — at once while the request's budget lasts, the same
     * schedule finishes the rest; a value changed since keeps what it holds.
     *
     * `system`, `feature`, `text`, `value_code` are the only columns the database
     * refuses the row without; everything else has a default or is nullable. A
     * second row with the same `system`, `feature`, `locale`, `text_key` answers
     * 409.
     *
     * @param string $feature
     * @param string $system
     * @param string $text
     * @param string $valueCode
     * @param ?string $locale
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsTextMappingsCreate(string $feature, string $system, string $text, string $valueCode, ?string $locale = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/text_mappings'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['feature'] = $feature;
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        $apiParams['system'] = $system;
        $apiParams['text'] = $text;
        $apiParams['value_code'] = $valueCode;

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
     * Deletes one text mapping by id. It is a hard delete — the row is gone,
     * and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no text mapping of this tenant carries answers 404; there is no 409,
     * because every foreign key pointing at this entity resolves itself on delete
     * rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsTextMappingsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/text_mappings/{id}'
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
     * Reads one text mapping by its id — the whole row, every column, as it is
     * stored.
     *
     * A free text mapped to a value of a classification standard, once, for every
     * product (E46): an import kept "Anthrazit" as free text in the colour
     * feature, and this says it means the standard's value for anthracite — in
     * every class, per language or for every language. Every write resolves the
     * text through it from then on, and creating one rewrites the products that
     * already hold the text at once (`apply_state`; what a request's budget does
     * not finish, the `apply-text-mappings` schedule does). A value it placed
     * keeps the original text beside its code (`mapped_from`). Deleting one stops
     * it resolving and gives the text back to every value that still holds the
     * code with that text — at once while the request's budget lasts, the same
     * schedule finishes the rest; a value changed since keeps what it holds.
     *
     * An id no text mapping of this tenant carries answers 404, and so does one
     * belonging to another tenant: row-level security makes that row invisible
     * rather than forbidden. A malformed id answers 400 before the route is
     * reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsTextMappingsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/text_mappings/{id}'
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
     * Updates one text mapping by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * A free text mapped to a value of a classification standard, once, for every
     * product (E46): an import kept "Anthrazit" as free text in the colour
     * feature, and this says it means the standard's value for anthracite — in
     * every class, per language or for every language. Every write resolves the
     * text through it from then on, and creating one rewrites the products that
     * already hold the text at once (`apply_state`; what a request's budget does
     * not finish, the `apply-text-mappings` schedule does). A value it placed
     * keeps the original text beside its code (`mapped_from`). Deleting one stops
     * it resolving and gives the text back to every value that still holds the
     * code with that text — at once while the request's budget lasts, the same
     * schedule finishes the rest; a value changed since keeps what it holds.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `system`, `feature`, `locale`, `text_key` answers 409.
     *
     * @param string $id
     * @param ?string $feature
     * @param ?string $locale
     * @param ?string $system
     * @param ?string $text
     * @param ?string $valueCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsTextMappingsUpdate(string $id, ?string $feature = null, ?string $locale = null, ?string $system = null, ?string $text = null, ?string $valueCode = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/text_mappings/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($feature)) {
            $apiParams['feature'] = $feature;
        }
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($system)) {
            $apiParams['system'] = $system;
        }
        if (!is_null($text)) {
            $apiParams['text'] = $text;
        }
        if (!is_null($valueCode)) {
            $apiParams['value_code'] = $valueCode;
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
     * Rewrites, page by page in id order, the products that hold a mapping's free
     * text in the mapping's feature, so the text becomes the mapped code the way
     * any write places it (E46). Goes on from where the last pass stopped, or
     * from the start with `restart: true` (also when the mapping is done). Runs
     * while the request's budget lasts and answers the mapping: loop until
     * `apply_state` is `done`. The `apply-text-mappings` schedule does the same
     * every ten minutes for every mapping not done.
     *
     * @param string $id
     * @param ?bool $restart
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsTextMappingsApply(string $id, ?bool $restart = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/text_mappings/{id}/apply'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($restart)) {
            $apiParams['restart'] = $restart;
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
     * Works out every product's thumbnail from its family's image attribute and
     * stores it wherever the stored one differs: the fill for products from
     * before the thumbnail was stored, and the way to finish what a write's own
     * budget or the nightly walk left — a large family whose image attribute
     * changed, an import, an asset created after the products that name it.
     *
     * **Dry run by default.** Without `"dry_run": false` nothing is written and
     * `would_change` counts what a real run would store among the products this
     * call walked.
     *
     * **Chunked and caller-driven**, like the manufacturer migration: a call
     * walks the products in id order for as long as the gateway budget allows,
     * and answers `done` and, while there is more, the `cursor` to send back.
     * Counts are per call. Idempotent: only a product whose stored thumbnail
     * differs is written, so a second pass writes nothing.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsThumbnailsRefresh(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/thumbnails/refresh'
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
     * Deletes the products in the trash for good, oldest first, up to 200 per
     * call, each through the same checks as a second `DELETE`. One that is held
     * is reported with its reason and the rest go on; `more` says another call
     * has work left. Refused with 403 for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/trash/empty'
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
     * The index of the enums this app ENFORCES — `product-kinds`,
     * `product-status`, `membership-sources`, `rule-matches`, `asset-sources`,
     * `asset-licenses` — served by the app that owns the CHECK constraint each
     * one is parsed out of, so a UI never has to keep its own copy of a status
     * map and watch it drift. Names and titles only: fetch one by name for its
     * values, badge tones and descriptions.
     *
     * The set is a fixed property of this app rather than tenant data, so it is
     * the same list for every tenant. `attributes.type` is deliberately absent:
     * it carries no CHECK, because the whole point of an attribute-driven PIM is
     * that the type list is data an integrator extends.
     *
     * @throws RevenexxException
     * @return array
     */
    public function productsVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/vocabularies'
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
     * One vocabulary with every value it admits, each with a title, a description
     * and the badge tone a UI should paint it in. The value set is parsed out of
     * the CHECK constraint in schema.json, so what is served IS what is enforced.
     * Labels are curated on top and can only add words and colour — a permitted
     * value nobody labelled still appears, titled from its own key.
     *
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function productsVocabulariesGet(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/products/vocabularies/{name}'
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
     * Moves one product to the trash — or, called on one that is already there,
     * deletes it for good.
     *
     * The first call stamps the product, and the variants of a model go with it;
     * all of them share one `trash_batch` and come back together on `POST
     * …/{id}/restore`. Nothing that points at it changes: its assignments stay
     * and stop acting, and the answer lists them as warnings with a count. Its
     * sku stays reserved while it is in the trash.
     *
     * The second call deletes it for good, with the rows of its group, and only
     * then do the cascades and `*.deleted` happen. It is refused with 409 while a
     * blocker holds: stock on hand or an active reservation in inventories, a
     * position of an open quote in quotes, or a line of an open purchase request
     * in procurement holds it; price entries are a warning, because prices
     * removes them when the product is deleted. A blocker that could not be
     * checked counts as one. It is refused with 403 for a storefront contact —
     * deleting for good is back-office work.
     *
     * An id no product of this tenant carries answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}'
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
     * Reads one product by its id — the whole row, every column, as it is
     * stored.
     *
     * The catalog itself. A product row carries only what every product has —
     * SKU, kind, family, enabled, tax class — and everything the tenant
     * modelled lives in the `attribute_values` jsonb document, keyed by attribute
     * CODE inside one of four scope buckets (common, per locale, per channel, per
     * channel and locale). `label` is a generated column, maintained by the
     * database so a grid of twenty thousand rows can sort and filter on a name
     * with no join. `kind` says where the row sits in the variant hierarchy: a
     * `model` carries what its variants share and is never sold itself.
     *
     * An id no product of this tenant carries answers 404, and so does one
     * belonging to another tenant: row-level security makes that row invisible
     * rather than forbidden. A malformed id answers 400 before the route is
     * reached. Nothing is resolved for you here — for the display name, the
     * family code and the grid attributes already unpacked, use `GET
     * /products/grid` or `POST /products/labels`.
     *
     * A SALES USER (a caller the Sales Portal or the Sales Companion asserts)
     * reads this holding `revenexx.products.read`, and is refused with 403
     * `missing_permission` without it. The free-text search is the search
     * service's (`POST /v1/search/query`), not a route of this app.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}'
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
     * Updates one product by id. A partial patch: the body names only the columns
     * to change and every column it leaves out keeps its current value, so there
     * is no read-modify-write and no way to blank a field by forgetting it.
     *
     * The catalog itself. A product row carries only what every product has —
     * SKU, kind, family, enabled, tax class — and everything the tenant
     * modelled lives in the `attribute_values` jsonb document, keyed by attribute
     * CODE inside one of four scope buckets (common, per locale, per channel, per
     * channel and locale). `label` is a generated column, maintained by the
     * database so a grid of twenty thousand rows can sort and filter on a name
     * with no join. `kind` says where the row sits in the variant hierarchy: a
     * `model` carries what its variants share and is never sold itself.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `sku` answers 409. `label` is a generated column: naming it is dropped
     * rather than refused, and `completeness` is written by the two metadata
     * routes, not here.
     *
     * @param string $id
     * @param ?mixed $attributeValues
     * @param ?mixed $baseValues
     * @param ?mixed $channelRelease
     * @param ?array $channels
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param ?bool $enabled
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $familyId
     * @param string|\Revenexx\Omitted|null $familyVariantId
     * @param ?mixed $highlightAttributes
     * @param ?ProductsKind $kind
     * @param string|\Revenexx\Omitted|null $manufacturerId
     * @param string|\Revenexx\Omitted|null $parentId
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param ?mixed $quantifiedAssociations
     * @param ?string $sku
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?ProductsStatus $status
     * @param string|\Revenexx\Omitted|null $taxClass
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsUpdate(string $id, mixed $attributeValues = null, mixed $baseValues = null, mixed $channelRelease = \Revenexx\Omitted::Value, ?array $channels = null, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, ?bool $enabled = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $familyId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $familyVariantId = \Revenexx\Omitted::Value, mixed $highlightAttributes = \Revenexx\Omitted::Value, ?ProductsKind $kind = null, string|\Revenexx\Omitted|null $manufacturerId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, mixed $quantifiedAssociations = \Revenexx\Omitted::Value, ?string $sku = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?ProductsStatus $status = null, string|\Revenexx\Omitted|null $taxClass = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($attributeValues)) {
            $apiParams['attribute_values'] = $attributeValues;
        }
        if (!is_null($baseValues)) {
            $apiParams['base_values'] = $baseValues;
        }
        if ($channelRelease !== \Revenexx\Omitted::Value) {
            $apiParams['channel_release'] = $channelRelease;
        }
        if (!is_null($channels)) {
            $apiParams['channels'] = $channels;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($familyId !== \Revenexx\Omitted::Value) {
            $apiParams['family_id'] = $familyId;
        }
        if ($familyVariantId !== \Revenexx\Omitted::Value) {
            $apiParams['family_variant_id'] = $familyVariantId;
        }
        if ($highlightAttributes !== \Revenexx\Omitted::Value) {
            $apiParams['highlight_attributes'] = $highlightAttributes;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($manufacturerId !== \Revenexx\Omitted::Value) {
            $apiParams['manufacturer_id'] = $manufacturerId;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($quantifiedAssociations !== \Revenexx\Omitted::Value) {
            $apiParams['quantified_associations'] = $quantifiedAssociations;
        }
        if (!is_null($sku)) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($taxClass !== \Revenexx\Omitted::Value) {
            $apiParams['tax_class'] = $taxClass;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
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
     * Sets one attribute's value on one product — what a bulk „Attribute
     * bearbeiten“ over a selection calls once per product. With `locale` the
     * value goes under that language (re-keyed to the tenant's write key like any
     * write); with `locale: "all"` or none it goes into the common bucket, the
     * same in every language. The rest of the product's values stay as they are.
     *
     * @param string $id
     * @param string $attribute
     * @param mixed $value
     * @param ?string $locale
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeSet(string $id, string $attribute, mixed $value, ?string $locale = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/attribute-value'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['attribute'] = $attribute;
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        $apiParams['value'] = $value;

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
     * Adds, removes or replaces channel codes on one product's `channels` —
     * what a bulk „Kanäle zuordnen“ over a selection calls once per product.
     * The codes are the channels app's; this app stores them as sent, trimmed,
     * each once, and does not ask the channels app whether they exist.
     *
     * @param string $id
     * @param array $channels
     * @param ?ProductChannelsAssignRequestMode $mode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsChannelsAssign(string $id, array $channels, ?ProductChannelsAssignRequestMode $mode = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/channels'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['channels'] = $channels;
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
     * Gives one product a class in one standard, or changes the class it has
     * there — what the classification editor's class picker and the bulk
     * „Klasse wechseln“ call once per product (decision E47). The values of
     * that standard are placed again against the new class: a value of a feature
     * the new class does not list is kept and marked `outside_class` (a plain
     * yes-or-no or text value, which has nowhere to carry the mark, is reported
     * as outside the class), and no such feature is added to the class. Nothing
     * is deleted, so changing back to the earlier class places every value as it
     * was. The release is the one in use unless `release` names one. A class the
     * release does not hold is kept and marked missing, as any classification is.
     * Changing to the class the product holds answers `changed: false`.
     *
     * @param string $id
     * @param string $classCode
     * @param string $system
     * @param string|\Revenexx\Omitted|null $release
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationChange(string $id, string $classCode, string $system, string|\Revenexx\Omitted|null $release = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/classification'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['class_code'] = $classCode;
        if ($release !== \Revenexx\Omitted::Value) {
            $apiParams['release'] = $release;
        }
        $apiParams['system'] = $system;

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
     * The product's class in one standard with every feature of the class as a
     * form field (decision E45): data type, unit and symbol, the values a select
     * offers (the tenant's adaptations laid over), the attribute that stands for
     * the feature (or null while none does), the product's value in the common
     * scope and its marks, and values stored per language or channel beside it.
     * Values of that standard the product holds for features its class does not
     * list are answered apart (`outside_class`), so a value kept after a class
     * change stays visible. A product without a class in the standard answers no
     * classification and no features.
     *
     * @param string $id
     * @param string $system
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationForm(string $id, string $system): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/classification-form'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);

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
     * Up to five classes of one standard for one product, each with its reasons
     * (decision E45). First the classes most frequent among the product's
     * neighbours — the products filed in the same shop categories and of the
     * same family, not in the trash — counted by product, with the category or
     * family and how many of its products hold the class; a class the standard
     * does not know is not suggested. Then the standard's weighted class search
     * over the words of the product's name (three letters or more, no numbers or
     * dimensions, the four longest), ranked by how many words found a class and
     * how high, with the words as the reason. The class the product holds already
     * is not suggested. No model is asked. Up to a thousand neighbours are read
     * per category (four thousand over all the categories); the family is counted
     * whole, and a neighbour in a category and in the family counts once for the
     * rank.
     *
     * @param string $id
     * @param string $system
     * @param ?int $limit
     * @param ?string $lang
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationSuggestions(string $id, string $system, ?int $limit = null, ?string $lang = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/classification-suggestions'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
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
     * Writes values of one standard's features to one product, keyed by feature
     * code — what the classification editor saves. Each value goes into the
     * common scope under the feature's attribute and takes the one resolution
     * path every write takes: an option's text becomes its code, a unit its code,
     * and what does not fit is kept and marked, never refused. A feature without
     * its attribute gets one, checked against the standard as an import's would
     * be (`attributes_created`); a feature the standard does not know gets none
     * and its value is not stored (`attributes_failed`). `null` clears a value.
     * Answers the report and the form as it stands now.
     *
     * @param string $id
     * @param string $system
     * @param string|\Revenexx\Omitted|null $classCode
     * @param ?string $feature
     * @param ?mixed $value
     * @param string|\Revenexx\Omitted|null $valueCode
     * @param ?array $values
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassificationValuesWrite(string $id, string $system, string|\Revenexx\Omitted|null $classCode = \Revenexx\Omitted::Value, ?string $feature = null, mixed $value = null, string|\Revenexx\Omitted|null $valueCode = \Revenexx\Omitted::Value, ?array $values = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/classification-values'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($classCode !== \Revenexx\Omitted::Value) {
            $apiParams['class_code'] = $classCode;
        }
        if (!is_null($feature)) {
            $apiParams['feature'] = $feature;
        }
        $apiParams['system'] = $system;
        if (!is_null($value)) {
            $apiParams['value'] = $value;
        }
        if ($valueCode !== \Revenexx\Omitted::Value) {
            $apiParams['value_code'] = $valueCode;
        }
        if (!is_null($values)) {
            $apiParams['values'] = $values;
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
     * How much of what its family REQUIRES does this product actually carry —
     * the number a merchandiser works down. products.completeness is jsonb that
     * nothing had ever written. This computes it from family_attributes
     * (is_required) against the product's own scoped attribute_values and stores
     * the result. A product with no family answers 400 rather than an invented 0
     * % — it has nothing to be measured against.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCompleteness(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/completeness'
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
     * Creates a copy of one product under a new SKU and answers 201 with the new
     * row. The copy keeps the name and starts as a switched-off draft without a
     * GTIN, release or completeness. `parts` adds what else comes along:
     * `attributes` (every value but files and images), `images` (the file and
     * image values), `variants` (each variant copied under the new model, its SKU
     * prefixed with the new one) and `categories` (the hand-picked memberships;
     * rule memberships follow from the next recompute). Movement data is never
     * copied, and prices live in the prices app. There is no transaction across
     * rows: if a later step fails, what this call created is deleted again.
     *
     * @param string $id
     * @param string $sku
     * @param ?array $parts
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCopy(string $id, string $sku, ?array $parts = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/copy'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($parts)) {
            $apiParams['parts'] = $parts;
        }
        $apiParams['sku'] = $sku;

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
     * Names the family in the body — by `family_id` or by `family_code`,
     * whichever the caller holds — and computes the product's completeness in
     * the same call. The step every family-driven surface waits on: a product
     * with no family has no required attributes, so its completeness cannot be
     * computed and its family's label attribute never resolves. Assigning the
     * family recomputes and STORES products.completeness immediately, so the
     * metadata cannot go stale between the two operations.
     *
     * @param string $id
     * @param ?string $familyCode
     * @param ?string $familyId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyAssign(string $id, ?string $familyCode = null, ?string $familyId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/family'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($familyCode)) {
            $apiParams['family_code'] = $familyCode;
        }
        if (!is_null($familyId)) {
            $apiParams['family_id'] = $familyId;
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
     * The classification features of the product's family, in the family's order,
     * then the classification features the product holds a value for besides,
     * then what its stored highlight list names besides — the picker of a
     * product's own highlights. Writes nothing; the list itself is
     * `highlight_attributes` on the product.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsHighlightOptions(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/highlight-options'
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
     * Sets the alt text of one image of one product in one language (PE-1858).
     * The image is named by the code the product holds it under; the images
     * themselves are not touched. Alt texts are kept in the product's values
     * under the localizable attribute `image_alts`, one map per language keyed by
     * image code (`attribute_values.locale_specific.<locale>.image_alts`), which
     * the tenant's first alt text creates and no family carries. The language is
     * re-keyed to the tenant's write key before the text goes in. Whitespace is
     * collapsed; null or an empty text clears the alt text. Every product write
     * through this app drops the alt texts of images the product no longer holds;
     * an import straight into the store does not.
     *
     * @param string $id
     * @param ?string $alt
     * @param string $image
     * @param string $locale
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsImageAltSet(string $id, ?string $alt, string $image, string $locale, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/image-alt'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['alt'] = $alt;
        $apiParams['image'] = $image;
        $apiParams['locale'] = $locale;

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
     * Links one product to a manufacturer record and copies the manufacturer's
     * GPSR state onto the product (`manufacturer_gpsr_complete`) — what a bulk
     * „Hersteller setzen“ calls once per product. A plain `PUT
     * /products/{id}` with `manufacturer_id` does the same; this route exists so
     * a bulk action has a body of one field and an answer that names the
     * manufacturer. It does not create a manufacturer.
     *
     * @param string $id
     * @param string $manufacturerId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturerAssign(string $id, string $manufacturerId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/manufacturer'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['manufacturer_id'] = $manufacturerId;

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
     * Brings a product back from the trash, together with every record that went
     * with it (its `trash_batch`). A record trashed on its own before stays in
     * the trash. Everything that pointed at it acts again as it did, because
     * nothing was changed when it went.
     *
     * Restoring needs the same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/restore'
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
