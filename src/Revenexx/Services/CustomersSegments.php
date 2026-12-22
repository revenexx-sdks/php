<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CustomersSegmentMembersListSource;
use Revenexx\Enums\SegmentMemberSource;
use Revenexx\Enums\RuleMatch;
use Revenexx\Enums\CustomersSegmentsListMemberType;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\SegmentRuleMatch;
use Revenexx\Enums\SegmentRulePreviewRequestRuleMatch;
use Revenexx\Enums\SegmentRulePreviewRequestTarget;

class CustomersSegments extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One organization inside one segment, plus the record of how it got there:
     * `source: "manual"` for a company somebody put in, `source: "rule"` for one
     * the rule engine matched. That distinction is what lets a recompute rewrite
     * its own rows and leave every hand-picked one alone. The membership rows
     * themselves — the answer to "which companies are in this segment"
     * (`segment_id`) and to "which segments is this company in"
     * (`organization_id`). Paged with `limit`/`offset`/`order`.
     *
     * @param ?string $id
     * @param ?string $segmentId
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?CustomersSegmentMembersListSource $source
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentMembersList(?string $id = null, ?string $segmentId = null, ?string $organizationId = null, ?string $contactId = null, ?CustomersSegmentMembersListSource $source = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/segment_members'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($segmentId)) {
            Client::appendQuery($apiQuery, 'segment_id', $segmentId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * One organization inside one segment, plus the record of how it got there:
     * `source: "manual"` for a company somebody put in, `source: "rule"` for one
     * the rule engine matched. That distinction is what lets a recompute rewrite
     * its own rows and leave every hand-picked one alone. Adds a company to a
     * segment BY HAND. The row is `source: "manual"`, which is what protects it:
     * a rule recompute rewrites the rule-derived rows of that segment and never
     * touches this one. A create cannot omit `segment_id` and `organization_id`;
     * everything else is optional or defaulted by the database. Two rows of this
     * tenant may not share the combination of `segment_id` + `organization_id`
     * (while contact_id IS NULL) or the combination of `segment_id` +
     * `contact_id` (while contact_id IS NOT NULL).
     *
     * @param string $organizationId
     * @param string $segmentId
     * @param ?string $createdAt
     * @param ?SegmentMemberSource $source
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentMembersCreate(string $organizationId, string $segmentId, ?string $createdAt = null, ?SegmentMemberSource $source = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/segment_members'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        $apiParams['organization_id'] = $organizationId;
        $apiParams['segment_id'] = $segmentId;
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
     * One organization inside one segment, plus the record of how it got there:
     * `source: "manual"` for a company somebody put in, `source: "rule"` for one
     * the rule engine matched. That distinction is what lets a recompute rewrite
     * its own rows and leave every hand-picked one alone. Takes the company out
     * of the segment. If the segment carries rules and the company still matches
     * them, the next recompute puts it back; remove it from the rule, not from
     * the list. Nothing else in this app points at it, so nothing else goes with
     * it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentMembersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segment_members/{id}'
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
     * One organization inside one segment, plus the record of how it got there:
     * `source: "manual"` for a company somebody put in, `source: "rule"` for one
     * the rule engine matched. That distinction is what lets a recompute rewrite
     * its own rows and leave every hand-picked one alone. One membership row by
     * id, with the `source` that says how it came about.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentMembersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segment_members/{id}'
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
     * One organization inside one segment, plus the record of how it got there:
     * `source: "manual"` for a company somebody put in, `source: "rule"` for one
     * the rule engine matched. That distinction is what lets a recompute rewrite
     * its own rows and leave every hand-picked one alone. A partial update. In
     * practice there is little to change — a membership is a pair of ids — so
     * this exists for the `source` correction rather than as the normal path. Two
     * rows of this tenant may not share the combination of `segment_id` +
     * `organization_id` (while contact_id IS NULL) or the combination of
     * `segment_id` + `contact_id` (while contact_id IS NOT NULL).
     *
     * @param string $id
     * @param ?string $organizationId
     * @param ?string $segmentId
     * @param ?SegmentMemberSource $source
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentMembersUpdate(string $id, ?string $organizationId = null, ?string $segmentId = null, ?SegmentMemberSource $source = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segment_members/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($segmentId)) {
            $apiParams['segment_id'] = $segmentId;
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
     * A segment is a named group of ORGANIZATIONS — never of people — built
     * by hand, by rule, or both at once. It is what a price list, a campaign or a
     * shipping option is pointed at when the answer is "these customers, not
     * those". Every segment this tenant keeps, with its stored rules. Any column
     * filters and the page is `limit`/`offset`/`order`. Which companies are
     * actually IN one is `segment_members`, because the rule half is materialized
     * rather than evaluated on read.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?int $position
     * @param ?bool $active
     * @param ?RuleMatch $ruleMatch
     * @param ?CustomersSegmentsListMemberType $memberType
     * @param ?string $rulesComputedAt
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?Trashed $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsList(?string $id = null, ?string $code = null, ?int $position = null, ?bool $active = null, ?RuleMatch $ruleMatch = null, ?CustomersSegmentsListMemberType $memberType = null, ?string $rulesComputedAt = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null, ?string $createdAt = null, ?string $updatedAt = null, ?Trashed $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/segments'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($ruleMatch)) {
            Client::appendQuery($apiQuery, 'rule_match', $ruleMatch, 'form', true, false);
        }
        if (!is_null($memberType)) {
            Client::appendQuery($apiQuery, 'member_type', $memberType, 'form', true, false);
        }
        if (!is_null($rulesComputedAt)) {
            Client::appendQuery($apiQuery, 'rules_computed_at', $rulesComputedAt, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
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
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * A segment is a named group of ORGANIZATIONS — never of people — built
     * by hand, by rule, or both at once. It is what a price list, a campaign or a
     * shipping option is pointed at when the answer is "these customers, not
     * those". Creates the group. Rules are optional: leave them out for a
     * hand-picked list, or store a rule document and let the recompute keep the
     * membership up to date. The `code` is what other apps point at, so pick it
     * deliberately. `code` is the only field a create cannot omit; everything
     * else is optional or defaulted by the database. Two rows of this tenant may
     * not share `code` or `external_id` (while external_id IS NOT NULL).
     *
     * @param ?bool $active
     * @param ?string $code
     * @param ?string $createdAt
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param SegmentRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param array|\Revenexx\Omitted|null $rules
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsCreate(?bool $active = null, ?string $code = null, ?string $createdAt = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, SegmentRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $rules = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/segments'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($rules !== \Revenexx\Omitted::Value) {
            $apiParams['rules'] = $rules;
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
     * Same sync as the single-segment recompute, applied to every segment with
     * non-null rules. A failing segment is reported in its result entry instead
     * of aborting the run. The run shares one budget: a segment that does not fit
     * reports done:false (or skipped:true) and keeps rules_computed_at null, so
     * the next call resumes it from its own data. Repeat until the top-level done
     * is true.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsRulesRecomputeAll(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/segments/rules/recompute-all'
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
     * Deletes every segment in the trash for good, oldest first and at most fifty
     * per call, each checked on its own exactly like a second DELETE. A segment
     * an active price list or promotion still names stays in the trash and is
     * listed with the reason; the rest go. POST again while `more` is true. An
     * administrator's right, never a buyer's.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsTrashEmpty(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/segments/trash/empty'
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
     * A segment is a named group of ORGANIZATIONS — never of people — built
     * by hand, by rule, or both at once. It is what a price list, a campaign or a
     * shipping option is pointed at when the answer is "these customers, not
     * those". The first DELETE moves the segment to the trash. Nothing is refused
     * there: its memberships stay but stop applying, its rules are no longer
     * recomputed, its market assignment stays, and its `code` stays reserved, so
     * a restore loses nothing. The answer warns, with counts, about the members,
     * and about the price lists and promotions that name the code. A second
     * DELETE on a segment already in the trash deletes it for good, with its
     * memberships — refused while an ACTIVE price list or an ACTIVE promotion
     * still names its code. An app that does not answer blocks too; an app the
     * tenant has not installed blocks nothing. The daily purge runs the same
     * delete once the tenant's trash retention has run out.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segments/{id}'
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
     * A segment is a named group of ORGANIZATIONS — never of people — built
     * by hand, by rule, or both at once. It is what a price list, a campaign or a
     * shipping option is pointed at when the answer is "these customers, not
     * those". One segment by id, including the rule document it carries. A
     * segment with no rules is hand-picked and completely valid.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segments/{id}'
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
     * A segment is a named group of ORGANIZATIONS — never of people — built
     * by hand, by rule, or both at once. It is what a price list, a campaign or a
     * shipping option is pointed at when the answer is "these customers, not
     * those". A partial update — send only what changes. Editing the rules does
     * NOT re-evaluate them: that is `POST
     * /customers/segments/{segment_id}/rules/recompute`, so a half-typed rule
     * never silently empties a live segment. Two rows of this tenant may not
     * share `code` or `external_id` (while external_id IS NOT NULL).
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param SegmentRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param array|\Revenexx\Omitted|null $rules
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsUpdate(string $id, ?bool $active = null, ?string $code = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, SegmentRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $rules = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segments/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($rules !== \Revenexx\Omitted::Value) {
            $apiParams['rules'] = $rules;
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
     * Brings a segment back from the trash. Its memberships, its market
     * assignment and every price list or promotion naming its code apply again as
     * they did, because nothing was changed when it went. Needs the same right as
     * the delete.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/segments/{id}/restore'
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
     * A dry run: it answers how many organizations the rule would select, with a
     * handful of them by name, and writes nothing at all. Evaluates the rule
     * document in the REQUEST BODY (not the stored segments.rules), so the
     * cockpit can preview an unsaved rule. Costs a single count query for the
     * common single-query rule; 'any' rules and rules repeating a column are
     * combined in the app and capped at 5000 ids, in which case 'capped' is true
     * and 'count' is a LOWER bound. Membership is never touched.
     *
     * @param string $segmentId
     * @param array $conditions
     * @param SegmentRulePreviewRequestRuleMatch|\Revenexx\Omitted|null $ruleMatch
     * @param SegmentRulePreviewRequestTarget|\Revenexx\Omitted|null $target
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsRulesPreview(string $segmentId, array $conditions, SegmentRulePreviewRequestRuleMatch|\Revenexx\Omitted|null $ruleMatch = \Revenexx\Omitted::Value, SegmentRulePreviewRequestTarget|\Revenexx\Omitted|null $target = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{segment_id}'],
            [\rawurlencode(Client::simpleValue($segmentId, false, false))],
            '/v1/customers/segments/{segment_id}/rules/preview'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['conditions'] = $conditions;
        if ($ruleMatch !== \Revenexx\Omitted::Value) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if ($target !== \Revenexx\Omitted::Value) {
            $apiParams['target'] = $target;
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
     * Evaluates segments.rules (NOT the request body), then inserts the newly
     * matching organizations as source='rule' rows and deletes the rule rows that
     * no longer match. Manual (source='manual') memberships are never inserted,
     * deleted or shadowed. Bounded by a wall-clock budget below the gateway's
     * upstream timeout: when 'done' is false, POST again with the returned
     * 'cursor' until it is true. added/removed/processed count THIS call only.
     * Omitting 'cursor' resumes an unfinished pass and starts a fresh one after a
     * completed pass; an explicit null always restarts.
     * segments.rules_computed_at is stamped only when the pass completes.
     *
     * @param string $segmentId
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersSegmentsRulesRecompute(string $segmentId, string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{segment_id}'],
            [\rawurlencode(Client::simpleValue($segmentId, false, false))],
            '/v1/customers/segments/{segment_id}/rules/recompute'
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
}
