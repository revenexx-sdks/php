<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ApprovalRuleCreateRequestCondition;
use Revenexx\Enums\ApprovalRuleCreateRequestEffect;
use Revenexx\Enums\ApprovalRuleCreateRequestApproverType;
use Revenexx\Enums\ApprovalRuleUpdateRequestApproverType;
use Revenexx\Enums\ApprovalRuleUpdateRequestCondition;
use Revenexx\Enums\ApprovalRuleUpdateRequestEffect;
use Revenexx\Enums\PurchaseRequestItemCreateRequestType;
use Revenexx\Enums\PurchaseRequestItemUpdateRequestType;
use Revenexx\Enums\PurchaseRequestImportRequestUnmatched;
use Revenexx\Enums\PurchaseRequestUpdateRequestBudgetBasis;
use Revenexx\Enums\ProcurementVocabulariesGetName;

class Procurement extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Returns the approval rules, inactive ones included, one page at a time.
     * Every column doubles as an exact-match query filter; an unknown query key
     * is refused with 400 `unknown_filter`. A `limit` above 200 is read as 200. A
     * buyer's own call is refused with 403 `buyer_not_permitted`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/approval-rules'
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
     * Adds an approval rule that applies from the next checkout submission. A
     * rule without `cost_center_id` applies to every cart; with one, only to
     * carts that book to that cost centre. An `approver_type` of `role` needs
     * `approver_role`, and `contact` needs `approver_contact_id` (400
     * `approver_missing`). A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param ApprovalRuleCreateRequestCondition $condition
     * @param ApprovalRuleCreateRequestEffect $effect
     * @param string $name
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $approverContactId
     * @param string|\Revenexx\Omitted|null $approverRole
     * @param ?ApprovalRuleCreateRequestApproverType $approverType
     * @param array|\Revenexx\Omitted|null $conditionParameters
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param array|\Revenexx\Omitted|null $effectParameters
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $sequence
     * @param ?bool $showCondition
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesCreate(ApprovalRuleCreateRequestCondition $condition, ApprovalRuleCreateRequestEffect $effect, string $name, ?bool $active = null, string|\Revenexx\Omitted|null $approverContactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $approverRole = \Revenexx\Omitted::Value, ?ApprovalRuleCreateRequestApproverType $approverType = null, array|\Revenexx\Omitted|null $conditionParameters = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $effectParameters = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $sequence = null, ?bool $showCondition = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/approval-rules'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($approverContactId !== \Revenexx\Omitted::Value) {
            $apiParams['approver_contact_id'] = $approverContactId;
        }
        if ($approverRole !== \Revenexx\Omitted::Value) {
            $apiParams['approver_role'] = $approverRole;
        }
        if (!is_null($approverType)) {
            $apiParams['approver_type'] = $approverType;
        }
        $apiParams['condition'] = $condition;
        if ($conditionParameters !== \Revenexx\Omitted::Value) {
            $apiParams['condition_parameters'] = $conditionParameters;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        $apiParams['effect'] = $effect;
        if ($effectParameters !== \Revenexx\Omitted::Value) {
            $apiParams['effect_parameters'] = $effectParameters;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }
        if (!is_null($showCondition)) {
            $apiParams['show_condition'] = $showCondition;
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
     * Removes the rule for good. Approvals it already created stay as they are.
     * Set `active: false` to switch a rule off instead. An unknown id answers
     * 404. A buyer's own call is refused with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/approval-rules/{id}'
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
     * Returns one approval rule with its condition, effect and approver. An
     * unknown id answers 404. A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/approval-rules/{id}'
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
     * Changes the fields the body names. The rule that results must still name
     * the approver its `approver_type` needs (400 `approver_missing`). Approvals
     * already created keep their approver. An unknown id answers 404. A buyer's
     * own call is refused with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $approverContactId
     * @param string|\Revenexx\Omitted|null $approverRole
     * @param ?ApprovalRuleUpdateRequestApproverType $approverType
     * @param ?ApprovalRuleUpdateRequestCondition $condition
     * @param array|\Revenexx\Omitted|null $conditionParameters
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param ?ApprovalRuleUpdateRequestEffect $effect
     * @param array|\Revenexx\Omitted|null $effectParameters
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param ?int $sequence
     * @param ?bool $showCondition
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $approverContactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $approverRole = \Revenexx\Omitted::Value, ?ApprovalRuleUpdateRequestApproverType $approverType = null, ?ApprovalRuleUpdateRequestCondition $condition = null, array|\Revenexx\Omitted|null $conditionParameters = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, ?ApprovalRuleUpdateRequestEffect $effect = null, array|\Revenexx\Omitted|null $effectParameters = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, ?int $sequence = null, ?bool $showCondition = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/approval-rules/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($approverContactId !== \Revenexx\Omitted::Value) {
            $apiParams['approver_contact_id'] = $approverContactId;
        }
        if ($approverRole !== \Revenexx\Omitted::Value) {
            $apiParams['approver_role'] = $approverRole;
        }
        if (!is_null($approverType)) {
            $apiParams['approver_type'] = $approverType;
        }
        if (!is_null($condition)) {
            $apiParams['condition'] = $condition;
        }
        if ($conditionParameters !== \Revenexx\Omitted::Value) {
            $apiParams['condition_parameters'] = $conditionParameters;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if (!is_null($effect)) {
            $apiParams['effect'] = $effect;
        }
        if ($effectParameters !== \Revenexx\Omitted::Value) {
            $apiParams['effect_parameters'] = $effectParameters;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }
        if (!is_null($showCondition)) {
            $apiParams['show_condition'] = $showCondition;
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
     * Returns the records of budget given back for cancelled or returned orders,
     * with their state. Every column doubles as an exact-match query filter; an
     * unknown query key is refused with 400 `unknown_filter`. A `limit` above 200
     * is read as 200. A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/budget-releases'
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
     * Returns one budget release with its order, scope, state and what was
     * released or skipped. An unknown id answers 404. A buyer's own call is
     * refused with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/budget-releases/{id}'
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
     * Tries again to give the budget back. Only a `pending` or `refused` record
     * is accepted (409). The record in the answer shows the result: `released`,
     * `skipped`, `refused`, or `pending` when the order's budget is not booked
     * yet or the call failed for a passing reason. An unknown id answers 404. A
     * buyer's own call is refused with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesRetry(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/budget-releases/{id}/retry'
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
     * Closes a `refused` release by hand, so the budget stays booked. `note` is
     * required (400). Any other state is refused with 409. An acting contact
     * needs `revenexx.customers.organizations.manage` (403); a call acting for no
     * contact is accepted.
     *
     * @param string $id
     * @param string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesSettle(string $id, string $note, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/budget-releases/{id}/settle'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['note'] = $note;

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
     * Returns the records of checkouts that became an order without approval,
     * with the state of their budget booking. Every column doubles as an
     * exact-match query filter; an unknown query key is refused with 400
     * `unknown_filter`. A `limit` above 200 is read as 200. A buyer's own call is
     * refused with 403 `buyer_not_permitted`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/direct-orders'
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
     * Returns one direct order record with its cart, order, amount and booking
     * state. An unknown id answers 404. A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/direct-orders/{id}'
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
     * Books the budget again, with the amounts recorded at checkout. Only a
     * `commit_pending` or `commit_refused` record is accepted (409). A failure
     * still answers 200, with `budget_pending: true` and the reason in
     * `budget_error`. An unknown id answers 404. A buyer's own call is refused
     * with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersCommit(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/direct-orders/{id}/commit'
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
     * Closes a `commit_refused` record by hand, so its budget is never booked.
     * `note` is required (400). Any other state is refused with 409. An acting
     * contact needs `revenexx.customers.organizations.manage` (403); a call
     * acting for no contact is accepted.
     *
     * @param string $id
     * @param string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersSettle(string $id, string $note, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/direct-orders/{id}/settle'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['note'] = $note;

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
     * The lines of purchase requests still going somewhere — waiting, or
     * approved and not yet ordered — that name one product. Asked before a
     * product is deleted for good (RAD-247): a request that names it would become
     * an order line pointing at nothing. `status` widens or narrows which request
     * states count. Each line carries its request's `request_number` and
     * `request_status`; lines are ordered by request number, then position. Not
     * narrowed for a storefront contact, like every read address here. A buyer's
     * own call is refused with 403 `buyer_not_permitted`.
     *
     * @param string $productId
     * @param ?string $status
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsOpen(string $productId, ?string $status = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/open-request-items'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'product_id', $productId, 'form', true, false);
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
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
     * Returns approvals in every state, not only open ones. Filter by
     * `status=pending` for those still open, or `purchase_request_id` for those
     * of one request. A buyer's own call is answered with their company's
     * approvals, or with those naming them when it filters by their own
     * `approver_contact_id`. Every column doubles as an exact-match query filter;
     * an unknown query key is refused with 400 `unknown_filter`. A `limit` above
     * 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/pending-approvals'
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
     * Returns one approval with its approver, state and, once decided, who
     * decided it and why. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/pending-approvals/{id}'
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
     * Approves one layer for the acting contact, who must hold
     * `revenexx.orders.approve` and be the contact or role the approval names, if
     * it names one (403). With separation of duties switched on, the requester is
     * refused with 403 `separation_of_duties`. Refused with 409 when the approval
     * or request is already decided, or an earlier layer of the same cost centre
     * is open. The last approval marks the request `approved`, then places the
     * order and confirms the budget. If the order cannot be placed yet, the
     * answer carries `order_pending: true`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsApprove(string $id, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/pending-approvals/{id}/approve'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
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
     * Declines the request as a whole for the acting contact, who must hold
     * `revenexx.orders.approve` and be the contact or role this approval names,
     * if it names one (403). Every other open approval is cancelled and the
     * budget reservation is withdrawn. Refused with 409 when the approval or
     * request is already decided, or an earlier layer of the same cost centre is
     * open. If the budget cannot be released yet, the answer carries
     * `budget_pending: true`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsDecline(string $id, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/pending-approvals/{id}/decline'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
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
     * Returns the recorded outcomes of purchase requests, such as requested,
     * approved or ordered, one page at a time. Filter by `purchase_request_id` to
     * follow one request; a buyer's own call must (400
     * `purchase_request_required`). The app writes them; callers only read. Every
     * column doubles as an exact-match query filter; an unknown query key is
     * refused with 400 `unknown_filter`. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestEventsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-request-events'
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
     * Returns one recorded outcome with its name, acting party and a snapshot of
     * the request. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestEventsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-request-events/{id}'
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
     * Returns lines of purchase requests, one page at a time. Filter by
     * `purchase_request_id` for the lines of one request; a buyer's own call must
     * (400 `purchase_request_required`). Every column doubles as an exact-match
     * query filter; an unknown query key is refused with 400 `unknown_filter`. A
     * `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $externalId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-request-items'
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
     * Adds a line to a `pending` request; any other state is refused with 409
     * `request_settled`. The budget reservation is moved first, and a refusal
     * there leaves the request unchanged. The request's `item_count` and totals
     * are then calculated again. Send `line_total` and `tax_amount`: they are not
     * calculated for the stored line. A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param string $name
     * @param string $purchaseRequestId
     * @param float $quantity
     * @param array|\Revenexx\Omitted|null $configuration
     * @param string|\Revenexx\Omitted|null $costCenter
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?float $lineTotal
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $positionText
     * @param array|\Revenexx\Omitted|null $product
     * @param string|\Revenexx\Omitted|null $productId
     * @param string|\Revenexx\Omitted|null $sku
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?float $taxAmount
     * @param ?float $taxRate
     * @param ?PurchaseRequestItemCreateRequestType $type
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?float $unitPrice
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsCreate(string $name, string $purchaseRequestId, float $quantity, array|\Revenexx\Omitted|null $configuration = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenter = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?float $lineTotal = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $positionText = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $product = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?float $taxAmount = null, ?float $taxRate = null, ?PurchaseRequestItemCreateRequestType $type = null, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?float $unitPrice = null, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-request-items'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($configuration !== \Revenexx\Omitted::Value) {
            $apiParams['configuration'] = $configuration;
        }
        if ($costCenter !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center'] = $costCenter;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($lineTotal)) {
            $apiParams['line_total'] = $lineTotal;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($positionText !== \Revenexx\Omitted::Value) {
            $apiParams['position_text'] = $positionText;
        }
        if ($product !== \Revenexx\Omitted::Value) {
            $apiParams['product'] = $product;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        $apiParams['purchase_request_id'] = $purchaseRequestId;
        $apiParams['quantity'] = $quantity;
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($taxAmount)) {
            $apiParams['tax_amount'] = $taxAmount;
        }
        if (!is_null($taxRate)) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * Removes a line from a `pending` request and recalculates the request's
     * totals; any other state is refused with 409 `request_settled`. The budget
     * reservation is reduced to what the remaining lines book. Removing the last
     * amount booked to a cost centre releases the whole reservation, and the
     * request cannot reserve again (409). An unknown id answers 404. A buyer's
     * own call is refused with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-request-items/{id}'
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
     * Returns one purchase request line. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-request-items/{id}'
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
     * Changes the fields the body names on a line of a `pending` request, then
     * moves the budget reservation and recalculates the request's totals. A line
     * counts with its stored `line_total` and `tax_amount`, so send new ones when
     * the quantity, price or tax rate changes. A decided request accepts only
     * origin fields (409 `request_settled`). Moving a line to another request is
     * refused with 400 `line_request_fixed`. A buyer's own call is refused with
     * 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param array|\Revenexx\Omitted|null $configuration
     * @param string|\Revenexx\Omitted|null $costCenter
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?float $lineTotal
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $positionText
     * @param array|\Revenexx\Omitted|null $product
     * @param string|\Revenexx\Omitted|null $productId
     * @param ?string $purchaseRequestId
     * @param ?float $quantity
     * @param string|\Revenexx\Omitted|null $sku
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?float $taxAmount
     * @param ?float $taxRate
     * @param ?PurchaseRequestItemUpdateRequestType $type
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?float $unitPrice
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsUpdate(string $id, array|\Revenexx\Omitted|null $configuration = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $costCenter = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?float $lineTotal = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, string|\Revenexx\Omitted|null $positionText = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $product = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $productId = \Revenexx\Omitted::Value, ?string $purchaseRequestId = null, ?float $quantity = null, string|\Revenexx\Omitted|null $sku = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?float $taxAmount = null, ?float $taxRate = null, ?PurchaseRequestItemUpdateRequestType $type = null, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?float $unitPrice = null, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-request-items/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($configuration !== \Revenexx\Omitted::Value) {
            $apiParams['configuration'] = $configuration;
        }
        if ($costCenter !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center'] = $costCenter;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($lineTotal)) {
            $apiParams['line_total'] = $lineTotal;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($positionText !== \Revenexx\Omitted::Value) {
            $apiParams['position_text'] = $positionText;
        }
        if ($product !== \Revenexx\Omitted::Value) {
            $apiParams['product'] = $product;
        }
        if ($productId !== \Revenexx\Omitted::Value) {
            $apiParams['product_id'] = $productId;
        }
        if (!is_null($purchaseRequestId)) {
            $apiParams['purchase_request_id'] = $purchaseRequestId;
        }
        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        if ($sku !== \Revenexx\Omitted::Value) {
            $apiParams['sku'] = $sku;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($taxAmount)) {
            $apiParams['tax_amount'] = $taxAmount;
        }
        if (!is_null($taxRate)) {
            $apiParams['tax_rate'] = $taxRate;
        }
        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * Returns the tenant's purchase requests, one page at a time, in every state.
     * A buyer's own call is answered with their company's requests only; a filter
     * naming another company is refused with 400 `buyer_mismatch`. Every column
     * doubles as an exact-match query filter; an unknown query key is refused
     * with 400 `unknown_filter`. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $externalId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-requests'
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
     * What the Cockpit's CSV import of purchase requests calls (RAD-433). Each
     * row finds a request by the first of `id`, `number`, `external_id` it
     * carries and is held to every rule of the correction address: the state
     * columns and their stamps, what the request was submitted for, the settled
     * spend of a decided request and the addresses of an ordered one are refused
     * with that address's codes. A row whose key names no request fails with
     * `request_not_found` (a purchase request is created by submitting a cart,
     * where its rules, approvals and budget are decided), unless the run sends
     * `unmatched: "history"`: then it is taken over as a request that ended in
     * another system — ordered, declined or cancelled, with its own number,
     * stamps and totals, marked `imported_at` — and nothing a submission or a
     * decision does follows (no budget, no approval, no order, no announcement).
     * A row that says what is stored is `unchanged`. One row per request per
     * batch (`duplicate_in_batch`). 1 to 100 rows per call (400 `batch_too_large`
     * / `invalid_batch`); rows the call has no time left for are answered
     * `not_processed`. A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param array $rows
     * @param ?bool $dryRun
     * @param ?PurchaseRequestImportRequestUnmatched $unmatched
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsImport(array $rows, ?bool $dryRun = null, ?PurchaseRequestImportRequestUnmatched $unmatched = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-requests/import'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        $apiParams['rows'] = $rows;
        if (!is_null($unmatched)) {
            $apiParams['unmatched'] = $unmatched;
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
     * Removes a request that holds no lines and no approvals — one nothing was
     * submitted, reserved or signed for (RAD-427). A request with lines or
     * approvals is refused with 409 `request_has_lines` /
     * `request_has_approvals`, `details: { lines, approvals }`: cancel it
     * instead. Answers `{ deleted: true, id }`. A buyer's own call is refused
     * with 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-requests/{id}'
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
     * Returns one purchase request with its state, totals and address snapshots.
     * Its lines and approvals are separate lists, filtered by
     * `purchase_request_id`. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-requests/{id}'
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
     * Corrects a stored request and moves no budget. While it is `pending`, spend
     * fields can be corrected; afterwards only references, snapshots, notes and
     * origin fields (409 `request_settled`), and no addresses once it is
     * `ordered` (409 `address_handed_over`). State fields are refused with 400
     * `lifecycle_column`, and what the request was submitted with with 400
     * `submission_column`. A field sent exactly as stored is ignored. An unknown
     * id answers 404. A buyer's own call is refused with 403
     * `buyer_not_permitted`.
     *
     * @param string $id
     * @param array|\Revenexx\Omitted|null $billingAddress
     * @param PurchaseRequestUpdateRequestBudgetBasis|\Revenexx\Omitted|null $budgetBasis
     * @param array|\Revenexx\Omitted|null $buyer
     * @param string|\Revenexx\Omitted|null $cartId
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param bool|\Revenexx\Omitted|null $discountIncludesZeroRated
     * @param array|\Revenexx\Omitted|null $discounts
     * @param string|\Revenexx\Omitted|null $externalId
     * @param string|\Revenexx\Omitted|null $externalRef
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?float $grandTotal
     * @param string|\Revenexx\Omitted|null $importedAt
     * @param ?int $itemCount
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $number
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param array|\Revenexx\Omitted|null $payment
     * @param string|\Revenexx\Omitted|null $senderCountry
     * @param array|\Revenexx\Omitted|null $shipping
     * @param array|\Revenexx\Omitted|null $shippingAddress
     * @param ?float $shippingTotal
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?float $subtotal
     * @param ?float $taxTotal
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsUpdate(string $id, array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, PurchaseRequestUpdateRequestBudgetBasis|\Revenexx\Omitted|null $budgetBasis = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $buyer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cartId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $discountIncludesZeroRated = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $discounts = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalRef = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?float $grandTotal = null, string|\Revenexx\Omitted|null $importedAt = \Revenexx\Omitted::Value, ?int $itemCount = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $number = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $payment = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderCountry = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shipping = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shippingAddress = \Revenexx\Omitted::Value, ?float $shippingTotal = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?float $subtotal = null, ?float $taxTotal = null, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-requests/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($billingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['billing_address'] = $billingAddress;
        }
        if ($budgetBasis !== \Revenexx\Omitted::Value) {
            $apiParams['budget_basis'] = $budgetBasis;
        }
        if ($buyer !== \Revenexx\Omitted::Value) {
            $apiParams['buyer'] = $buyer;
        }
        if ($cartId !== \Revenexx\Omitted::Value) {
            $apiParams['cart_id'] = $cartId;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($discountIncludesZeroRated !== \Revenexx\Omitted::Value) {
            $apiParams['discount_includes_zero_rated'] = $discountIncludesZeroRated;
        }
        if ($discounts !== \Revenexx\Omitted::Value) {
            $apiParams['discounts'] = $discounts;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_ref'] = $externalRef;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($grandTotal)) {
            $apiParams['grand_total'] = $grandTotal;
        }
        if ($importedAt !== \Revenexx\Omitted::Value) {
            $apiParams['imported_at'] = $importedAt;
        }
        if (!is_null($itemCount)) {
            $apiParams['item_count'] = $itemCount;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($number)) {
            $apiParams['number'] = $number;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($payment !== \Revenexx\Omitted::Value) {
            $apiParams['payment'] = $payment;
        }
        if ($senderCountry !== \Revenexx\Omitted::Value) {
            $apiParams['sender_country'] = $senderCountry;
        }
        if ($shipping !== \Revenexx\Omitted::Value) {
            $apiParams['shipping'] = $shipping;
        }
        if ($shippingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_address'] = $shippingAddress;
        }
        if (!is_null($shippingTotal)) {
            $apiParams['shipping_total'] = $shippingTotal;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($subtotal)) {
            $apiParams['subtotal'] = $subtotal;
        }
        if (!is_null($taxTotal)) {
            $apiParams['tax_total'] = $taxTotal;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * Approves all open layers of a `pending` request at once, then places the
     * order. A contact needs `revenexx.customers.organizations.manage` and
     * `revenexx.orders.approve` (403); a call acting for no contact is accepted.
     * With separation of duties switched on, the requester is refused with 403
     * `separation_of_duties`. A request that is not `pending` is refused with
     * 409.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsApprove(string $id, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-requests/{id}/approve'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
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
     * Cancels a `pending` request, closes its open approvals and withdraws its
     * budget reservation; any other state is refused with 409. A contact may
     * cancel their own request, or any request with
     * `revenexx.customers.organizations.manage` (403). A call acting for no
     * contact is accepted. If the budget cannot be released yet, the answer
     * carries `budget_pending: true`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsCancel(string $id, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-requests/{id}/cancel'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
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
     * Places the order for an `approved` request and confirms its budget, for use
     * when this did not finish at approval. It does not place a second order, and
     * an `ordered` request is answered again. While the order waits for its own
     * approval, the answer carries `order_pending: true`. An order called off
     * before it was placed cancels the request. A `pending`, `declined` or
     * `cancelled` request is refused with 409. A buyer's own call is refused with
     * 403 `buyer_not_permitted`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsOrder(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/procurement/purchase-requests/{id}/order'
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
     * Finishes what earlier calls left open: orders for approved requests, budget
     * withdrawals and commits, missing outcome records and budget releases. It
     * also looks for cancelled and returned orders whose budget is due back. It
     * handles up to `limit` records per state and lists failures in `failed`
     * without stopping. It runs hourly by itself, so a call is needed only to run
     * it early. A buyer's own call is refused with 403 `buyer_not_permitted`.
     *
     * @param ?int $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementReconcile(?int $limit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/reconcile'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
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
     * Checks a cart against the approval rules and answers 201 with either an
     * order or a purchase request with its approvals. It answers 409 when a rule
     * blocks the cart (`prevent`), a cost centre has no active budget
     * (`no_budget`), currencies differ (`currency_mismatch`) or the cart's
     * request was declined or cancelled (`decided`). A repeat for the same
     * `cart_id` answers 200 and finishes what is missing. When the budget cannot
     * be moved after creation, the answer carries `budget_pending: true`. A
     * refusal by another app is answered with 502. A buyer submits for
     * themselves: a body naming somebody else is refused with 400
     * `buyer_mismatch`.
     *
     * @param string $cartId
     * @param array $items
     * @param array|\Revenexx\Omitted|null $billingAddress
     * @param array|\Revenexx\Omitted|null $buyer
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param string|\Revenexx\Omitted|null $externalRef
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param array|\Revenexx\Omitted|null $payment
     * @param string|\Revenexx\Omitted|null $senderCountry
     * @param array|\Revenexx\Omitted|null $shipping
     * @param array|\Revenexx\Omitted|null $shippingAddress
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @param array|\Revenexx\Omitted|null $charges
     * @param array|\Revenexx\Omitted|null $surcharges
     * @throws RevenexxException
     * @return array
     */
    public function procurementSubmit(string $cartId, array $items, array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $buyer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalRef = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $payment = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderCountry = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shipping = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shippingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null, array|\Revenexx\Omitted|null $charges = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $surcharges = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/submit'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($billingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['billing_address'] = $billingAddress;
        }
        if ($buyer !== \Revenexx\Omitted::Value) {
            $apiParams['buyer'] = $buyer;
        }
        $apiParams['cart_id'] = $cartId;
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if ($charges !== \Revenexx\Omitted::Value) {
            $apiParams['charges'] = $charges;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($externalRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_ref'] = $externalRef;
        }
        $apiParams['items'] = $items;
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($payment !== \Revenexx\Omitted::Value) {
            $apiParams['payment'] = $payment;
        }
        if ($senderCountry !== \Revenexx\Omitted::Value) {
            $apiParams['sender_country'] = $senderCountry;
        }
        if ($shipping !== \Revenexx\Omitted::Value) {
            $apiParams['shipping'] = $shipping;
        }
        if ($shippingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_address'] = $shippingAddress;
        }
        if ($surcharges !== \Revenexx\Omitted::Value) {
            $apiParams['surcharges'] = $surcharges;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * The checkout that takes no amounts. Staff and integrations name a cart: it
     * is read from carts and decided as /procurement/submit decides it. A buyer's
     * app names the calculation the orders app worked out for it. The approval
     * rules and the budgets are held against that calculation: the goods after
     * promotions, and the charges the company pays, its ERP's own included. What
     * nothing holds is ordered from the calculation at once (`direct`). What a
     * rule holds, what the buyer may not order alone, and a purchase whose price
     * is provisional in a shop with approval rules becomes a purchase request
     * that keeps the whole calculation (`approval`), and is ordered from it once
     * it is approved. One purchase leads to one order or one request. A client
     * that got no answer hands the same calculation in again and is told what
     * became of it, by 200 instead of 201. What the orders app refuses is
     * answered with its status, `code`, `message` and `details`.
     *
     * @param ?string $cartId
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param ?string $idempotencyKey
     * @param ?string $calculationId
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $placedByRep
     * @param array|\Revenexx\Omitted|null $userData
     * @throws RevenexxException
     * @return array
     */
    public function procurementSubmitCart(?string $cartId = null, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, ?string $idempotencyKey = null, ?string $calculationId = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $placedByRep = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/submit-cart'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($calculationId)) {
            $apiParams['calculation_id'] = $calculationId;
        }
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($placedByRep !== \Revenexx\Omitted::Value) {
            $apiParams['placed_by_rep'] = $placedByRep;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * Returns the names and titles of the closed value sets this app uses,
     * without their values. Read one by name for its values.
     *
     * @throws RevenexxException
     * @return array
     */
    public function procurementVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/vocabularies'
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
     * Returns every value of one set with its title and badge tone, in the order
     * a select should offer them. An unknown name answers 404.
     *
     * @param ProcurementVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function procurementVocabulariesGet(ProcurementVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/procurement/vocabularies/{name}'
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
