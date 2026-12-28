<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\LoyaltyProgramWriteKind;
use Revenexx\Enums\LoyaltyProgramWriteHolder;
use Revenexx\Enums\LoyaltyProgramWritePeriod;
use Revenexx\Enums\LoyaltyProgramPatchHolder;
use Revenexx\Enums\LoyaltyProgramPatchKind;
use Revenexx\Enums\LoyaltyProgramPatchPeriod;
use Revenexx\Enums\LoyaltyProgramsNearNextTierOrder;
use Revenexx\Enums\Lang;

class LoyaltyPrograms extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every programme of this tenant. Filter `?kind=turnover_bonus` for the B2B
     * bonus programmes, `?active=true` for those running.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $id
     * @param ?string $code
     * @param ?string $description
     * @param ?string $kind
     * @param ?string $holder
     * @param ?string $currency
     * @param ?string $period
     * @param ?string $autoEnroll
     * @param ?string $active
     * @param ?string $memberCount
     * @param ?string $externalId
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeBlockedReason
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $id = null, ?string $code = null, ?string $description = null, ?string $kind = null, ?string $holder = null, ?string $currency = null, ?string $period = null, ?string $autoEnroll = null, ?string $active = null, ?string $memberCount = null, ?string $externalId = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeBlockedReason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs'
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
        if (!is_null($holder)) {
            Client::appendQuery($apiQuery, 'holder', $holder, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($period)) {
            Client::appendQuery($apiQuery, 'period', $period, 'form', true, false);
        }
        if (!is_null($autoEnroll)) {
            Client::appendQuery($apiQuery, 'auto_enroll', $autoEnroll, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($memberCount)) {
            Client::appendQuery($apiQuery, 'member_count', $memberCount, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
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
     * Creates a programme. `labels` and `kind` are required, and a `points`
     * programme needs a `holder`; a `turnover_bonus` programme defaults to
     * `organization` and `calendar_year`. Without a `code` one is made from the
     * name. The currency defaults to `EUR`, and the programme is switched off
     * unless `active` is true. A code that is taken is refused with 409
     * `code_taken`, or `in_trash` when a programme in the trash holds it.
     *
     * @param LoyaltyProgramWriteKind $kind
     * @param mixed $labels
     * @param ?bool $active
     * @param ?bool $autoEnroll
     * @param ?string $code
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?LoyaltyProgramWriteHolder $holder
     * @param ?mixed $metadata
     * @param ?LoyaltyProgramWritePeriod $period
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsCreate(LoyaltyProgramWriteKind $kind, mixed $labels, ?bool $active = null, ?bool $autoEnroll = null, ?string $code = null, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, ?LoyaltyProgramWriteHolder $holder = null, mixed $metadata = null, ?LoyaltyProgramWritePeriod $period = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($autoEnroll)) {
            $apiParams['auto_enroll'] = $autoEnroll;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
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
        if (!is_null($holder)) {
            $apiParams['holder'] = $holder;
        }
        $apiParams['kind'] = $kind;
        $apiParams['labels'] = $labels;
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($period)) {
            $apiParams['period'] = $period;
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
     * Every programme in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs/trash/empty'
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
     * What the nightly purge does, callable by hand: every programme in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs/trash/purge'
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
     * The first DELETE moves the programme into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. A
     * programme with members or agreements is refused (`trash_blocked`, blocker
     * `has_members`) — deactivate it instead. Its tiers and rewards go into the
     * trash with it and come back with it. A DELETE on a programme already in the
     * trash deletes it for good — refused while something still needs it, and
     * not for a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}'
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
     * Returns one programme. A programme in the trash is still returned, with
     * `deleted_at` set. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}'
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
     * Changes the fields the body names. `kind` and `holder` cannot change (400
     * `kind_fixed`), and `member_count` is ignored. Switching the programme on
     * runs the same checks as the start operation and is refused with 422
     * `no_tiers` or `not_ready`. A code that is taken answers 409 `code_taken`. A
     * record in the trash is refused with 409 `in_trash`.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?bool $autoEnroll
     * @param ?string $code
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?LoyaltyProgramPatchHolder $holder
     * @param ?LoyaltyProgramPatchKind $kind
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?LoyaltyProgramPatchPeriod $period
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsUpdate(string $id, ?bool $active = null, ?bool $autoEnroll = null, ?string $code = null, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, ?LoyaltyProgramPatchHolder $holder = null, ?LoyaltyProgramPatchKind $kind = null, mixed $labels = null, mixed $metadata = null, ?LoyaltyProgramPatchPeriod $period = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($autoEnroll)) {
            $apiParams['auto_enroll'] = $autoEnroll;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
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
        if (!is_null($holder)) {
            $apiParams['holder'] = $holder;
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
        if (!is_null($period)) {
            $apiParams['period'] = $period;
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
     * "Startklar?": one item per thing a running programme needs — kind and
     * participants, currency, an active tier, a threshold above the entry tier, a
     * bonus percentage on every turnover tier, rewards for a points programme,
     * members or enrolment by first order, the bonus year. `state` is `ok`,
     * `error` (blocks the start), `warning` (does not block) or `unknown`; an
     * unset value is never `ok`. Every gap carries one `action` `{ label, route
     * }` to the form that fills it. Texts in the caller's language. The start
     * route refuses with the same blocking items.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsChecklist(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/checklist'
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
     * Active members per tier, the highest tier first and members without a tier
     * last, each with its share; the total is a `footer` row. No active member
     * answers no rows.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsFigures(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/figures'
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
     * The same reading as the preview, as rows: every holder whose distance to
     * the next tier is within the gap, closest first (`order=gap.asc`, the
     * default); `order=figure.desc` puts the biggest first. The source an
     * audience reads for "just below the next tier" — the company or the
     * person, its figure, the next tier and what is missing.
     *
     * @param string $id
     * @param ?string $period
     * @param ?float $gap
     * @param ?int $limit
     * @param ?int $offset
     * @param ?LoyaltyProgramsNearNextTierOrder $order
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsNearNextTier(string $id, ?string $period = null, ?float $gap = null, ?int $limit = null, ?int $offset = null, ?LoyaltyProgramsNearNextTierOrder $order = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/near-next-tier'
        );

        $apiQuery = [];
        if (!is_null($period)) {
            Client::appendQuery($apiQuery, 'period', $period, 'form', true, false);
        }
        if (!is_null($gap)) {
            Client::appendQuery($apiQuery, 'gap', $gap, 'form', true, false);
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
     * Opens one agreement per active member for the year (default: this year),
     * each with its base derived from last year. Members who already have one
     * keep it.
     *
     * @param string $id
     * @param ?string $period
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsOpenPeriod(string $id, ?string $period = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/open-period'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($period)) {
            $apiParams['period'] = $period;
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
     * Reads the shop's credited orders of the programme's window from the orders
     * app — one calendar year, or for a points programme measuring over the
     * last twelve months or over all time that window — adds them up per holder
     * (the company of a company programme, the person of a person programme) and
     * puts every holder against the tier ladder with the arithmetic the running
     * programme uses. Turnover counts for a turnover bonus, points (per order:
     * net turnover × the tenant's points rate, floored, no multipliers) for a
     * points programme; an order with no net turnover counts for nothing, and
     * every completed return takes back its share of its order. A tier measured
     * against last year takes each company's base as an agreement opened today
     * would: last year's closed agreement, else last year's completed orders; a
     * company without any reaches only the entry tier. Answers in the caller's
     * language: `tiers` as bar rows (holders per tier, the threshold and what
     * customers get in `sub`), `summary` as label → sentence pairs (the
     * programme explained in customer language, the basis, the expected cost, the
     * holders just below the next tier). Writes nothing — no membership, no
     * agreement. `basis.partial` says the read stopped at its page cap and the
     * figures are a lower bound.
     *
     * @param string $id
     * @param ?string $period
     * @param ?float $gap
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsPreview(string $id, ?string $period = null, ?float $gap = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/preview'
        );

        $apiQuery = [];
        if (!is_null($period)) {
            Client::appendQuery($apiQuery, 'period', $period, 'form', true, false);
        }
        if (!is_null($gap)) {
            Client::appendQuery($apiQuery, 'gap', $gap, 'form', true, false);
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
     * Clears the trash marks on the programme. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/restore'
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
     * Switches the programme on and says in words what happens now (members
     * collect from now on; a turnover bonus needs its year opened). Refused while
     * the checklist has a blocking item. Starting a running programme changes
     * nothing and says so.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsStart(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/programs/{id}/start'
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
     * For the Cockpit's marketing start page „Was steht an?“: the programmes
     * switched on and outside the trash, their active members and — where a
     * points programme exists — the points earned this month (orders and
     * awards) as KPIs; yearly bonuses calculated and waiting for approval as
     * something that needs attention. Reads only; not cut by market. Plain
     * strings in the language of `lang` or Accept-Language (de unless en).
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/summary'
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
}
