<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysTimeline extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?enrollment_id=` for one person's timeline.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $enrollmentId
     * @param ?string $journeyId
     * @param ?string $version
     * @param ?string $stepKey
     * @param ?string $kind
     * @param ?string $outcome
     * @param ?string $eventKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysTimelineList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $enrollmentId = null, ?string $journeyId = null, ?string $version = null, ?string $stepKey = null, ?string $kind = null, ?string $outcome = null, ?string $eventKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/enrollment-events'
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
        if (!is_null($enrollmentId)) {
            Client::appendQuery($apiQuery, 'enrollment_id', $enrollmentId, 'form', true, false);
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
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($outcome)) {
            Client::appendQuery($apiQuery, 'outcome', $outcome, 'form', true, false);
        }
        if (!is_null($eventKey)) {
            Client::appendQuery($apiQuery, 'event_key', $eventKey, 'form', true, false);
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
     * Returns one entry in the history of an enrollment: what happened, at which
     * step, when and with what outcome. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysTimelineGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/enrollment-events/{id}'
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
