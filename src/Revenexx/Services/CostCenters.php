<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Discarded;
use Revenexx\Enums\BudgetType;
use Revenexx\Enums\Conditions;
use Revenexx\Enums\CostCentersRestrictionsCreateType;
use Revenexx\Enums\CostCentersVocabularyName;

class CostCenters extends Service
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
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Discarded $discarded
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Discarded $discarded = null): array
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
     * @param string $costCenterId
     * @param string $name
     * @param ?bool $active
     * @param ?float $initialValue
     * @param ?array $metadata
     * @param ?int $periodLength
     * @param ?string $periodStart
     * @param ?bool $recurring
     * @param ?int $sequence
     * @param ?array $takeover
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsCreate(string $costCenterId, string $name, ?bool $active = null, ?float $initialValue = null, ?array $metadata = null, ?int $periodLength = null, ?string $periodStart = null, ?bool $recurring = null, ?int $sequence = null, ?array $takeover = null, ?string $idempotencyKey = null): array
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
        $apiParams['metadata'] = $metadata;
        $apiParams['name'] = $name;
        $apiParams['period_length'] = $periodLength;
        $apiParams['period_start'] = $periodStart;

        if (!is_null($recurring)) {
            $apiParams['recurring'] = $recurring;
        }

        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }
        $apiParams['takeover'] = $takeover;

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
     * @param ?string $today
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsRollover(?string $today = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/budgets/rollover/run'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['today'] = $today;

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
     * @param string $id
     * @param ?bool $active
     * @param ?string $costCenterId
     * @param ?float $initialValue
     * @param ?array $metadata
     * @param ?string $name
     * @param ?int $periodLength
     * @param ?string $periodStart
     * @param ?bool $recurring
     * @param ?int $sequence
     * @param ?array $takeover
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsUpdate(string $id, ?bool $active = null, ?string $costCenterId = null, ?float $initialValue = null, ?array $metadata = null, ?string $name = null, ?int $periodLength = null, ?string $periodStart = null, ?bool $recurring = null, ?int $sequence = null, ?array $takeover = null, ?string $idempotencyKey = null): array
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
        $apiParams['metadata'] = $metadata;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['period_length'] = $periodLength;
        $apiParams['period_start'] = $periodStart;

        if (!is_null($recurring)) {
            $apiParams['recurring'] = $recurring;
        }

        if (!is_null($sequence)) {
            $apiParams['sequence'] = $sequence;
        }
        $apiParams['takeover'] = $takeover;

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
     * @param string $actor
     * @param ?float $amount
     * @param ?string $currency
     * @param ?string $note
     * @param ?float $target
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsAdjust(string $id, string $actor, ?float $amount = null, ?string $currency = null, ?string $note = null, ?float $target = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budgets/{id}/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['actor'] = $actor;
        $apiParams['amount'] = $amount;
        $apiParams['currency'] = $currency;
        $apiParams['note'] = $note;
        $apiParams['target'] = $target;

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
     * @param ?string $actor
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersBudgetsDiscard(string $id, ?string $actor = null, ?string $note = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/budgets/{id}/discard'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['actor'] = $actor;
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
     * @param array $allocations
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?bool $dryRun
     * @param ?string $note
     * @param ?string $orderId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCommit(array $allocations, ?string $contactId = null, ?string $currency = null, ?bool $dryRun = null, ?string $note = null, ?string $orderId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/commit'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['allocations'] = $allocations;
        $apiParams['contact_id'] = $contactId;
        $apiParams['currency'] = $currency;

        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        $apiParams['note'] = $note;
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
     * @param string $purchaseRequestId
     * @param ?array $allocations
     * @param ?string $currency
     * @param ?string $note
     * @param ?string $orderId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersConfirm(string $purchaseRequestId, ?array $allocations = null, ?string $currency = null, ?string $note = null, ?string $orderId = null, ?string $idempotencyKey = null): array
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
        $apiParams['currency'] = $currency;
        $apiParams['note'] = $note;
        $apiParams['order_id'] = $orderId;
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
     * @param string $contactId
     * @param ?string $currency
     * @param ?array $metadata
     * @param ?float $monetaryLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsCreate(string $contactId, ?string $currency = null, ?array $metadata = null, ?float $monetaryLimit = null, ?string $idempotencyKey = null): array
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
        $apiParams['metadata'] = $metadata;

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
     * @param string $id
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?array $metadata
     * @param ?float $monetaryLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersContactLimitsUpdate(string $id, ?string $contactId = null, ?string $currency = null, ?array $metadata = null, ?float $monetaryLimit = null, ?string $idempotencyKey = null): array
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
        $apiParams['metadata'] = $metadata;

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
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $punchoutAccountCode
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCostCentersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $punchoutAccountCode = null, ?string $externalId = null): array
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
     * @param string $code
     * @param string $name
     * @param string $organizationId
     * @param ?string $accountableContactId
     * @param ?bool $active
     * @param ?BudgetType $budgetType
     * @param ?string $currency
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?array $metadata
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCostCentersCreate(string $code, string $name, string $organizationId, ?string $accountableContactId = null, ?bool $active = null, ?BudgetType $budgetType = null, ?string $currency = null, ?string $externalId = null, ?array $externalRefs = null, ?array $metadata = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/cost-centers'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['accountable_contact_id'] = $accountableContactId;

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
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['metadata'] = $metadata;
        $apiParams['name'] = $name;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;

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
    public function costCentersCostCentersDelete(string $id, ?string $idempotencyKey = null): array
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCostCentersGet(string $id): array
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
     * @param string $id
     * @param ?string $accountableContactId
     * @param ?bool $active
     * @param ?BudgetType $budgetType
     * @param ?string $code
     * @param ?string $currency
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?array $metadata
     * @param ?string $name
     * @param ?string $organizationId
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCostCentersUpdate(string $id, ?string $accountableContactId = null, ?bool $active = null, ?BudgetType $budgetType = null, ?string $code = null, ?string $currency = null, ?string $externalId = null, ?array $externalRefs = null, ?array $metadata = null, ?string $name = null, ?string $organizationId = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['accountable_contact_id'] = $accountableContactId;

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
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['metadata'] = $metadata;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;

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
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCostCentersArchive(string $id, ?string $idempotencyKey = null): array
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
     * @param string $id
     * @param float $amount
     * @param ?string $actor
     * @param ?string $currency
     * @param ?string $note
     * @param ?string $orderId
     * @param ?string $purchaseRequestId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersCostCentersConsume(string $id, float $amount, ?string $actor = null, ?string $currency = null, ?string $note = null, ?string $orderId = null, ?string $purchaseRequestId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/cost-centers/cost-centers/{id}/consume'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['actor'] = $actor;
        $apiParams['amount'] = $amount;
        $apiParams['currency'] = $currency;
        $apiParams['note'] = $note;
        $apiParams['order_id'] = $orderId;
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
     * @param float $amount
     * @param ?array $conditions
     * @param ?string $contactId
     * @param ?string $costCenterId
     * @param ?string $currency
     * @param ?string $punchoutAccountCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersEvaluate(float $amount, ?array $conditions = null, ?string $contactId = null, ?string $costCenterId = null, ?string $currency = null, ?string $punchoutAccountCode = null, ?string $idempotencyKey = null): array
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
        $apiParams['contact_id'] = $contactId;

        if (!is_null($costCenterId)) {
            $apiParams['cost_center_id'] = $costCenterId;
        }
        $apiParams['currency'] = $currency;
        $apiParams['punchout_account_code'] = $punchoutAccountCode;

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
     * @param string $key
     * @param string $orderId
     * @param ?array $allocations
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRelease(string $key, string $orderId, ?array $allocations = null, ?string $contactId = null, ?string $currency = null, ?string $note = null, ?string $idempotencyKey = null): array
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
        $apiParams['contact_id'] = $contactId;
        $apiParams['currency'] = $currency;
        $apiParams['key'] = $key;
        $apiParams['note'] = $note;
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
     * @param array $allocations
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?bool $dryRun
     * @param ?string $note
     * @param ?string $purchaseRequestId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersReserve(array $allocations, ?string $contactId = null, ?string $currency = null, ?bool $dryRun = null, ?string $note = null, ?string $purchaseRequestId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/reserve'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['allocations'] = $allocations;
        $apiParams['contact_id'] = $contactId;
        $apiParams['currency'] = $currency;

        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        $apiParams['note'] = $note;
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
     * @param array $allocations
     * @param string $purchaseRequestId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersReserveAdjust(array $allocations, string $purchaseRequestId, ?string $contactId = null, ?string $currency = null, ?string $note = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/reserve/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['allocations'] = $allocations;
        $apiParams['contact_id'] = $contactId;
        $apiParams['currency'] = $currency;
        $apiParams['note'] = $note;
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
     * @param string $costCenterId
     * @param array $parameters
     * @param CostCentersRestrictionsCreateType $type
     * @param ?bool $active
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsCreate(string $costCenterId, array $parameters, CostCentersRestrictionsCreateType $type, ?bool $active = null, ?string $idempotencyKey = null): array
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
     * @param string $id
     * @param ?bool $active
     * @param ?string $costCenterId
     * @param ?array $parameters
     * @param ?CostCentersRestrictionsCreateType $type
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersRestrictionsUpdate(string $id, ?bool $active = null, ?string $costCenterId = null, ?array $parameters = null, ?CostCentersRestrictionsCreateType $type = null, ?string $idempotencyKey = null): array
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
     * @param array $lines
     * @param string $organizationId
     * @param ?string $contactId
     * @param ?string $punchoutAccountCode
     * @param ?array $roles
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersUsable(array $lines, string $organizationId, ?string $contactId = null, ?string $punchoutAccountCode = null, ?array $roles = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cost-centers/usable'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        $apiParams['lines'] = $lines;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['punchout_account_code'] = $punchoutAccountCode;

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
     * @param string $purchaseRequestId
     * @param ?array $allocations
     * @param ?string $currency
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function costCentersWithdraw(string $purchaseRequestId, ?array $allocations = null, ?string $currency = null, ?string $note = null, ?string $idempotencyKey = null): array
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
        $apiParams['currency'] = $currency;
        $apiParams['note'] = $note;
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
