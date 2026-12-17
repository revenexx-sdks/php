<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class VisitsOffline extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The caller's appointments of the next 14 days, open visits, open tasks, own
     * activities of the last 30 days, templates, value lists and the recording
     * policy, with the time it was made.
     *
     * @throws RevenexxException
     * @return array
     */
    public function visitsOfflineBundle(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/offline-bundle'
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
