<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class VisitsMy extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The caller's own appointments of the day in time order, tasks due by its
     * end, open visits, and busy times.
     *
     * @param ?string $date
     * @throws RevenexxException
     * @return array
     */
    public function visitsAgendaDay(?string $date = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/agenda'
        );

        $apiQuery = [];
        if (!is_null($date)) {
            Client::appendQuery($apiQuery, 'date', $date, 'form', true, false);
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
     * Every recording in plain words, whether it is on, who can see it, and the
     * retention period. No setting switches this answer off.
     *
     * @throws RevenexxException
     * @return array
     */
    public function visitsMyRecording(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/my/recording'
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
