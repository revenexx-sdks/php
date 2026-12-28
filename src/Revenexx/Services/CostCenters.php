<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CostCentersBudgetsListDiscarded;
use Revenexx\Enums\CostCenterCreateRequestBudgetType;
use Revenexx\Enums\CostCenterUpdateRequestBudgetType;
use Revenexx\Enums\EvaluateRequestConditions;
use Revenexx\Enums\CostCenterRestrictionCreateRequestType;
use Revenexx\Enums\CostCenterRestrictionUpdateRequestType;
use Revenexx\Enums\CostCentersVocabularyName;

class CostCenters extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Returns the entries that moved budget money: openings, reservations,
     * orders, adjustments and rollovers. Entries are never changed or removed.
     * Filter by `budget_id`, `cost_center_id`, `purchase_request_id` or
     * `order_id` to follow one of them. Every column that is not a JSON field
     * doubles as an exact-match query filter; an unknown query key is refused
     * with 400 `unknown_filter`. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetChangesList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/budget-changes'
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
     * Returns one entry with the balance before and after it, the signed amount,
     * the reason and, where there is one, the purchase request or order behind
     * it. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetChangesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budget-changes/{id}'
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
     * Returns budgets, one page at a time. Filter by `cost_center_id` for the
     * budgets of one centre. Discarded drafts are left out unless `discarded`
     * asks for them. Every column that is not a JSON field doubles as an
     * exact-match query filter; an unknown query key is refused with 400
     * `unknown_filter`. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?CostCentersBudgetsListDiscarded $discarded
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?CostCentersBudgetsListDiscarded $discarded = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/budgets'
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
        if (!is_null($discarded)) {
            Client::appendQuery($apiQuery, 'discarded', $discarded, 'form', true, false);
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
     * Opens a budget on a cost centre and writes its first entry, which sets
     * `remaining_value` to `initial_value`. For a budget with a period, name
     * `period_start` and `period_length` in months; `period_end` is calculated
     * from them. With `recurring: true` the next period opens by itself once this
     * one has ended, and `takeover` decides what carries over: `never` (the
     * default), `always`, or `limited` with a `limit`. A tracking-only centre
     * takes no budget (409 `tracking_only`).
     *
     * @param string $costCenterId
     * @param string $name
     * @param ?bool $active
     * @param ?float $initialValue
     * @param array|\Revenexx\Omitted|null $metadata
     * @param int|\Revenexx\Omitted|null $periodLength
     * @param string|\Revenexx\Omitted|null $periodStart
     * @param ?bool $recurring
     * @param ?int $sequence
     * @param array|\Revenexx\Omitted|null $takeover
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsCreate(string $costCenterId, string $name, ?bool $active = null, ?float $initialValue = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $periodLength = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $periodStart = \Revenexx\Omitted::Value, ?bool $recurring = null, ?int $sequence = null, array|\Revenexx\Omitted|null $takeover = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/budgets'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['cost_center_id'] = $costCenterId;
        if (!is_null($initialValue)) {
            $apiParams['initial_value'] = $initialValue;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($periodLength !== \Revenexx\Omitted::Value) {
            $apiParams['period_length'] = $periodLength;
        }
        if ($periodStart !== \Revenexx\Omitted::Value) {
            $apiParams['period_start'] = $periodStart;
        }
        if (!is_null($recurring)) {
            $apiParams['recurring'] = $recurring;
        }
        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }
        if ($takeover !== \Revenexx\Omitted::Value) {
            $apiParams['takeover'] = $takeover;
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
     * Closes every recurring budget whose period has ended and opens the next
     * period. What `takeover` allows is moved to the new budget and the unspent
     * rest is written off; an overspend stays on the period that ended. The
     * platform runs this on a schedule, so a call is needed only to run it early
     * or for a given `today`. A period already rolled is skipped. A period that
     * ended longer ago than it lasted is not rolled and is listed under `stale`.
     *
     * @param string|\Revenexx\Omitted|null $today
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsRollover(string|\Revenexx\Omitted|null $today = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/budgets/rollover/run'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($today !== \Revenexx\Omitted::Value) {
            $apiParams['today'] = $today;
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
     * Returns one budget with its allowance (`initial_value`) and what is left of
     * it (`remaining_value`). Amounts are in the currency of the cost centre. An
     * unknown id answers 404; a discarded budget is still returned.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budgets/{id}'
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
     * Changes the fields the body names. `remaining_value` cannot be written; use
     * the adjust operation. `initial_value` can be corrected, but the balance
     * does not move with it. The period, `recurring` and `takeover` can be
     * changed only while nothing but the opening entry exists and the budget does
     * not follow an earlier one (409 `budget_in_use`). A discarded budget takes
     * no change (409 `budget_discarded`). A budget cannot be deleted: set
     * `active: false` to retire it.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $costCenterId
     * @param ?float $initialValue
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param int|\Revenexx\Omitted|null $periodLength
     * @param string|\Revenexx\Omitted|null $periodStart
     * @param ?bool $recurring
     * @param ?int $sequence
     * @param array|\Revenexx\Omitted|null $takeover
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsUpdate(string $id, ?bool $active = null, ?string $costCenterId = null, ?float $initialValue = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, int|\Revenexx\Omitted|null $periodLength = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $periodStart = \Revenexx\Omitted::Value, ?bool $recurring = null, ?int $sequence = null, array|\Revenexx\Omitted|null $takeover = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budgets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($costCenterId)) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if (!is_null($initialValue)) {
            $apiParams['initial_value'] = $initialValue;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($periodLength !== \Revenexx\Omitted::Value) {
            $apiParams['period_length'] = $periodLength;
        }
        if ($periodStart !== \Revenexx\Omitted::Value) {
            $apiParams['period_start'] = $periodStart;
        }
        if (!is_null($recurring)) {
            $apiParams['recurring'] = $recurring;
        }
        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }
        if ($takeover !== \Revenexx\Omitted::Value) {
            $apiParams['takeover'] = $takeover;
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
     * Corrects what is left on a budget by hand. Send exactly one of `amount`,
     * which is added to the balance and may be negative, or `target`, the balance
     * to end on. `actor` is required and is recorded with the entry. A discarded
     * budget is refused with 409 `budget_discarded`.
     *
     * @param string $id
     * @param string $actor
     * @param float|\Revenexx\Omitted|null $amount
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $note
     * @param float|\Revenexx\Omitted|null $target
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsAdjust(string $id, string $actor, float|\Revenexx\Omitted|null $amount = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $target = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budgets/{id}/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['actor'] = $actor;
        if ($amount !== \Revenexx\Omitted::Value) {
            $apiParams['amount'] = $amount;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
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
     * Sets aside a budget nobody has used. Its balance is written to zero, and
     * the budget becomes inactive and keeps its entries; it cannot be reopened.
     * Only a budget with nothing but its opening entry, and no period before or
     * after it, can be discarded. Any other is refused with 409 `budget_in_use`,
     * and one already discarded with 409 `budget_discarded`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $actor
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsDiscard(string $id, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budgets/{id}/discard'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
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
     * Books an order that never had a reservation against the budgets of its cost
     * centres. An allocation that cannot be booked refuses the whole call before
     * anything moves. Tracking-only centres are listed under `skipped`. A repeat
     * for the same `order_id` books nothing again and answers `idempotent: true`.
     *
     * @param array $allocations
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param ?bool $dryRun
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $orderId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCommit(array $allocations, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, ?bool $dryRun = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $orderId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/commit'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['allocations'] = $allocations;
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($orderId !== \Revenexx\Omitted::Value) {
            $apiParams['order_id'] = $orderId;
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
     * Turns the reservation of a purchase request into a booked order. The money
     * already moved when it was reserved, so the balance stays the same and an
     * entry records the `order_id`. A repeat answers `idempotent: true`. Refused
     * with 409 when the reservation was withdrawn or nothing is reserved. A
     * request booked only to tracking-only centres never holds anything: name its
     * centres in `allocations` and the call succeeds without an entry.
     *
     * @param string $purchaseRequestId
     * @param ?array $allocations
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $orderId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersConfirm(string $purchaseRequestId, ?array $allocations = null, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $orderId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/confirm'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($allocations)) {
            $apiParams['allocations'] = $allocations;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($orderId !== \Revenexx\Omitted::Value) {
            $apiParams['order_id'] = $orderId;
        }
        $apiParams['purchase_request_id'] = $purchaseRequestId;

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
     * Returns the personal spending limits of contacts. Filter by `contact_id`
     * for the limit of one contact. Every column that is not a JSON field doubles
     * as an exact-match query filter; an unknown query key is refused with 400
     * `unknown_filter`. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/contact-limits'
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
     * Sets the personal limit of a contact; a contact has at most one. The
     * evaluate operation compares a single spend with `monetary_limit`. The limit
     * is a threshold and is not used up by spending. Without a `currency` it
     * takes the tenant's `default_currency`. A contact without a limit is not
     * restricted.
     *
     * @param string $contactId
     * @param ?string $currency
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?float $monetaryLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsCreate(string $contactId, ?string $currency = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?float $monetaryLimit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/contact-limits'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($monetaryLimit)) {
            $apiParams['monetary_limit'] = $monetaryLimit;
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
     * Removes the personal limit for good. The contact is then not restricted by
     * one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/contact-limits/{id}'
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
     * Returns one personal limit with its amount and currency. An unknown id
     * answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/contact-limits/{id}'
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
     * Changes the fields the body names, for example a new `monetary_limit`. The
     * next evaluation uses the new value.
     *
     * @param string $id
     * @param ?string $contactId
     * @param ?string $currency
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?float $monetaryLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsUpdate(string $id, ?string $contactId = null, ?string $currency = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?float $monetaryLimit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/contact-limits/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($monetaryLimit)) {
            $apiParams['monetary_limit'] = $monetaryLimit;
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
     * Returns the tenant's cost centres, one page at a time, inactive ones
     * included. Every column that is not a JSON field doubles as an exact-match
     * query filter; an unknown query key is refused with 400 `unknown_filter`. A
     * `limit` above 200 is read as 200. With `punchout_account_code` the page
     * leaves out the centres that punchout session may not book to, and `total`
     * counts only what is left.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $punchoutAccountCode
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function costCentersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $punchoutAccountCode = null, ?string $externalId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/cost-centers'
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
        if (!is_null($punchoutAccountCode)) {
            Client::appendQuery($apiQuery, 'punchout_account_code', $punchoutAccountCode, 'form', true, false);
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
     * Opens a cost centre for one organisation. `organization_id` is required
     * (400 `organization_required`). Without a `currency` the centre takes the
     * tenant's `default_currency`; without a `budget_type` it is `monetary`. The
     * budget type is chosen here and cannot be changed later. A `monetary` centre
     * needs a budget before anything can be booked to it.
     *
     * @param string $code
     * @param string $name
     * @param string $organizationId
     * @param string|\Revenexx\Omitted|null $accountableContactId
     * @param ?bool $active
     * @param ?CostCenterCreateRequestBudgetType $budgetType
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param array|\Revenexx\Omitted|null $metadata
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCreate(string $code, string $name, string $organizationId, string|\Revenexx\Omitted|null $accountableContactId = \Revenexx\Omitted::Value, ?bool $active = null, ?CostCenterCreateRequestBudgetType $budgetType = null, ?string $currency = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/cost-centers'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($accountableContactId !== \Revenexx\Omitted::Value) {
            $apiParams['accountable_contact_id'] = $accountableContactId;
        }
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($budgetType)) {
            $apiParams['budget_type'] = $budgetType;
        }
        $apiParams['code'] = $code;
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        $apiParams['organization_id'] = $organizationId;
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
     * Deletes a cost centre that never held a budget, together with its
     * restrictions. A centre with any budget, a discarded one included, is
     * refused with 409 `cost_center_has_budgets`, which lists the budgets in the
     * way; archive that centre instead.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}'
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
     * Returns one cost centre with its currency, its budget type and the totals
     * of its active budgets (`budget_total`, `budget_used`, `budget_remaining`,
     * `budget_utilisation`). An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function costCentersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}'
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
     * Changes the fields the body names and leaves the rest as they are. A
     * different `budget_type` is refused with 409 `budget_type_immutable`, and a
     * different `currency` with 409 `currency_mismatch` once the centre holds
     * money. The budget totals are calculated and cannot be written.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $accountableContactId
     * @param ?bool $active
     * @param ?CostCenterUpdateRequestBudgetType $budgetType
     * @param ?string $code
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param ?string $organizationId
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersUpdate(string $id, string|\Revenexx\Omitted|null $accountableContactId = \Revenexx\Omitted::Value, ?bool $active = null, ?CostCenterUpdateRequestBudgetType $budgetType = null, ?string $code = null, ?string $currency = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, ?string $organizationId = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($accountableContactId !== \Revenexx\Omitted::Value) {
            $apiParams['accountable_contact_id'] = $accountableContactId;
        }
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($budgetType)) {
            $apiParams['budget_type'] = $budgetType;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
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
     * Sets the cost centre inactive, so it is no longer offered to buyers. Its
     * budgets and their entries stay as they are. Archiving an archived centre
     * answers with the centre unchanged. To reopen it, update it with `active:
     * true`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersArchive(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}/archive'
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
     * Spends an amount directly against the centre's active budgets, in
     * `sequence` order. Each budget gives what it has left; the last one takes
     * the remainder and may go negative. Every budget touched gets an entry in
     * the budget changes. The call is not idempotent: a repeat spends again. Use
     * the reserve or commit operations for a purchase request or an order.
     * Refused with 409 `tracking_only` for a tracking-only centre and 409
     * `no_active_budget` when there is nothing to spend from.
     *
     * @param string $id
     * @param float $amount
     * @param string|\Revenexx\Omitted|null $actor
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $orderId
     * @param string|\Revenexx\Omitted|null $purchaseRequestId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersConsume(string $id, float $amount, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $orderId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purchaseRequestId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}/consume'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        $apiParams['amount'] = $amount;
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($orderId !== \Revenexx\Omitted::Value) {
            $apiParams['order_id'] = $orderId;
        }
        if ($purchaseRequestId !== \Revenexx\Omitted::Value) {
            $apiParams['purchase_request_id'] = $purchaseRequestId;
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
     * Checks an amount against the budget of a cost centre (`availableBudget`),
     * the personal limit of a contact (`personalLimit`), or both when
     * `conditions` is omitted. `availableBudget` needs a `cost_center_id`. A
     * contact without a limit satisfies `personalLimit`, and a tracking-only
     * centre satisfies `availableBudget`. The answer states facts and approves
     * nothing. A centre the punchout session may not book to is refused with 409
     * `punchout_restricted`. Nothing is written.
     *
     * @param float $amount
     * @param ?array $conditions
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $costCenterId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $punchoutAccountCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersEvaluate(float $amount, ?array $conditions = null, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $costCenterId = null, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $punchoutAccountCode = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/evaluate'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['amount'] = $amount;
        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($costCenterId)) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($punchoutAccountCode !== \Revenexx\Omitted::Value) {
            $apiParams['punchout_account_code'] = $punchoutAccountCode;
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
     * Gives back the budget a cancelled order booked, in full or, with
     * `allocations`, up to an amount per cost centre. Each cancellation has its
     * own `key`: a repeat under the same key gives nothing back again, and a new
     * key can give back what is still booked. A budget whose period has closed
     * gets nothing back and is listed under `skipped`.
     *
     * @param string $key
     * @param string $orderId
     * @param ?array $allocations
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRelease(string $key, string $orderId, ?array $allocations = null, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/release'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($allocations)) {
            $apiParams['allocations'] = $allocations;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['key'] = $key;
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        $apiParams['order_id'] = $orderId;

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
     * Holds budget for a purchase request, so the balance already reflects it
     * before there is an order. An allocation that cannot be held refuses the
     * whole call before anything moves. Tracking-only centres are listed under
     * `skipped`. A repeat for the same `purchase_request_id` changes nothing and
     * answers `idempotent: true`. Confirm the reservation when the order is
     * placed, or withdraw it when the request is declined.
     *
     * @param array $allocations
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param ?bool $dryRun
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $purchaseRequestId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersReserve(array $allocations, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, ?bool $dryRun = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purchaseRequestId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/reserve'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['allocations'] = $allocations;
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($purchaseRequestId !== \Revenexx\Omitted::Value) {
            $apiParams['purchase_request_id'] = $purchaseRequestId;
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
     * Changes the amount held for a purchase request. `allocations` describes the
     * whole reservation as it should be afterwards: only the difference moves,
     * and a cost centre it does not name is released. A request that holds
     * nothing yet is reserved at the new amounts. A confirmed or withdrawn
     * reservation is refused with 409.
     *
     * @param array $allocations
     * @param string $purchaseRequestId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersReserveAdjust(array $allocations, string $purchaseRequestId, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/reserve/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['allocations'] = $allocations;
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        $apiParams['purchase_request_id'] = $purchaseRequestId;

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
     * Returns the restrictions that decide who may book to which cost centre, and
     * for what. Filter by `cost_center_id` for the restrictions of one centre.
     * Every column that is not a JSON field doubles as an exact-match query
     * filter; an unknown query key is refused with 400 `unknown_filter`. A
     * `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/restrictions'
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
     * Restricts a cost centre by `contact`, `role`, `product`, `category`,
     * `catalog` or `punchout`. A centre without restrictions is open to everyone.
     * Restrictions of the same type widen each other, and different types must
     * all match. `parameters` depends on the type: `contact_ids`, `roles`,
     * `product_ids`, `category_ids` or `catalog_ids` as a list, and for
     * `punchout` a `mode` (`only` or `except`) with `account_codes`. An
     * incomplete punchout restriction is refused with 400
     * `punchout_restriction_invalid`.
     *
     * @param string $costCenterId
     * @param array $parameters
     * @param CostCenterRestrictionCreateRequestType $type
     * @param ?bool $active
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsCreate(string $costCenterId, array $parameters, CostCenterRestrictionCreateRequestType $type, ?bool $active = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/restrictions'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['cost_center_id'] = $costCenterId;
        $apiParams['parameters'] = $parameters;
        $apiParams['type'] = $type;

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
     * Removes the restriction for good. The cost centre is then open in that
     * respect, unless another active restriction of the same type remains. Set
     * `active: false` to suspend a restriction instead.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/restrictions/{id}'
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
     * Returns one restriction with its type, its parameters and `summary`, a
     * sentence in German that says what it restricts. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/restrictions/{id}'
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
     * Changes the fields the body names. `summary` is written again from the
     * resulting type and parameters. A punchout restriction must still name a
     * `mode` and at least one account code afterwards (400
     * `punchout_restriction_invalid`).
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $costCenterId
     * @param ?array $parameters
     * @param ?CostCenterRestrictionUpdateRequestType $type
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsUpdate(string $id, ?bool $active = null, ?string $costCenterId = null, ?array $parameters = null, ?CostCenterRestrictionUpdateRequestType $type = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/restrictions/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($costCenterId)) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if (!is_null($parameters)) {
            $apiParams['parameters'] = $parameters;
        }
        if (!is_null($type)) {
            $apiParams['type'] = $type;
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
     * Answers, for each line, which cost centres a buyer may book it to. Only
     * active centres of the named organisation are considered, a `monetary`
     * centre only when it has an active budget, and every restriction has to
     * match the buyer and the line. `auto_select` names the centre when exactly
     * one is left. The remaining balance is not checked here; use the evaluate
     * operation for that. Nothing is written.
     *
     * @param array $lines
     * @param string $organizationId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $punchoutAccountCode
     * @param ?array $roles
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersUsable(array $lines, string $organizationId, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $punchoutAccountCode = \Revenexx\Omitted::Value, ?array $roles = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/usable'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        $apiParams['lines'] = $lines;
        $apiParams['organization_id'] = $organizationId;
        if ($punchoutAccountCode !== \Revenexx\Omitted::Value) {
            $apiParams['punchout_account_code'] = $punchoutAccountCode;
        }
        if (!is_null($roles)) {
            $apiParams['roles'] = $roles;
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
     * Lists the closed value sets this app uses, such as budget types, with their
     * titles. Read one by name for its values.
     *
     * @throws RevenexxException
     * @return array
     */
    public function costCentersVocabularies(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/vocabularies'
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
     * Returns every value of one set with its title, in the order a select should
     * offer them. Titles come per locale. An unknown name answers 404.
     *
     * @param CostCentersVocabularyName $name
     * @throws RevenexxException
     * @return array
     */
    public function costCentersVocabulary(CostCentersVocabularyName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/cost-centers/vocabularies/{name}'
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
     * Releases the reservation of a purchase request and credits what is still
     * held back to the same budgets. A repeat answers `idempotent: true` and
     * credits nothing again. Refused with 409 when the reservation was confirmed
     * (release the order instead) or nothing is reserved, unless `allocations`
     * names only tracking-only centres.
     *
     * @param string $purchaseRequestId
     * @param ?array $allocations
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersWithdraw(string $purchaseRequestId, ?array $allocations = null, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/withdraw'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($allocations)) {
            $apiParams['allocations'] = $allocations;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        $apiParams['purchase_request_id'] = $purchaseRequestId;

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
