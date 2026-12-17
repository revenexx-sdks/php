<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class PipelineForecast extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Open opportunities by the month of their expected close date, a row overdue
     * for passed dates and undated for none, and what was won per month; one row
     * per currency, never converted. `owner=me` always answers; another owner
     * needs the team right and the tenant's switch.
     *
     * @param ?string $pipelineId
     * @param ?string $from
     * @param ?string $to
     * @param ?string $owner
     * @throws RevenexxException
     * @return array
     */
    public function pipelineForecastMonths(?string $pipelineId = null, ?string $from = null, ?string $to = null, ?string $owner = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/forecast'
        );

        $apiQuery = [];
        if (!is_null($pipelineId)) {
            Client::appendQuery($apiQuery, 'pipeline_id', $pipelineId, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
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
     * The forecast rows per owner, for the opportunities in the scope of the team
     * right, while the tenant's switch forecast_per_person is on.
     *
     * @param ?string $pipelineId
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function pipelineForecastByOwner(?string $pipelineId = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/forecast/by-owner'
        );

        $apiQuery = [];
        if (!is_null($pipelineId)) {
            Client::appendQuery($apiQuery, 'pipeline_id', $pipelineId, 'form', true, false);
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

    /**
     * Count, open and weighted value of the open opportunities in reach, one
     * total per currency, and per stage and currency for one pipeline.
     *
     * @param ?string $pipelineId
     * @throws RevenexxException
     * @return array
     */
    public function pipelineForecastSummary(?string $pipelineId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/summary'
        );

        $apiQuery = [];
        if (!is_null($pipelineId)) {
            Client::appendQuery($apiQuery, 'pipeline_id', $pipelineId, 'form', true, false);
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
