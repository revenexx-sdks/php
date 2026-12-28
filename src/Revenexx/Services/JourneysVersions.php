<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysVersions extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?journey_id=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $journeyId
     * @param ?string $version
     * @param ?string $state
     * @param ?string $entryKey
     * @param ?string $stepCount
     * @param ?string $publishedBy
     * @param ?string $notes
     * @throws RevenexxException
     * @return array
     */
    public function journeysVersionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $journeyId = null, ?string $version = null, ?string $state = null, ?string $entryKey = null, ?string $stepCount = null, ?string $publishedBy = null, ?string $notes = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/versions'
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
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($entryKey)) {
            Client::appendQuery($apiQuery, 'entry_key', $entryKey, 'form', true, false);
        }
        if (!is_null($stepCount)) {
            Client::appendQuery($apiQuery, 'step_count', $stepCount, 'form', true, false);
        }
        if (!is_null($publishedBy)) {
            Client::appendQuery($apiQuery, 'published_by', $publishedBy, 'form', true, false);
        }
        if (!is_null($notes)) {
            Client::appendQuery($apiQuery, 'notes', $notes, 'form', true, false);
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
     * Returns one version of a journey with its `state` (`draft`, `live` or
     * `retired`), its first step and its whole graph. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysVersionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/versions/{id}'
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
