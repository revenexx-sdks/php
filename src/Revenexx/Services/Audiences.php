<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\AudienceWriteKind;
use Revenexx\Enums\AudienceWriteRuleMatch;
use Revenexx\Enums\AudiencePatchKind;
use Revenexx\Enums\AudiencePatchRuleMatch;
use Revenexx\Enums\AudiencePreviewRequestRuleMatch;
use Revenexx\Enums\Lang;

class Audiences extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every audience of this tenant, active and static, with its member count and
     * how many of them someone may write to.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $id
     * @param ?string $code
     * @param ?string $description
     * @param ?string $kind
     * @param ?string $ruleMatch
     * @param ?string $active
     * @param ?string $memberCount
     * @param ?string $eligibleCount
     * @param ?string $rulesSummary
     * @param ?string $recomputeState
     * @param ?string $recomputeError
     * @param ?string $frozenFromId
     * @throws RevenexxException
     * @return array
     */
    public function audiencesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $id = null, ?string $code = null, ?string $description = null, ?string $kind = null, ?string $ruleMatch = null, ?string $active = null, ?string $memberCount = null, ?string $eligibleCount = null, ?string $rulesSummary = null, ?string $recomputeState = null, ?string $recomputeError = null, ?string $frozenFromId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/audiences'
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
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($ruleMatch)) {
            Client::appendQuery($apiQuery, 'rule_match', $ruleMatch, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($memberCount)) {
            Client::appendQuery($apiQuery, 'member_count', $memberCount, 'form', true, false);
        }
        if (!is_null($eligibleCount)) {
            Client::appendQuery($apiQuery, 'eligible_count', $eligibleCount, 'form', true, false);
        }
        if (!is_null($rulesSummary)) {
            Client::appendQuery($apiQuery, 'rules_summary', $rulesSummary, 'form', true, false);
        }
        if (!is_null($recomputeState)) {
            Client::appendQuery($apiQuery, 'recompute_state', $recomputeState, 'form', true, false);
        }
        if (!is_null($recomputeError)) {
            Client::appendQuery($apiQuery, 'recompute_error', $recomputeError, 'form', true, false);
        }
        if (!is_null($frozenFromId)) {
            Client::appendQuery($apiQuery, 'frozen_from_id', $frozenFromId, 'form', true, false);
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
     * Creates an audience, `active` unless `kind` says `static`. A new one has no
     * members: an active one gets them when it is recomputed, a static one by
     * import or by hand. Without `code` one is made from the name in `labels`,
     * and without both the call is refused with 400 `invalid_audience`. A `code`
     * you choose that is taken is refused with 409 `code_taken`, or `in_trash`
     * when the audience holding it is in the trash.
     *
     * @param ?bool $active
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?AudienceWriteKind $kind
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?AudienceWriteRuleMatch $ruleMatch
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesCreate(?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, ?AudienceWriteKind $kind = null, mixed $labels = null, mixed $metadata = null, ?AudienceWriteRuleMatch $ruleMatch = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/audiences'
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
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($ruleMatch)) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if (!is_null($sourceData)) {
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
     * What the hourly schedule runs, by hand: every active audience, unfinished
     * passes first, one shared budget. One audience failing does not stop the
     * others.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRecomputeAll(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/audiences/recompute-all'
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
     * Every audience in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/audiences/trash/empty'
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
     * What the nightly purge does, callable by hand: every audience in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/audiences/trash/purge'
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
     * The first DELETE moves the audience into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. An
     * audience another audience asks for members of is refused (`trash_blocked`,
     * blocker `audience_in_use` with `audience_ids`) — change their rules
     * first. Its rules and members stay with it. A DELETE on a audience already
     * in the trash deletes it for good — refused while something still needs
     * it, and not for a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}'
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
     * Returns one audience with its kind, its rule match, its member counts and
     * the state of its last recompute. An audience in the trash is returned too,
     * with `deleted_at` set. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}'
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
     * Changes the fields the body names. `kind` and `code` cannot change (409
     * `kind_immutable`, `code_immutable`), and calculated fields such as the
     * counts are ignored. A new `rule_match`, or switching an active audience
     * back on, makes it due for a recompute. A body with nothing to change is
     * refused with 400 `empty_update`, and an audience in the trash with 409
     * `in_trash`.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?AudiencePatchKind $kind
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?AudiencePatchRuleMatch $ruleMatch
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, ?AudiencePatchKind $kind = null, mixed $labels = null, mixed $metadata = null, ?AudiencePatchRuleMatch $ruleMatch = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}'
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
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($ruleMatch)) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if (!is_null($sourceData)) {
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
     * Creates a static audience holding exactly who is in the active one now, so
     * a big send's list does not move. Chunked: an unfinished copy answers `done:
     * false` with the new audience's id, and a call naming it in `target_id`
     * continues.
     *
     * @param string $id
     * @param ?string $code
     * @param ?string $description
     * @param ?array $labels
     * @param ?string $targetId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesFreeze(string $id, ?string $code = null, ?string $description = null, ?array $labels = null, ?string $targetId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/freeze'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($targetId)) {
            $apiParams['target_id'] = $targetId;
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
     * Evaluates the stored rules — or a candidate tree sent in `rules`, for a
     * form not yet saved — over the tenant's contacts and counts the matches.
     * Bounded by a short budget: when the population does not fit, the answer
     * says how many were examined and estimates the rest. Nothing is written.
     *
     * @param string $id
     * @param ?AudiencePreviewRequestRuleMatch $ruleMatch
     * @param ?array $rules
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesPreview(string $id, ?AudiencePreviewRequestRuleMatch $ruleMatch = null, ?array $rules = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/preview'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($ruleMatch)) {
            $apiParams['rule_match'] = $ruleMatch;
        }
        if (!is_null($rules)) {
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
     * The reach of one audience in the shape of `audiences.members.reach`, plus
     * what its page shows: `kpis` (Erreichbar per Mail first, then members and
     * the ones not yet reachable), `rule_sentence` (the rule as one sentence),
     * `rows` for a panel and `checks` (a warning with a link when nobody is
     * reachable). Texts follow Accept-Language (de or en). An audience in the
     * trash answers too.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesReach(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/reach'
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
     * Evaluates the rules over the tenant's contacts and writes who joined and
     * who left, for as long as the tenant's budget allows. An unfinished pass
     * answers `done: false` and continues on the next call. `restart: true` drops
     * an unfinished pass and starts over.
     *
     * @param string $id
     * @param ?bool $restart
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRecompute(string $id, ?bool $restart = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/recompute'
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
     * Clears the trash marks on the audience. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/restore'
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
     * „Verwendet in“: campaigns naming the audience in `audience_ids` (or
     * `audience_id`), mails addressed to it, and journeys entering people by it
     * or adding them to it — read from those apps with the caller's identity.
     * An app that is not installed contributes nothing; one that did not answer
     * is named in `unverifiable`, so the list may be incomplete. `rows` are ready
     * for a panel, in the language of Accept-Language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesUsage(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/usage'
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
     * For the Cockpit's marketing start page „Was steht an?“: the switched-on
     * audiences outside the trash as a KPI (how many update themselves, how many
     * are fixed lists), and as something that needs attention the audiences whose
     * last recompute failed and those with members of whom nobody may get
     * marketing mail — named up to three, counted beyond. Read from the counts
     * of the last recompute. Plain strings in the language of `lang` or
     * Accept-Language (de unless en). The `from`/`to` window the start page sends
     * is accepted and has no effect: an audience has no date to plan.
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function audiencesSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/summary'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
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
     * Lists the closed lists this app works with, such as audience kinds, rule
     * subjects and operators, each with its name and title. Read one by name for
     * its values.
     *
     * @throws RevenexxException
     * @return array
     */
    public function audiencesVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/vocabularies'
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
     * Returns one list with its values in display order, each with a key, a title
     * and a display tone. The `subjects` list also says which operators each
     * subject takes. An unknown name answers 404.
     *
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function audiencesVocabulariesGet(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/audiences/vocabularies/{name}'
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
