<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysJobs extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Executes due steps of all live journeys, oldest first, in chunks, within
     * the budget (setting step_budget_ms). Also the five-minute schedule
     * run-steps.
     *
     * @param ?int $budgetMs
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysJobsSteps(?int $budgetMs = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/steps/run'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($budgetMs)) {
            $apiParams['budget_ms'] = $budgetMs;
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
     * Date triggers that are due today, then the three-hour sweep over carts,
     * orders, subscriptions and audience joins. The sweep is an idempotent
     * backstop to the delivered announcements: it hands each row to the same
     * handler under the same key, so an announcement and its swept row never act
     * twice, and one the platform failed to deliver is still acted on within the
     * hour. The answer also names the templates whose availability the run
     * corrected (`templates_settled`). Also the hourly schedule run-triggers.
     *
     * @param ?bool $force
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysJobsTriggers(?bool $force = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/triggers/run'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($force)) {
            $apiParams['force'] = $force;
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
}
