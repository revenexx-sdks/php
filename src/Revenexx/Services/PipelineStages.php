<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ReachedBy;

class PipelineStages extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Adds an open stage before the won and lost stage. A pipeline keeps exactly
     * one won and one lost stage.
     *
     * @param string $id
     * @param string $name
     * @param int $probability
     * @param ?array $labels
     * @param ?int $position
     * @param ?ReachedBy $reachedBy
     * @param ?int $staleAfterDays
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineStagesCreate(string $id, string $name, int $probability, ?array $labels = null, ?int $position = null, ?ReachedBy $reachedBy = null, ?int $staleAfterDays = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/pipelines/{id}/stages'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['labels'] = $labels;
        $apiParams['name'] = $name;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['probability'] = $probability;
        $apiParams['reached_by'] = $reachedBy;
        $apiParams['stale_after_days'] = $staleAfterDays;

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
     * Takes every open stage of the pipeline once, in the new order. Won and lost
     * stay after them.
     *
     * @param string $id
     * @param array $stageIds
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineStagesOrder(string $id, array $stageIds, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/pipelines/{id}/stages/order'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['stage_ids'] = $stageIds;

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
     * Deletes an open stage no opportunity and no history row names. Otherwise it
     * is switched off.
     *
     * @param string $id
     * @param string $stageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineStagesDelete(string $id, string $stageId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{stage_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($stageId, false, false))],
            '/v1/pipeline/pipelines/{id}/stages/{stage_id}'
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
     * Changes a stage's name, probability, fact, stuck days or active flag. A
     * changed probability applies to the open opportunities in the stage; their
     * history keeps the probability at entry. Won and lost keep their probability
     * and cannot be switched off.
     *
     * @param string $id
     * @param string $stageId
     * @param ?bool $active
     * @param ?array $labels
     * @param ?string $name
     * @param ?int $probability
     * @param ?ReachedBy $reachedBy
     * @param ?int $staleAfterDays
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineStagesUpdate(string $id, string $stageId, ?bool $active = null, ?array $labels = null, ?string $name = null, ?int $probability = null, ?ReachedBy $reachedBy = null, ?int $staleAfterDays = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{stage_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($stageId, false, false))],
            '/v1/pipeline/pipelines/{id}/stages/{stage_id}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['labels'] = $labels;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($probability)) {
            $apiParams['probability'] = $probability;
        }
        $apiParams['reached_by'] = $reachedBy;
        $apiParams['stale_after_days'] = $staleAfterDays;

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
}
