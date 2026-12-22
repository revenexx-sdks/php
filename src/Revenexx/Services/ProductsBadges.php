<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ProductsBadgesListTone;
use Revenexx\Enums\RuleMatch;
use Revenexx\Enums\BadgesRuleMatch;
use Revenexx\Enums\BadgesTone;
use Revenexx\Enums\BadgeRuleMatch;
use Revenexx\Enums\ProductsProductBadgesListSource;

class ProductsBadges extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One label put on one product by a person (`source` `manual`) or by another
     * app (`source` its code, `source_ref` its own key), with an optional window
     * and an optional "while stocks last". A write is reflected in
     * `product_badges` for that product in the same call. Another app sets and
     * takes back many at once with `POST /products/badges/{id}/assign` and
     * `…/unassign`.
     *
     * Every column of `badge_assignments` is an exact-match query parameter,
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
     * @param ?string $badgeId
     * @param ?string $source
     * @param ?string $sourceRef
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?bool $whileInStock
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgeAssignmentsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $productId = null, ?string $badgeId = null, ?string $source = null, ?string $sourceRef = null, ?string $validFrom = null, ?string $validUntil = null, ?bool $whileInStock = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/badge_assignments'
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
        if (!is_null($badgeId)) {
            Client::appendQuery($apiQuery, 'badge_id', $badgeId, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($sourceRef)) {
            Client::appendQuery($apiQuery, 'source_ref', $sourceRef, 'form', true, false);
        }
        if (!is_null($validFrom)) {
            Client::appendQuery($apiQuery, 'valid_from', $validFrom, 'form', true, false);
        }
        if (!is_null($validUntil)) {
            Client::appendQuery($apiQuery, 'valid_until', $validUntil, 'form', true, false);
        }
        if (!is_null($whileInStock)) {
            Client::appendQuery($apiQuery, 'while_in_stock', $whileInStock, 'form', true, false);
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
     * Creates one label assignment and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * One label put on one product by a person (`source` `manual`) or by another
     * app (`source` its code, `source_ref` its own key), with an optional window
     * and an optional "while stocks last". A write is reflected in
     * `product_badges` for that product in the same call. Another app sets and
     * takes back many at once with `POST /products/badges/{id}/assign` and
     * `…/unassign`.
     *
     * `product_id` and `badge_id` are the only columns the database refuses the
     * row without; everything else has a default or is nullable. A second row
     * with the same `badge_id`, `product_id`, `source`, `source_ref` answers 409.
     *
     * @param string $badgeId
     * @param string $productId
     * @param ?string $source
     * @param ?string $sourceRef
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?bool $whileInStock
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgeAssignmentsCreate(string $badgeId, string $productId, ?string $source = null, ?string $sourceRef = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?bool $whileInStock = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/badge_assignments'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['badge_id'] = $badgeId;
        $apiParams['product_id'] = $productId;
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceRef)) {
            $apiParams['source_ref'] = $sourceRef;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
        }
        if (!is_null($whileInStock)) {
            $apiParams['while_in_stock'] = $whileInStock;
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
     * Deletes one label assignment by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no label assignment of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgeAssignmentsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badge_assignments/{id}'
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
     * Reads one label assignment by its id — the whole row, every column, as it
     * is stored.
     *
     * One label put on one product by a person (`source` `manual`) or by another
     * app (`source` its code, `source_ref` its own key), with an optional window
     * and an optional "while stocks last". A write is reflected in
     * `product_badges` for that product in the same call. Another app sets and
     * takes back many at once with `POST /products/badges/{id}/assign` and
     * `…/unassign`.
     *
     * An id no label assignment of this tenant carries answers 404, and so does
     * one belonging to another tenant: row-level security makes that row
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
    public function productsBadgeAssignmentsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badge_assignments/{id}'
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
     * Updates one label assignment by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * One label put on one product by a person (`source` `manual`) or by another
     * app (`source` its code, `source_ref` its own key), with an optional window
     * and an optional "while stocks last". A write is reflected in
     * `product_badges` for that product in the same call. Another app sets and
     * takes back many at once with `POST /products/badges/{id}/assign` and
     * `…/unassign`.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `badge_id`, `product_id`, `source`, `source_ref` answers 409.
     *
     * @param string $id
     * @param ?string $badgeId
     * @param ?string $productId
     * @param ?string $source
     * @param ?string $sourceRef
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?bool $whileInStock
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgeAssignmentsUpdate(string $id, ?string $badgeId = null, ?string $productId = null, ?string $source = null, ?string $sourceRef = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?bool $whileInStock = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badge_assignments/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($badgeId)) {
            $apiParams['badge_id'] = $badgeId;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceRef)) {
            $apiParams['source_ref'] = $sourceRef;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
        }
        if (!is_null($whileInStock)) {
            $apiParams['while_in_stock'] = $whileInStock;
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
     * A label a shopper sees on a product — "Sale", "New", "Promotion": its
     * text per locale, a `tone` the storefront theme colours, a Solar `icon` and
     * a `priority` (lower shows first). It goes on a product three ways: by hand
     * or by another app through `badge_assignments`, each with an optional
     * window, and by its own `rules`. The products that show it right now are
     * `product_badges`, which every read and the search index carry. Called
     * `badges` in this API because a product's `label` is its name.
     *
     * Every column of `badges` is an exact-match query parameter, `order` sorts
     * by one column, and `limit`/`offset` page through `page.total`. A query key
     * that is NOT a column is dropped rather than refused, and the `filter`
     * object echoes the ones that were understood — that echo is the only way
     * to tell an unfiltered answer from an empty one. It reads rows exactly as
     * they are stored: no join is resolved, no jsonb value is unpacked.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $labels
     * @param ?ProductsBadgesListTone $tone
     * @param ?string $icon
     * @param ?int $priority
     * @param ?string $rules
     * @param ?RuleMatch $ruleMatch
     * @param ?bool $active
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $metadata
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $labels = null, ?ProductsBadgesListTone $tone = null, ?string $icon = null, ?int $priority = null, ?string $rules = null, ?RuleMatch $ruleMatch = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/badges'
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
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($tone)) {
            Client::appendQuery($apiQuery, 'tone', $tone, 'form', true, false);
        }
        if (!is_null($icon)) {
            Client::appendQuery($apiQuery, 'icon', $icon, 'form', true, false);
        }
        if (!is_null($priority)) {
            Client::appendQuery($apiQuery, 'priority', $priority, 'form', true, false);
        }
        if (!is_null($rules)) {
            Client::appendQuery($apiQuery, 'rules', $rules, 'form', true, false);
        }
        if (!is_null($ruleMatch)) {
            Client::appendQuery($apiQuery, 'rule_match', $ruleMatch, 'form', true, false);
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
        if (!is_null($metadata)) {
            Client::appendQuery($apiQuery, 'metadata', $metadata, 'form', true, false);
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
     * Creates one label and answers 201 with the stored row, including the id and
     * the timestamps the database filled in — a client never sends an id, it
     * reads one back and uses it in the path of every later call.
     *
     * A label a shopper sees on a product — "Sale", "New", "Promotion": its
     * text per locale, a `tone` the storefront theme colours, a Solar `icon` and
     * a `priority` (lower shows first). It goes on a product three ways: by hand
     * or by another app through `badge_assignments`, each with an optional
     * window, and by its own `rules`. The products that show it right now are
     * `product_badges`, which every read and the search index carry. Called
     * `badges` in this API because a product's `label` is its name.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $icon
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?int $priority
     * @param BadgesRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param ?mixed $rules
     * @param ?BadgesTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesCreate(string $code, ?bool $active = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $icon = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?int $priority = null, BadgesRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, mixed $rules = \Revenexx\Omitted::Value, ?BadgesTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/badges'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($icon !== \Revenexx\Omitted::Value) {
            $apiParams['icon'] = $icon;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($rules !== \Revenexx\Omitted::Value) {
            $apiParams['rules'] = $rules;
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
     * Works out which products show each label now — its rule, its assignments
     * inside their window, stock where a rule or an assignment asks for it —
     * and writes the difference. What the quarter-hourly `refresh-badges`
     * schedule runs: it opens and closes windows and follows stock. Labels are
     * taken one after another while the call's budget lasts, and a label's own
     * pass stops at that budget too; `done: false` hands back the `cursor` to
     * continue from (the label left unfinished, or the next one). The schedule
     * keeps no cursor: each tick starts one label further and wraps round, so
     * every label is reached. A label that fails is reported in its entry and
     * does not stop the others. A pass that moves nothing writes nothing.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesRecompute(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/badges/recompute'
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
     * The labels up to 500 products by id and 500 by SKU show right now, in one
     * call — what a cart, a product page or a listing tile reads. Each list is
     * sorted the way a tile shows it, lowest `priority` first and then by code,
     * and carries the text in the requested `locale` (else the tenant's label
     * locales, else the code). An inactive label is left out, and so is one whose
     * window ended even before the quarter-hourly pass removes it. A listing that
     * comes from the search index reads the codes there instead (`badges`,
     * `badge_labels`).
     *
     * @param string|\Revenexx\Omitted|null $locale
     * @param ?array $productIds
     * @param ?array $skus
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesResolve(string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, ?array $productIds = null, ?array $skus = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/badges/resolve'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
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
     * Deletes one label by id. It is a hard delete — the row is gone, and the
     * answer is a confirmation rather than a result to branch on.
     *
     * It takes what hangs off it: product labels (`badge_id`), label assignments
     * (`badge_id`) are deleted with it.
     *
     * An id no label of this tenant carries answers 404; there is no 409, because
     * every foreign key pointing at this entity resolves itself on delete rather
     * than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badges/{id}'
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
     * Reads one label by its id — the whole row, every column, as it is stored.
     *
     * A label a shopper sees on a product — "Sale", "New", "Promotion": its
     * text per locale, a `tone` the storefront theme colours, a Solar `icon` and
     * a `priority` (lower shows first). It goes on a product three ways: by hand
     * or by another app through `badge_assignments`, each with an optional
     * window, and by its own `rules`. The products that show it right now are
     * `product_badges`, which every read and the search index carry. Called
     * `badges` in this API because a product's `label` is its name.
     *
     * An id no label of this tenant carries answers 404, and so does one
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
    public function productsBadgesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badges/{id}'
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
     * Updates one label by id. A partial patch: the body names only the columns
     * to change and every column it leaves out keeps its current value, so there
     * is no read-modify-write and no way to blank a field by forgetting it.
     *
     * A label a shopper sees on a product — "Sale", "New", "Promotion": its
     * text per locale, a `tone` the storefront theme colours, a Solar `icon` and
     * a `priority` (lower shows first). It goes on a product three ways: by hand
     * or by another app through `badge_assignments`, each with an optional
     * window, and by its own `rules`. The products that show it right now are
     * `product_badges`, which every read and the search index carry. Called
     * `badges` in this API because a product's `label` is its name.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $icon
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?int $priority
     * @param BadgesRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param ?mixed $rules
     * @param ?BadgesTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $icon = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?int $priority = null, BadgesRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, mixed $rules = \Revenexx\Omitted::Value, ?BadgesTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badges/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($icon !== \Revenexx\Omitted::Value) {
            $apiParams['icon'] = $icon;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($rules !== \Revenexx\Omitted::Value) {
            $apiParams['rules'] = $rules;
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
     * Puts a label on up to 500 products by id and 500 by SKU, with an optional
     * window and an optional "while stocks last" — the call another app makes,
     * such as promotions while a promotion runs. One assignment per (label,
     * product, `source`, `source_ref`): a repeat with the same window changes
     * nothing and a changed window updates it, so the call is safe to retry —
     * also when two identical calls arrive at once. `replace: true` makes the
     * named products the complete set of that `source_ref` and takes the label
     * back from the others; a named product in the trash keeps its assignment.
     *
     * The labels every named product shows are worked out in the same call, so a
     * window that is already open shows at once. A window that opens later shows
     * from the quarter-hourly pass after it opens. When that pass fails, the
     * assignments are still stored and `effective` says so; the same call sent
     * again settles every named product. `while_in_stock` asks inventories (by
     * product id and SKU); when inventories does not answer, a product keeps what
     * it showed.
     *
     * @param string $id
     * @param ?array $productIds
     * @param ?bool $replace
     * @param ?array $skus
     * @param ?string $source
     * @param ?string $sourceRef
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?bool $whileInStock
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesAssign(string $id, ?array $productIds = null, ?bool $replace = null, ?array $skus = null, ?string $source = null, ?string $sourceRef = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?bool $whileInStock = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badges/{id}/assign'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
        }
        if (!is_null($replace)) {
            $apiParams['replace'] = $replace;
        }
        if (!is_null($skus)) {
            $apiParams['skus'] = $skus;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceRef)) {
            $apiParams['source_ref'] = $sourceRef;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
        }
        if (!is_null($whileInStock)) {
            $apiParams['while_in_stock'] = $whileInStock;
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
     * Counts how many products a label rule selects, with a sample of up to ten,
     * and WRITES NOTHING — the label editor's live count. Counted the way a
     * category rule preview counts (exact, or `capped` with a lower bound). An
     * `in_stock` condition is not asked of inventories here: the count is before
     * stock, and `stock_unchecked` says so.
     *
     * @param string $id
     * @param array $conditions
     * @param BadgeRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesRulesPreview(string $id, array $conditions, BadgeRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badges/{id}/rules/preview'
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
     * Removes the assignments of one `source` and `source_ref` for this label —
     * every one of them, or only those of the named products — and works out
     * again what those products show. A product the label's rule selects keeps
     * it. Safe to repeat: a second call finds nothing to remove.
     *
     * @param string $id
     * @param ?array $productIds
     * @param ?array $skus
     * @param ?string $source
     * @param ?string $sourceRef
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsBadgesUnassign(string $id, ?array $productIds = null, ?array $skus = null, ?string $source = null, ?string $sourceRef = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/badges/{id}/unassign'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
        }
        if (!is_null($skus)) {
            $apiParams['skus'] = $skus;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceRef)) {
            $apiParams['source_ref'] = $sourceRef;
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
     * One label a product shows RIGHT NOW — the effective set, worked out from
     * the label's rule and the assignments inside their window. Read-only:
     * written by the label passes alone (on an assignment, on a label write that
     * changes its rule, priority or state, and quarter-hourly), never by a
     * client. `source` says why it shows. The search index reads exactly this
     * set, ordered by `position`.
     *
     * Every column of `product_badges` is an exact-match query parameter, `order`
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
     * @param ?string $productId
     * @param ?string $badgeId
     * @param ?int $position
     * @param ?ProductsProductBadgesListSource $source
     * @param ?string $validUntil
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsProductBadgesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $productId = null, ?string $badgeId = null, ?int $position = null, ?ProductsProductBadgesListSource $source = null, ?string $validUntil = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/product_badges'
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
        if (!is_null($badgeId)) {
            Client::appendQuery($apiQuery, 'badge_id', $badgeId, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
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
     * Reads one product label by its id — the whole row, every column, as it is
     * stored.
     *
     * One label a product shows RIGHT NOW — the effective set, worked out from
     * the label's rule and the assignments inside their window. Read-only:
     * written by the label passes alone (on an assignment, on a label write that
     * changes its rule, priority or state, and quarter-hourly), never by a
     * client. `source` says why it shows. The search index reads exactly this
     * set, ordered by `position`.
     *
     * An id no product label of this tenant carries answers 404, and so does one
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
    public function productsProductBadgesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/product_badges/{id}'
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
