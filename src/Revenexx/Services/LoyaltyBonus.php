<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\BonusAgreementPatchTurnoverSource;

class LoyaltyBonus extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?organization_id=`, `?period=2026`, `?state=calculated` for the
     * year-end queue.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $programId
     * @param ?string $membershipId
     * @param ?string $organizationId
     * @param ?string $period
     * @param ?string $periodStart
     * @param ?string $periodEnd
     * @param ?string $baseSource
     * @param ?string $turnoverSource
     * @param ?string $reachedTierId
     * @param ?string $reachedTierCode
     * @param ?string $projectedTierCode
     * @param ?string $currency
     * @param ?string $state
     * @param ?string $receivablesCleared
     * @param ?string $receivablesCheckedBy
     * @param ?string $forfeitReason
     * @param ?string $documentRef
     * @param ?string $payoutRef
     * @param ?string $approvedBy
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $programId = null, ?string $membershipId = null, ?string $organizationId = null, ?string $period = null, ?string $periodStart = null, ?string $periodEnd = null, ?string $baseSource = null, ?string $turnoverSource = null, ?string $reachedTierId = null, ?string $reachedTierCode = null, ?string $projectedTierCode = null, ?string $currency = null, ?string $state = null, ?string $receivablesCleared = null, ?string $receivablesCheckedBy = null, ?string $forfeitReason = null, ?string $documentRef = null, ?string $payoutRef = null, ?string $approvedBy = null, ?string $externalId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/bonus-agreements'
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
        if (!is_null($programId)) {
            Client::appendQuery($apiQuery, 'program_id', $programId, 'form', true, false);
        }
        if (!is_null($membershipId)) {
            Client::appendQuery($apiQuery, 'membership_id', $membershipId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($period)) {
            Client::appendQuery($apiQuery, 'period', $period, 'form', true, false);
        }
        if (!is_null($periodStart)) {
            Client::appendQuery($apiQuery, 'period_start', $periodStart, 'form', true, false);
        }
        if (!is_null($periodEnd)) {
            Client::appendQuery($apiQuery, 'period_end', $periodEnd, 'form', true, false);
        }
        if (!is_null($baseSource)) {
            Client::appendQuery($apiQuery, 'base_source', $baseSource, 'form', true, false);
        }
        if (!is_null($turnoverSource)) {
            Client::appendQuery($apiQuery, 'turnover_source', $turnoverSource, 'form', true, false);
        }
        if (!is_null($reachedTierId)) {
            Client::appendQuery($apiQuery, 'reached_tier_id', $reachedTierId, 'form', true, false);
        }
        if (!is_null($reachedTierCode)) {
            Client::appendQuery($apiQuery, 'reached_tier_code', $reachedTierCode, 'form', true, false);
        }
        if (!is_null($projectedTierCode)) {
            Client::appendQuery($apiQuery, 'projected_tier_code', $projectedTierCode, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($receivablesCleared)) {
            Client::appendQuery($apiQuery, 'receivables_cleared', $receivablesCleared, 'form', true, false);
        }
        if (!is_null($receivablesCheckedBy)) {
            Client::appendQuery($apiQuery, 'receivables_checked_by', $receivablesCheckedBy, 'form', true, false);
        }
        if (!is_null($forfeitReason)) {
            Client::appendQuery($apiQuery, 'forfeit_reason', $forfeitReason, 'form', true, false);
        }
        if (!is_null($documentRef)) {
            Client::appendQuery($apiQuery, 'document_ref', $documentRef, 'form', true, false);
        }
        if (!is_null($payoutRef)) {
            Client::appendQuery($apiQuery, 'payout_ref', $payoutRef, 'form', true, false);
        }
        if (!is_null($approvedBy)) {
            Client::appendQuery($apiQuery, 'approved_by', $approvedBy, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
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
     * Enrols the company if needed, freezes the programme tiers against the base,
     * and reads the year so far from orders. Without `base_turnover` the base is
     * last year: the previous agreement, else last year completed orders.
     *
     * @param string $organizationId
     * @param string $programId
     * @param ?float $baseTurnover
     * @param ?string $contactId
     * @param ?string $documentRef
     * @param ?string $period
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusCreate(string $organizationId, string $programId, ?float $baseTurnover = null, ?string $contactId = null, ?string $documentRef = null, ?string $period = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/bonus-agreements'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseTurnover)) {
            $apiParams['base_turnover'] = $baseTurnover;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($documentRef)) {
            $apiParams['document_ref'] = $documentRef;
        }
        $apiParams['organization_id'] = $organizationId;
        if (!is_null($period)) {
            $apiParams['period'] = $period;
        }
        $apiParams['program_id'] = $programId;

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
     * Returns one bonus agreement with its base, its frozen tiers, its state and
     * the figures last computed (`computed_at`). Use the progress operation for
     * the figures as of today. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}'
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
     * Changing the base re-prices the frozen tiers; only while the year runs.
     * Everything else on an agreement is kept by this app.
     *
     * @param string $id
     * @param ?float $baseTurnover
     * @param string|\Revenexx\Omitted|null $documentRef
     * @param ?mixed $metadata
     * @param ?BonusAgreementPatchTurnoverSource $turnoverSource
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusUpdate(string $id, ?float $baseTurnover = null, string|\Revenexx\Omitted|null $documentRef = \Revenexx\Omitted::Value, mixed $metadata = null, ?BonusAgreementPatchTurnoverSource $turnoverSource = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseTurnover)) {
            $apiParams['base_turnover'] = $baseTurnover;
        }
        if ($documentRef !== \Revenexx\Omitted::Value) {
            $apiParams['document_ref'] = $documentRef;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($turnoverSource)) {
            $apiParams['turnover_source'] = $turnoverSource;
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
     * Approves a calculated bonus and records who approved it and when. Unless
     * the shop settings waive it, `receivables_cleared` must be true (409
     * `receivables_unconfirmed`). Any other state than `calculated` is refused
     * with 409 `not_calculated`. An approved agreement takes no more turnover. No
     * money is paid by this call.
     *
     * @param string $id
     * @param ?string $checkedBy
     * @param ?bool $receivablesCleared
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusApprove(string $id, ?string $checkedBy = null, ?bool $receivablesCleared = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}/approve'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($checkedBy)) {
            $apiParams['checked_by'] = $checkedBy;
        }
        if (!is_null($receivablesCleared)) {
            $apiParams['receivables_cleared'] = $receivablesCleared;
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
     * Final turnover, reached tier and bonus (that tier percentage of the whole
     * year). Announces bonus_agreement.calculated. A calculated agreement may be
     * calculated again after a late return.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusCalculate(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}/calculate'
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
     * Forfeits a bonus that is calculated or approved. The state becomes
     * `forfeited`, the bonus amount is set to 0 and the reason is kept. Without a
     * `reason` the call is refused with 400 `reason_required`, and in any other
     * state with 409 `not_calculated`.
     *
     * @param string $id
     * @param string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusForfeit(string $id, string $reason, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}/forfeit'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['reason'] = $reason;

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
     * What is recorded follows the tenant setting `bonus_payout`: the reference
     * (`reference`, the default), the reference and the amount paid (`amount`),
     * or nothing (`off`: the payout is recorded outside and the route refuses).
     *
     * @param string $id
     * @param float|\Revenexx\Omitted|null $paidAmount
     * @param ?string $payoutRef
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusPay(string $id, float|\Revenexx\Omitted|null $paidAmount = \Revenexx\Omitted::Value, ?string $payoutRef = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}/pay'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($paidAmount !== \Revenexx\Omitted::Value) {
            $apiParams['paid_amount'] = $paidAmount;
        }
        if (!is_null($payoutRef)) {
            $apiParams['payout_ref'] = $payoutRef;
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
     * Turnover so far, projection to year end, every tier with its range, the
     * tier reached, the gap to the next with its projected date, the bonus now
     * and the expected bonus — the storefront Premium page and the cockpit
     * panel read it. `bars` carries the tiers as rows of label and value, worded
     * in the caller language, with the year gone and the bonus now as `footer`
     * rows.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusProgress(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}/progress'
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
     * Adds every completed order of the year not yet counted; an order already
     * counted is not counted twice. Not for agreements fed by ERP imports.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusRebuild(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/bonus-agreements/{id}/rebuild'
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
     * Filter `?agreement_id=`, `?source=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $agreementId
     * @param ?string $entryKey
     * @param ?string $source
     * @param ?string $ref
     * @param ?string $orderId
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusEntriesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $agreementId = null, ?string $entryKey = null, ?string $source = null, ?string $ref = null, ?string $orderId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/turnover-entries'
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
        if (!is_null($agreementId)) {
            Client::appendQuery($apiQuery, 'agreement_id', $agreementId, 'form', true, false);
        }
        if (!is_null($entryKey)) {
            Client::appendQuery($apiQuery, 'entry_key', $entryKey, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($ref)) {
            Client::appendQuery($apiQuery, 'ref', $ref, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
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
     * A signed correction line with a reason (`ref`). A `key` makes a retry book
     * once.
     *
     * @param string $agreementId
     * @param float $amount
     * @param string $ref
     * @param ?string $at
     * @param ?string $key
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusEntriesCorrect(string $agreementId, float $amount, string $ref, ?string $at = null, ?string $key = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/turnover-entries'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['agreement_id'] = $agreementId;
        $apiParams['amount'] = $amount;
        if (!is_null($at)) {
            $apiParams['at'] = $at;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        $apiParams['ref'] = $ref;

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
     * Returns one turnover line of an agreement: its source, reference, signed
     * amount and date. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusEntriesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/turnover-entries/{id}'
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
     * At most 500 rows, each one line under its own reference. An agreement
     * counting shop orders switches on its first imported line: to imported lines
     * only, or to both when the tenant setting `turnover_counting` is `both`.
     * When the tenant counts shop orders only, such a line is refused
     * (`counts_shop_orders`). A line may name the shop order it invoices
     * (`order_id`); counting both, that order then counts once, as the ERP states
     * it.
     *
     * @param array $rows
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyBonusImport(array $rows, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/turnover-imports'
        );

        $apiQuery = [];

        $apiParams = [];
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
}
