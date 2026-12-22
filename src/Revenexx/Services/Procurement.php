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
     * narrowed for a storefront contact, like every read address here.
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
     * `not_processed`.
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
     * instead. Answers `{ deleted: true, id }`.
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
     * @throws RevenexxException
     * @return array
     */
    public function procurementSubmit(string $cartId, array $items, array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $buyer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalRef = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $payment = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderCountry = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shipping = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shippingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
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
     * @param string $cartId
     * @param string|\Revenexx\Omitted|null $costCenterId
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function procurementSubmitCart(string $cartId, string|\Revenexx\Omitted|null $costCenterId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/submit-cart'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['cart_id'] = $cartId;
        if ($costCenterId !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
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
