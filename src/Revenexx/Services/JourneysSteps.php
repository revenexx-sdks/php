<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysSteps extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?journey_version_id=` or `?journey_id=&version=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $journeyVersionId
     * @param ?string $journeyId
     * @param ?string $version
     * @param ?string $key
     * @param ?string $kind
     * @param ?string $label
     * @param ?string $nextKey
     * @param ?string $yesKey
     * @param ?string $noKey
     * @param ?string $position
     * @throws RevenexxException
     * @return array
     */
    public function journeysStepsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $journeyVersionId = null, ?string $journeyId = null, ?string $version = null, ?string $key = null, ?string $kind = null, ?string $label = null, ?string $nextKey = null, ?string $yesKey = null, ?string $noKey = null, ?string $position = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/steps'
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
        if (!is_null($journeyVersionId)) {
            Client::appendQuery($apiQuery, 'journey_version_id', $journeyVersionId, 'form', true, false);
        }
        if (!is_null($journeyId)) {
            Client::appendQuery($apiQuery, 'journey_id', $journeyId, 'form', true, false);
        }
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
        }
        if (!is_null($key)) {
            Client::appendQuery($apiQuery, 'key', $key, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($label)) {
            Client::appendQuery($apiQuery, 'label', $label, 'form', true, false);
        }
        if (!is_null($nextKey)) {
            Client::appendQuery($apiQuery, 'next_key', $nextKey, 'form', true, false);
        }
        if (!is_null($yesKey)) {
            Client::appendQuery($apiQuery, 'yes_key', $yesKey, 'form', true, false);
        }
        if (!is_null($noKey)) {
            Client::appendQuery($apiQuery, 'no_key', $noKey, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * Returns one step of one journey version, with its kind, its settings and
     * where it leads. Saving a draft writes its step rows anew, so a row id of a
     * draft does not last. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysStepsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/steps/{id}'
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
