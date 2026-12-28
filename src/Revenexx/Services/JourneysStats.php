<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysStats extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * List step counters
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $journeyId
     * @param ?string $version
     * @param ?string $stepKey
     * @param ?string $entered
     * @param ?string $passed
     * @param ?string $sent
     * @param ?string $skipped
     * @param ?string $failed
     * @param ?string $exited
     * @param ?string $clicked
     * @param ?string $goalReached
     * @throws RevenexxException
     * @return array
     */
    public function journeysStatsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $journeyId = null, ?string $version = null, ?string $stepKey = null, ?string $entered = null, ?string $passed = null, ?string $sent = null, ?string $skipped = null, ?string $failed = null, ?string $exited = null, ?string $clicked = null, ?string $goalReached = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/step-stats'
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
        if (!is_null($journeyId)) {
            Client::appendQuery($apiQuery, 'journey_id', $journeyId, 'form', true, false);
        }
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
        }
        if (!is_null($stepKey)) {
            Client::appendQuery($apiQuery, 'step_key', $stepKey, 'form', true, false);
        }
        if (!is_null($entered)) {
            Client::appendQuery($apiQuery, 'entered', $entered, 'form', true, false);
        }
        if (!is_null($passed)) {
            Client::appendQuery($apiQuery, 'passed', $passed, 'form', true, false);
        }
        if (!is_null($sent)) {
            Client::appendQuery($apiQuery, 'sent', $sent, 'form', true, false);
        }
        if (!is_null($skipped)) {
            Client::appendQuery($apiQuery, 'skipped', $skipped, 'form', true, false);
        }
        if (!is_null($failed)) {
            Client::appendQuery($apiQuery, 'failed', $failed, 'form', true, false);
        }
        if (!is_null($exited)) {
            Client::appendQuery($apiQuery, 'exited', $exited, 'form', true, false);
        }
        if (!is_null($clicked)) {
            Client::appendQuery($apiQuery, 'clicked', $clicked, 'form', true, false);
        }
        if (!is_null($goalReached)) {
            Client::appendQuery($apiQuery, 'goal_reached', $goalReached, 'form', true, false);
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
     * Returns the counters of one step in one journey version, such as how many
     * entered, passed, were sent a message or left. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysStatsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/step-stats/{id}'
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
