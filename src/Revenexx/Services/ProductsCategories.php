<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ProductsTrashed;
use Revenexx\Enums\RuleMatch;
use Revenexx\Enums\CategoriesRuleMatch;
use Revenexx\Enums\CategoryRuleMatch;
use Revenexx\Enums\ProductsProductCategoriesListSource;
use Revenexx\Enums\ProductCategoriesSource;

class ProductsCategories extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One node of the category tree. `parent_id` is the structure this app
     * navigates — null is a root — while `path` is kept only for importers
     * that carry one and nothing here reads or writes it. A category is
     * hand-picked or RULE-DRIVEN: a non-null `rules` selector makes every
     * matching product a `product_categories` row with source `rule`, alongside
     * the hand-picked ones, and `rules_computed_at` says when that last
     * completed.
     *
     * Every column of `categories` is an exact-match query parameter, `order`
     * sorts by one column, and `limit`/`offset` page through `page.total`. A
     * query key that is NOT a column is dropped rather than refused, and the
     * `filter` object echoes the ones that were understood — that echo is the
     * only way to tell an unfiltered answer from an empty one. It reads rows
     * exactly as they are stored: no join is resolved, no jsonb value is
     * unpacked.
     *
     * Records in the trash are left out: `trashed=only` reads the trash itself,
     * `trashed=include` both. Any other value of `trashed` is refused with 400.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?ProductsTrashed $trashed
     * @param ?string $id
     * @param ?string $code
     * @param ?string $parentId
     * @param ?string $xpath
     * @param ?int $position
     * @param ?string $labels
     * @param ?string $values
     * @param ?string $rules
     * @param ?RuleMatch $ruleMatch
     * @param ?string $rulesComputedAt
     * @param ?string $pathLabel
     * @param ?string $earlierCodes
     * @param ?int $membersDirect
     * @param ?int $membersTotal
     * @param ?string $countsComputedAt
     * @param ?bool $active
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $metadata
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
    public function productsCategoriesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?ProductsTrashed $trashed = null, ?string $id = null, ?string $code = null, ?string $parentId = null, ?string $xpath = null, ?int $position = null, ?string $labels = null, ?string $values = null, ?string $rules = null, ?RuleMatch $ruleMatch = null, ?string $rulesComputedAt = null, ?string $pathLabel = null, ?string $earlierCodes = null, ?int $membersDirect = null, ?int $membersTotal = null, ?string $countsComputedAt = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/categories'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($parentId)) {
            Client::appendQuery($apiQuery, 'parent_id', $parentId, 'form', true, false);
        }
        if (!is_null($xpath)) {
            Client::appendQuery($apiQuery, 'path', $xpath, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($values)) {
            Client::appendQuery($apiQuery, 'values', $values, 'form', true, false);
        }
        if (!is_null($rules)) {
            Client::appendQuery($apiQuery, 'rules', $rules, 'form', true, false);
        }
        if (!is_null($ruleMatch)) {
            Client::appendQuery($apiQuery, 'rule_match', $ruleMatch, 'form', true, false);
        }
        if (!is_null($rulesComputedAt)) {
            Client::appendQuery($apiQuery, 'rules_computed_at', $rulesComputedAt, 'form', true, false);
        }
        if (!is_null($pathLabel)) {
            Client::appendQuery($apiQuery, 'path_label', $pathLabel, 'form', true, false);
        }
        if (!is_null($earlierCodes)) {
            Client::appendQuery($apiQuery, 'earlier_codes', $earlierCodes, 'form', true, false);
        }
        if (!is_null($membersDirect)) {
            Client::appendQuery($apiQuery, 'members_direct', $membersDirect, 'form', true, false);
        }
        if (!is_null($membersTotal)) {
            Client::appendQuery($apiQuery, 'members_total', $membersTotal, 'form', true, false);
        }
        if (!is_null($countsComputedAt)) {
            Client::appendQuery($apiQuery, 'counts_computed_at', $countsComputedAt, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
        if (!is_null($metadata)) {
            Client::appendQuery($apiQuery, 'metadata', $metadata, 'form', true, false);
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
     * Creates one category and answers 201 with the stored row, including the id
     * and the timestamps the database filled in — a client never sends an id,
     * it reads one back and uses it in the path of every later call.
     *
     * One node of the category tree. `parent_id` is the structure this app
     * navigates — null is a root — while `path` is kept only for importers
     * that carry one and nothing here reads or writes it. A category is
     * hand-picked or RULE-DRIVEN: a non-null `rules` selector makes every
     * matching product a `product_categories` row with source `rule`, alongside
     * the hand-picked ones, and `rules_computed_at` says when that last
     * completed.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param CategoriesRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param ?mixed $rules
     * @param string|\Revenexx\Omitted|null $rulesComputedAt
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param ?mixed $values
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesCreate(string $code, ?bool $active = null, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, CategoriesRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, mixed $rules = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rulesComputedAt = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, mixed $values = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/categories'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($rules !== \Revenexx\Omitted::Value) {
            $apiParams['rules'] = $rules;
        }
        if ($rulesComputedAt !== \Revenexx\Omitted::Value) {
            $apiParams['rules_computed_at'] = $rulesComputedAt;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if ($values !== \Revenexx\Omitted::Value) {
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
     * What the nightly `recompute-category-rules` schedule calls, and the call to
     * reach for after a bulk import has changed what the rules select. Same sync
     * as the single-category recompute, applied to every category with non-null
     * rules. The whole run shares ONE budget: a category the budget no longer
     * reaches is reported as `skipped` and picked up by the next run, and a
     * failing category is reported in its result entry instead of aborting the
     * run.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesRulesRecomputeAll(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/categories/rules/recompute-all'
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
     * Deletes the categories in the trash for good, oldest first, up to 200 per
     * call, each through the same checks as a second `DELETE`. One that is held
     * is reported with its reason and the rest go on; `more` says another call
     * has work left. Refused with 403 for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/categories/trash/empty'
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
     * The products filed into one category, as its memberships: hand-picked ones
     * first, then those a rule filed, each group in `position` order — a
     * merchant arranges a category by hand, and a rule never pushes the arranged
     * products down. Only the category itself is read: a product filed into a
     * child is not a member of the parent. With `include_descendants=true` every
     * category below it is read too, and each item names the category it was
     * filed into, so a product filed into two of them appears once per
     * membership. A product in the trash keeps its memberships and is answered
     * with `in_trash: true`. Paged; a query parameter it does not take is
     * refused.
     *
     * @param string $categoryId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?bool $includeDescendants
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesProducts(string $categoryId, ?int $limit = null, ?int $offset = null, ?bool $includeDescendants = null): array
    {
        $apiPath = str_replace(
            ['{category_id}'],
            [\rawurlencode(Client::simpleValue($categoryId, false, false))],
            '/v1/products/categories/{category_id}/products'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($includeDescendants)) {
            Client::appendQuery($apiQuery, 'include_descendants', $includeDescendants, 'form', true, false);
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
     * Dry-runs a rule: how many products it selects, plus a sample of up to ten,
     * and it WRITES NOTHING. Evaluates the rule in the request body against the
     * live catalog WITHOUT touching product_categories — this powers the
     * cockpit's "matches N products" preview while an operator edits a rule.
     * Soft-deleted products are excluded. Counting is delegated to the database,
     * never enumerated: a rule that compiles to a single query is answered by one
     * exact-count request whatever its match set. A rule that needs several
     * queries (rule_match "any", or a repeated column such as a range) is
     * combined in the app and stops at `cap` ids — check `capped` before
     * showing `count` as a total.
     *
     * @param string $categoryId
     * @param array $conditions
     * @param CategoryRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesRulesPreview(string $categoryId, array $conditions, CategoryRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{category_id}'],
            [\rawurlencode(Client::simpleValue($categoryId, false, false))],
            '/v1/products/categories/{category_id}/rules/preview'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['conditions'] = $conditions;
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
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
     * Syncs one category's rule-derived memberships to what its stored rule
     * selects today. Evaluates categories.rules (NOT the request body), then
     * inserts the newly matching products as source='rule' rows and deletes the
     * rule rows that no longer match. Manual (source='manual') memberships are
     * never inserted, deleted or shadowed. Stamps categories.rules_computed_at.
     *
     * A large category does NOT finish in one call: the run stops when its
     * wall-clock budget is spent and answers `done: false` with the `cursor` to
     * send back, so drive it in a loop until `done` is true.
     *
     * @param string $categoryId
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesRulesRecompute(string $categoryId, string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{category_id}'],
            [\rawurlencode(Client::simpleValue($categoryId, false, false))],
            '/v1/products/categories/{category_id}/rules/recompute'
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
     * Moves one category to the trash — or, called on one that is already
     * there, deletes it for good.
     *
     * The first call stamps the category, and its whole subtree goes with it; all
     * of them share one `trash_batch` and come back together on `POST
     * …/{id}/restore`. Nothing that points at it changes: its assignments stay
     * and stop acting, and the answer lists them as warnings with a count. Its
     * code stays reserved while it is in the trash.
     *
     * The second call deletes it for good, with the rows of its group, and only
     * then do the cascades and `*.deleted` happen. It is refused with 409 while a
     * blocker holds: an active promotion whose condition names the category holds
     * it. A blocker that could not be checked counts as one. It is refused with
     * 403 for a storefront contact — deleting for good is back-office work.
     *
     * An id no category of this tenant carries answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/categories/{id}'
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
     * Reads one category by its id — the whole row, every column, as it is
     * stored.
     *
     * One node of the category tree. `parent_id` is the structure this app
     * navigates — null is a root — while `path` is kept only for importers
     * that carry one and nothing here reads or writes it. A category is
     * hand-picked or RULE-DRIVEN: a non-null `rules` selector makes every
     * matching product a `product_categories` row with source `rule`, alongside
     * the hand-picked ones, and `rules_computed_at` says when that last
     * completed.
     *
     * An id no category of this tenant carries answers 404, and so does one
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
    public function productsCategoriesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/categories/{id}'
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
     * Updates one category by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * One node of the category tree. `parent_id` is the structure this app
     * navigates — null is a root — while `path` is kept only for importers
     * that carry one and nothing here reads or writes it. A category is
     * hand-picked or RULE-DRIVEN: a non-null `rules` selector makes every
     * matching product a `product_categories` row with source `rule`, alongside
     * the hand-picked ones, and `rules_computed_at` says when that last
     * completed.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param CategoriesRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param ?mixed $rules
     * @param string|\Revenexx\Omitted|null $rulesComputedAt
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param ?mixed $values
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, CategoriesRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, mixed $rules = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rulesComputedAt = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, mixed $values = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/categories/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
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
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($rules !== \Revenexx\Omitted::Value) {
            $apiParams['rules'] = $rules;
        }
        if ($rulesComputedAt !== \Revenexx\Omitted::Value) {
            $apiParams['rules_computed_at'] = $rulesComputedAt;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if ($values !== \Revenexx\Omitted::Value) {
            $apiParams['values'] = $values;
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
     * Brings a category back from the trash, together with every record that went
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
    public function productsCategoriesRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/categories/{id}/restore'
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
     * One membership: this product is filed in this category. `source` says how
     * it got there — `manual` is hand-picked, `rule` was materialized by a
     * category rule — and the two never touch each other: a recompute only ever
     * inserts and deletes `rule` rows, so a hand-picked membership survives every
     * pass. `POST /products/{id}/categories` is the friendlier way to create one,
     * because it takes the product from the path and answers with the category
     * code and the SKU.
     *
     * Every column of `product_categories` is an exact-match query parameter,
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
     * @param ?string $categoryId
     * @param ?int $position
     * @param ?ProductsProductCategoriesListSource $source
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsProductCategoriesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $productId = null, ?string $categoryId = null, ?int $position = null, ?ProductsProductCategoriesListSource $source = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_categories'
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
        if (!is_null($categoryId)) {
            Client::appendQuery($apiQuery, 'category_id', $categoryId, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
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
     * Creates one product category membership and answers 201 with the stored
     * row, including the id and the timestamps the database filled in — a
     * client never sends an id, it reads one back and uses it in the path of
     * every later call.
     *
     * One membership: this product is filed in this category. `source` says how
     * it got there — `manual` is hand-picked, `rule` was materialized by a
     * category rule — and the two never touch each other: a recompute only ever
     * inserts and deletes `rule` rows, so a hand-picked membership survives every
     * pass. `POST /products/{id}/categories` is the friendlier way to create one,
     * because it takes the product from the path and answers with the category
     * code and the SKU.
     *
     * `product_id` and `category_id` are the only columns the database refuses
     * the row without; everything else has a default or is nullable. A second row
     * with the same `product_id` and `category_id` answers 409.
     *
     * @param string $categoryId
     * @param string $productId
     * @param ?int $position
     * @param ?ProductCategoriesSource $source
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductCategoriesCreate(string $categoryId, string $productId, ?int $position = null, ?ProductCategoriesSource $source = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_categories'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['category_id'] = $categoryId;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['product_id'] = $productId;
        if (!is_null($source)) {
            $apiParams['source'] = $source;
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
     * Deletes one product category membership by id. It is a hard delete — the
     * row is gone, and the answer is a confirmation rather than a result to
     * branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no product category membership of this tenant carries answers 404;
     * there is no 409, because every foreign key pointing at this entity resolves
     * itself on delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductCategoriesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_categories/{id}'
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
     * Reads one product category membership by its id — the whole row, every
     * column, as it is stored.
     *
     * One membership: this product is filed in this category. `source` says how
     * it got there — `manual` is hand-picked, `rule` was materialized by a
     * category rule — and the two never touch each other: a recompute only ever
     * inserts and deletes `rule` rows, so a hand-picked membership survives every
     * pass. `POST /products/{id}/categories` is the friendlier way to create one,
     * because it takes the product from the path and answers with the category
     * code and the SKU.
     *
     * An id no product category membership of this tenant carries answers 404,
     * and so does one belonging to another tenant: row-level security makes that
     * row invisible rather than forbidden. A malformed id answers 400 before the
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
    public function productsProductCategoriesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_categories/{id}'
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
     * Updates one product category membership by id. A partial patch: the body
     * names only the columns to change and every column it leaves out keeps its
     * current value, so there is no read-modify-write and no way to blank a field
     * by forgetting it.
     *
     * One membership: this product is filed in this category. `source` says how
     * it got there — `manual` is hand-picked, `rule` was materialized by a
     * category rule — and the two never touch each other: a recompute only ever
     * inserts and deletes `rule` rows, so a hand-picked membership survives every
     * pass. `POST /products/{id}/categories` is the friendlier way to create one,
     * because it takes the product from the path and answers with the category
     * code and the SKU.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `product_id` and `category_id` answers 409.
     *
     * @param string $id
     * @param ?string $categoryId
     * @param ?int $position
     * @param ?string $productId
     * @param ?ProductCategoriesSource $source
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsProductCategoriesUpdate(string $id, ?string $categoryId = null, ?int $position = null, ?string $productId = null, ?ProductCategoriesSource $source = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_categories/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($categoryId)) {
            $apiParams['category_id'] = $categoryId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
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
     * Files one product into one category by hand, and the membership is always
     * `source: 'manual'` — a rule recompute never deletes or shadows it.
     * product_categories holds 28 758 rows and had no write surface that named
     * the product it was filing. This takes the product from the route and the
     * category from the body, which is what a bulk 'add the selected products to
     * …' needs. The membership is always source='manual', so a rule recompute
     * never deletes or shadows it.
     *
     * @param string $id
     * @param string $categoryId
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsCategoriesAssign(string $id, string $categoryId, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/{id}/categories'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['category_id'] = $categoryId;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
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
