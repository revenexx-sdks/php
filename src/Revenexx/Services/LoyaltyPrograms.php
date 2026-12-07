<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\LoyaltyProgramsCreateKind;
use Revenexx\Enums\Holder;
use Revenexx\Enums\Period;
use Revenexx\Enums\Order;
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

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
        }

        if (!is_null($trashed)) {
            $apiParams['trashed'] = $trashed;
        }

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }

        if (!is_null($holder)) {
            $apiParams['holder'] = $holder;
        }

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }

        if (!is_null($period)) {
            $apiParams['period'] = $period;
        }

        if (!is_null($autoEnroll)) {
            $apiParams['auto_enroll'] = $autoEnroll;
        }

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }

        if (!is_null($memberCount)) {
            $apiParams['member_count'] = $memberCount;
        }

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }

        if (!is_null($deletedBy)) {
            $apiParams['deleted_by'] = $deletedBy;
        }

        if (!is_null($deletedById)) {
            $apiParams['deleted_by_id'] = $deletedById;
        }

        if (!is_null($trashBatch)) {
            $apiParams['trash_batch'] = $trashBatch;
        }

        if (!is_null($purgeBlockedReason)) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param LoyaltyProgramsCreateKind $kind
     * @param mixed $labels
     * @param ?bool $active
     * @param ?bool $autoEnroll
     * @param ?string $code
     * @param ?string $currency
     * @param ?string $description
     * @param ?string $externalId
     * @param ?mixed $externalRefs
     * @param ?Holder $holder
     * @param ?mixed $metadata
     * @param ?Period $period
     * @param ?mixed $sourceData
     * @param ?string $sourceSyncedAt
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsCreate(LoyaltyProgramsCreateKind $kind, mixed $labels, ?bool $active = null, ?bool $autoEnroll = null, ?string $code = null, ?string $currency = null, ?string $description = null, ?string $externalId = null, mixed $externalRefs = null, ?Holder $holder = null, mixed $metadata = null, ?Period $period = null, mixed $sourceData = null, ?string $sourceSyncedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs'
        );

        $apiParams = [];
        $apiParams['kind'] = $kind;
        $apiParams['labels'] = $labels;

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
        $apiParams['description'] = $description;
        $apiParams['external_id'] = $externalId;

        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }

        if (!is_null($holder)) {
            $apiParams['holder'] = $holder;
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
        $apiParams['source_synced_at'] = $sourceSyncedAt;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Every programme in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsEmptyTrash(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs/trash/empty'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * What the nightly purge does, callable by hand: every programme in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsPurge(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/programs/trash/purge'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @param ?bool $active
     * @param ?bool $autoEnroll
     * @param ?string $code
     * @param ?string $currency
     * @param ?string $description
     * @param ?string $externalId
     * @param ?mixed $externalRefs
     * @param ?Holder $holder
     * @param ?LoyaltyProgramsCreateKind $kind
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?Period $period
     * @param ?mixed $sourceData
     * @param ?string $sourceSyncedAt
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsUpdate(string $id, ?bool $active = null, ?bool $autoEnroll = null, ?string $code = null, ?string $currency = null, ?string $description = null, ?string $externalId = null, mixed $externalRefs = null, ?Holder $holder = null, ?LoyaltyProgramsCreateKind $kind = null, mixed $labels = null, mixed $metadata = null, ?Period $period = null, mixed $sourceData = null, ?string $sourceSyncedAt = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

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
        $apiParams['description'] = $description;
        $apiParams['external_id'] = $externalId;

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
        $apiParams['source_synced_at'] = $sourceSyncedAt;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $id],
            '/v1/loyalty/programs/{id}/checklist'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $id],
            '/v1/loyalty/programs/{id}/figures'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @param ?Order $order
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsNearNextTier(string $id, ?string $period = null, ?float $gap = null, ?int $limit = null, ?int $offset = null, ?Order $order = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}/near-next-tier'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($period)) {
            $apiParams['period'] = $period;
        }

        if (!is_null($gap)) {
            $apiParams['gap'] = $gap;
        }

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Opens one agreement per active member for the year (default: this year),
     * each with its base derived from last year. Members who already have one
     * keep it.
     *
     * @param string $id
     * @param ?string $period
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsOpenPeriod(string $id, ?string $period = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}/open-period'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($period)) {
            $apiParams['period'] = $period;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $id],
            '/v1/loyalty/programs/{id}/preview'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($period)) {
            $apiParams['period'] = $period;
        }

        if (!is_null($gap)) {
            $apiParams['gap'] = $gap;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Clears the trash marks on the programme. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsRestore(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}/restore'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Switches the programme on and says in words what happens now (members
     * collect from now on; a turnover bonus needs its year opened). Refused while
     * the checklist has a blocking item. Starting a running programme changes
     * nothing and says so.
     *
     * @param string $id
     * @param array $data
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyProgramsStart(string $id, array $data): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/loyalty/programs/{id}/start'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        if (!is_null($lang)) {
            $apiParams['lang'] = $lang;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($to)) {
            $apiParams['to'] = $to;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
