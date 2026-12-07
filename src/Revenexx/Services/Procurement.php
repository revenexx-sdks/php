<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Condition;
use Revenexx\Enums\Effect;
use Revenexx\Enums\ApproverType;
use Revenexx\Enums\ProcurementPurchaseRequestItemsCreateType;
use Revenexx\Enums\Unmatched;
use Revenexx\Enums\BudgetBasis;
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

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param Condition $condition
     * @param Effect $effect
     * @param string $name
     * @param ?bool $active
     * @param ?string $approverContactId
     * @param ?string $approverRole
     * @param ?ApproverType $approverType
     * @param ?array $conditionParameters
     * @param ?string $costCenterId
     * @param ?array $effectParameters
     * @param ?array $metadata
     * @param ?int $sequence
     * @param ?bool $showCondition
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesCreate(Condition $condition, Effect $effect, string $name, ?bool $active = null, ?string $approverContactId = null, ?string $approverRole = null, ?ApproverType $approverType = null, ?array $conditionParameters = null, ?string $costCenterId = null, ?array $effectParameters = null, ?array $metadata = null, ?int $sequence = null, ?bool $showCondition = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/approval-rules'
        );

        $apiParams = [];
        $apiParams['condition'] = $condition;
        $apiParams['effect'] = $effect;
        $apiParams['name'] = $name;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['approver_contact_id'] = $approverContactId;
        $apiParams['approver_role'] = $approverRole;

        if (!is_null($approverType)) {
            $apiParams['approver_type'] = $approverType;
        }
        $apiParams['condition_parameters'] = $conditionParameters;
        $apiParams['cost_center_id'] = $costCenterId;
        $apiParams['effect_parameters'] = $effectParameters;
        $apiParams['metadata'] = $metadata;

        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }

        if (!is_null($showCondition)) {
            $apiParams['show_condition'] = $showCondition;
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/approval-rules/{id}'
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
    public function procurementApprovalRulesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/approval-rules/{id}'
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
     * @param ?string $approverContactId
     * @param ?string $approverRole
     * @param ?ApproverType $approverType
     * @param ?Condition $condition
     * @param ?array $conditionParameters
     * @param ?string $costCenterId
     * @param ?Effect $effect
     * @param ?array $effectParameters
     * @param ?array $metadata
     * @param ?string $name
     * @param ?int $sequence
     * @param ?bool $showCondition
     * @throws RevenexxException
     * @return array
     */
    public function procurementApprovalRulesUpdate(string $id, ?bool $active = null, ?string $approverContactId = null, ?string $approverRole = null, ?ApproverType $approverType = null, ?Condition $condition = null, ?array $conditionParameters = null, ?string $costCenterId = null, ?Effect $effect = null, ?array $effectParameters = null, ?array $metadata = null, ?string $name = null, ?int $sequence = null, ?bool $showCondition = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/approval-rules/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['approver_contact_id'] = $approverContactId;
        $apiParams['approver_role'] = $approverRole;

        if (!is_null($approverType)) {
            $apiParams['approver_type'] = $approverType;
        }

        if (!is_null($condition)) {
            $apiParams['condition'] = $condition;
        }
        $apiParams['condition_parameters'] = $conditionParameters;
        $apiParams['cost_center_id'] = $costCenterId;

        if (!is_null($effect)) {
            $apiParams['effect'] = $effect;
        }
        $apiParams['effect_parameters'] = $effectParameters;
        $apiParams['metadata'] = $metadata;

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

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/budget-releases/{id}'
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
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesRetry(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/budget-releases/{id}/retry'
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
     * @param string $id
     * @param string $note
     * @throws RevenexxException
     * @return array
     */
    public function procurementBudgetReleasesSettle(string $id, string $note): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/budget-releases/{id}/settle'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['note'] = $note;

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
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/direct-orders/{id}'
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
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersCommit(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/direct-orders/{id}/commit'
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
     * @param string $id
     * @param string $note
     * @throws RevenexxException
     * @return array
     */
    public function procurementDirectOrdersSettle(string $id, string $note): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/direct-orders/{id}/settle'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['note'] = $note;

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

        $apiParams = [];
        $apiParams['product_id'] = $productId;

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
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
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/pending-approvals/{id}'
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
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsApprove(string $id, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/pending-approvals/{id}/approve'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['reason'] = $reason;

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
     * @param string $id
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function procurementPendingApprovalsDecline(string $id, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/pending-approvals/{id}/decline'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['reason'] = $reason;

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
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestEventsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-request-events/{id}'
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

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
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
     * @param string $name
     * @param string $purchaseRequestId
     * @param float $quantity
     * @param ?array $configuration
     * @param ?string $costCenter
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?float $lineTotal
     * @param ?array $metadata
     * @param ?int $position
     * @param ?string $positionText
     * @param ?array $product
     * @param ?string $productId
     * @param ?string $sku
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?float $taxAmount
     * @param ?float $taxRate
     * @param ?ProcurementPurchaseRequestItemsCreateType $type
     * @param ?string $unit
     * @param ?float $unitPrice
     * @param ?array $userData
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsCreate(string $name, string $purchaseRequestId, float $quantity, ?array $configuration = null, ?string $costCenter = null, ?string $externalId = null, ?array $externalRefs = null, ?float $lineTotal = null, ?array $metadata = null, ?int $position = null, ?string $positionText = null, ?array $product = null, ?string $productId = null, ?string $sku = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?float $taxAmount = null, ?float $taxRate = null, ?ProcurementPurchaseRequestItemsCreateType $type = null, ?string $unit = null, ?float $unitPrice = null, ?array $userData = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-request-items'
        );

        $apiParams = [];
        $apiParams['name'] = $name;
        $apiParams['purchase_request_id'] = $purchaseRequestId;
        $apiParams['quantity'] = $quantity;
        $apiParams['configuration'] = $configuration;
        $apiParams['cost_center'] = $costCenter;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;

        if (!is_null($lineTotal)) {
            $apiParams['line_total'] = $lineTotal;
        }
        $apiParams['metadata'] = $metadata;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['position_text'] = $positionText;
        $apiParams['product'] = $product;
        $apiParams['product_id'] = $productId;
        $apiParams['sku'] = $sku;
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;

        if (!is_null($taxAmount)) {
            $apiParams['tax_amount'] = $taxAmount;
        }

        if (!is_null($taxRate)) {
            $apiParams['tax_rate'] = $taxRate;
        }

        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        $apiParams['unit'] = $unit;

        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        $apiParams['user_data'] = $userData;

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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-request-items/{id}'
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
    public function procurementPurchaseRequestItemsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-request-items/{id}'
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
     * @param ?array $configuration
     * @param ?string $costCenter
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?float $lineTotal
     * @param ?array $metadata
     * @param ?string $name
     * @param ?int $position
     * @param ?string $positionText
     * @param ?array $product
     * @param ?string $productId
     * @param ?string $purchaseRequestId
     * @param ?float $quantity
     * @param ?string $sku
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?float $taxAmount
     * @param ?float $taxRate
     * @param ?ProcurementPurchaseRequestItemsCreateType $type
     * @param ?string $unit
     * @param ?float $unitPrice
     * @param ?array $userData
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestItemsUpdate(string $id, ?array $configuration = null, ?string $costCenter = null, ?string $externalId = null, ?array $externalRefs = null, ?float $lineTotal = null, ?array $metadata = null, ?string $name = null, ?int $position = null, ?string $positionText = null, ?array $product = null, ?string $productId = null, ?string $purchaseRequestId = null, ?float $quantity = null, ?string $sku = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?float $taxAmount = null, ?float $taxRate = null, ?ProcurementPurchaseRequestItemsCreateType $type = null, ?string $unit = null, ?float $unitPrice = null, ?array $userData = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-request-items/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['configuration'] = $configuration;
        $apiParams['cost_center'] = $costCenter;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;

        if (!is_null($lineTotal)) {
            $apiParams['line_total'] = $lineTotal;
        }
        $apiParams['metadata'] = $metadata;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['position_text'] = $positionText;
        $apiParams['product'] = $product;
        $apiParams['product_id'] = $productId;

        if (!is_null($purchaseRequestId)) {
            $apiParams['purchase_request_id'] = $purchaseRequestId;
        }

        if (!is_null($quantity)) {
            $apiParams['quantity'] = $quantity;
        }
        $apiParams['sku'] = $sku;
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;

        if (!is_null($taxAmount)) {
            $apiParams['tax_amount'] = $taxAmount;
        }

        if (!is_null($taxRate)) {
            $apiParams['tax_rate'] = $taxRate;
        }

        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        $apiParams['unit'] = $unit;

        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
        }
        $apiParams['user_data'] = $userData;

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

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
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
     * @param ?Unmatched $unmatched
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsImport(array $rows, ?bool $dryRun = null, ?Unmatched $unmatched = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/purchase-requests/import'
        );

        $apiParams = [];
        $apiParams['rows'] = $rows;

        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }

        if (!is_null($unmatched)) {
            $apiParams['unmatched'] = $unmatched;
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
     * Removes a request that holds no lines and no approvals — one nothing was
     * submitted, reserved or signed for (RAD-427). A request with lines or
     * approvals is refused with 409 `request_has_lines` /
     * `request_has_approvals`, `details: { lines, approvals }`: cancel it
     * instead. Answers `{ deleted: true, id }`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-requests/{id}'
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
    public function procurementPurchaseRequestsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-requests/{id}'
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
     * @param ?array $billingAddress
     * @param ?BudgetBasis $budgetBasis
     * @param ?array $buyer
     * @param ?string $cartId
     * @param ?string $channelId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $customerOrderNumber
     * @param ?bool $discountIncludesZeroRated
     * @param ?array $discounts
     * @param ?string $externalId
     * @param ?string $externalRef
     * @param ?array $externalRefs
     * @param ?float $grandTotal
     * @param ?string $importedAt
     * @param ?int $itemCount
     * @param ?array $metadata
     * @param ?string $number
     * @param ?string $organizationId
     * @param ?array $payment
     * @param ?string $senderCountry
     * @param ?array $shipping
     * @param ?array $shippingAddress
     * @param ?float $shippingTotal
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?float $subtotal
     * @param ?float $taxTotal
     * @param ?array $userData
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsUpdate(string $id, ?array $billingAddress = null, ?BudgetBasis $budgetBasis = null, ?array $buyer = null, ?string $cartId = null, ?string $channelId = null, ?string $contactId = null, ?string $currency = null, ?string $customerOrderNumber = null, ?bool $discountIncludesZeroRated = null, ?array $discounts = null, ?string $externalId = null, ?string $externalRef = null, ?array $externalRefs = null, ?float $grandTotal = null, ?string $importedAt = null, ?int $itemCount = null, ?array $metadata = null, ?string $number = null, ?string $organizationId = null, ?array $payment = null, ?string $senderCountry = null, ?array $shipping = null, ?array $shippingAddress = null, ?float $shippingTotal = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?float $subtotal = null, ?float $taxTotal = null, ?array $userData = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-requests/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['billing_address'] = $billingAddress;
        $apiParams['budget_basis'] = $budgetBasis;
        $apiParams['buyer'] = $buyer;
        $apiParams['cart_id'] = $cartId;
        $apiParams['channel_id'] = $channelId;
        $apiParams['contact_id'] = $contactId;

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['customer_order_number'] = $customerOrderNumber;
        $apiParams['discount_includes_zero_rated'] = $discountIncludesZeroRated;
        $apiParams['discounts'] = $discounts;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_ref'] = $externalRef;
        $apiParams['external_refs'] = $externalRefs;

        if (!is_null($grandTotal)) {
            $apiParams['grand_total'] = $grandTotal;
        }
        $apiParams['imported_at'] = $importedAt;

        if (!is_null($itemCount)) {
            $apiParams['item_count'] = $itemCount;
        }
        $apiParams['metadata'] = $metadata;

        if (!is_null($number)) {
            $apiParams['number'] = $number;
        }
        $apiParams['organization_id'] = $organizationId;
        $apiParams['payment'] = $payment;
        $apiParams['sender_country'] = $senderCountry;
        $apiParams['shipping'] = $shipping;
        $apiParams['shipping_address'] = $shippingAddress;

        if (!is_null($shippingTotal)) {
            $apiParams['shipping_total'] = $shippingTotal;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;

        if (!is_null($subtotal)) {
            $apiParams['subtotal'] = $subtotal;
        }

        if (!is_null($taxTotal)) {
            $apiParams['tax_total'] = $taxTotal;
        }
        $apiParams['user_data'] = $userData;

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
     * @param string $id
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsApprove(string $id, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-requests/{id}/approve'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['reason'] = $reason;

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
     * @param string $id
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsCancel(string $id, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-requests/{id}/cancel'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['reason'] = $reason;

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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function procurementPurchaseRequestsOrder(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/procurement/purchase-requests/{id}/order'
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
     * @param ?int $limit
     * @throws RevenexxException
     * @return array
     */
    public function procurementReconcile(?int $limit = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/reconcile'
        );

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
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
     * @param string $cartId
     * @param array $items
     * @param ?array $billingAddress
     * @param ?array $buyer
     * @param ?string $channelId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $customerOrderNumber
     * @param ?string $externalRef
     * @param ?array $metadata
     * @param ?string $organizationId
     * @param ?array $payment
     * @param ?string $senderCountry
     * @param ?array $shipping
     * @param ?array $shippingAddress
     * @param ?array $userData
     * @throws RevenexxException
     * @return array
     */
    public function procurementSubmit(string $cartId, array $items, ?array $billingAddress = null, ?array $buyer = null, ?string $channelId = null, ?string $contactId = null, ?string $currency = null, ?string $customerOrderNumber = null, ?string $externalRef = null, ?array $metadata = null, ?string $organizationId = null, ?array $payment = null, ?string $senderCountry = null, ?array $shipping = null, ?array $shippingAddress = null, ?array $userData = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/submit'
        );

        $apiParams = [];
        $apiParams['cart_id'] = $cartId;
        $apiParams['items'] = $items;
        $apiParams['billing_address'] = $billingAddress;
        $apiParams['buyer'] = $buyer;
        $apiParams['channel_id'] = $channelId;
        $apiParams['contact_id'] = $contactId;

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['customer_order_number'] = $customerOrderNumber;
        $apiParams['external_ref'] = $externalRef;
        $apiParams['metadata'] = $metadata;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['payment'] = $payment;
        $apiParams['sender_country'] = $senderCountry;
        $apiParams['shipping'] = $shipping;
        $apiParams['shipping_address'] = $shippingAddress;
        $apiParams['user_data'] = $userData;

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
     * @param string $cartId
     * @param ?string $costCenterId
     * @param ?string $customerOrderNumber
     * @throws RevenexxException
     * @return array
     */
    public function procurementSubmitCart(string $cartId, ?string $costCenterId = null, ?string $customerOrderNumber = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/procurement/submit-cart'
        );

        $apiParams = [];
        $apiParams['cart_id'] = $cartId;
        $apiParams['cost_center_id'] = $costCenterId;
        $apiParams['customer_order_number'] = $customerOrderNumber;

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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $name],
            '/v1/procurement/vocabularies/{name}'
        );

        $apiParams = [];
        $apiParams['name'] = $name;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
