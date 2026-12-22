<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PipelineCreateValueBasis;
use Revenexx\Enums\PipelineCreateWonRule;
use Revenexx\Enums\PipelineUpdateValueBasis;
use Revenexx\Enums\PipelineUpdateWonRule;

class PipelinePipelines extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Seeds once what an installation seeds: one default pipeline (qualified 20,
     * needs clarified 40, quote sent 60 reached by "quote sent", negotiation 80,
     * won, lost) and the loss reasons. A second call adds nothing.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesSeed(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/defaults'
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
     * The pipelines with their stages and the open opportunities in the caller's
     * reach. A sales user gets the active pipelines with their active stages; a
     * Cockpit user all, or `active=true|false`.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/pipelines'
        );

        $apiQuery = [];
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Creates a pipeline with its open stages; it gets one won and one lost stage
     * after them. The first pipeline of a tenant is the default.
     *
     * @param string $name
     * @param ?string $code
     * @param ?string $defaultCurrency
     * @param string|\Revenexx\Omitted|null $description
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?array $stages
     * @param ?int $staleAfterDays
     * @param ?PipelineCreateValueBasis $valueBasis
     * @param ?PipelineCreateWonRule $wonRule
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesCreate(string $name, ?string $code = null, ?string $defaultCurrency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?array $stages = null, ?int $staleAfterDays = null, ?PipelineCreateValueBasis $valueBasis = null, ?PipelineCreateWonRule $wonRule = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/pipelines'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($defaultCurrency)) {
            $apiParams['default_currency'] = $defaultCurrency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($stages)) {
            $apiParams['stages'] = $stages;
        }
        if (!is_null($staleAfterDays)) {
            $apiParams['stale_after_days'] = $staleAfterDays;
        }
        if (!is_null($valueBasis)) {
            $apiParams['value_basis'] = $valueBasis;
        }
        if (!is_null($wonRule)) {
            $apiParams['won_rule'] = $wonRule;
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
     * Deletes a pipeline that never held an opportunity, in the trash or not.
     * Otherwise it is switched off.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/pipelines/{id}'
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
     * One pipeline with its stages, open ones in order, then won, then lost.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/pipelines/{id}'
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
     * Changes the name, default currency, won rule, value basis, stuck days,
     * order, default flag or active flag. A pipeline that holds opportunities is
     * switched off, never deleted; the default pipeline cannot be switched off. A
     * changed value basis re-applies to its open opportunities.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $defaultCurrency
     * @param string|\Revenexx\Omitted|null $description
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?string $name
     * @param ?int $position
     * @param ?int $staleAfterDays
     * @param ?PipelineUpdateValueBasis $valueBasis
     * @param ?PipelineUpdateWonRule $wonRule
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesUpdate(string $id, ?bool $active = null, ?string $defaultCurrency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, ?int $staleAfterDays = null, ?PipelineUpdateValueBasis $valueBasis = null, ?PipelineUpdateWonRule $wonRule = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/pipelines/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($defaultCurrency)) {
            $apiParams['default_currency'] = $defaultCurrency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($staleAfterDays)) {
            $apiParams['stale_after_days'] = $staleAfterDays;
        }
        if (!is_null($valueBasis)) {
            $apiParams['value_basis'] = $valueBasis;
        }
        if (!is_null($wonRule)) {
            $apiParams['won_rule'] = $wonRule;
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
     * The open stages as columns in order and the won and lost stage apart as
     * closed columns, each with its count, its sums per currency (never across
     * currencies) and its first cards by close date. `stage_id` and `offset` read
     * further cards of one column. With `flat=true` the cards come as one list
     * `cards` and the column figures as `totals`, as the Cockpit's board view
     * reads them.
     *
     * @param string $id
     * @param ?bool $closed
     * @param ?string $owner
     * @param ?string $closeFrom
     * @param ?string $closeTo
     * @param ?string $stageId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?bool $flat
     * @throws RevenexxException
     * @return array
     */
    public function pipelinePipelinesBoard(string $id, ?bool $closed = null, ?string $owner = null, ?string $closeFrom = null, ?string $closeTo = null, ?string $stageId = null, ?int $limit = null, ?int $offset = null, ?bool $flat = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/pipelines/{id}/board'
        );

        $apiQuery = [];
        if (!is_null($closed)) {
            Client::appendQuery($apiQuery, 'closed', $closed, 'form', true, false);
        }
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
        }
        if (!is_null($closeFrom)) {
            Client::appendQuery($apiQuery, 'close_from', $closeFrom, 'form', true, false);
        }
        if (!is_null($closeTo)) {
            Client::appendQuery($apiQuery, 'close_to', $closeTo, 'form', true, false);
        }
        if (!is_null($stageId)) {
            Client::appendQuery($apiQuery, 'stage_id', $stageId, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($flat)) {
            Client::appendQuery($apiQuery, 'flat', $flat, 'form', true, false);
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
