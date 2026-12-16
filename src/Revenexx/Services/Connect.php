<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class Connect extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Called by an app, with the platform's app context, for a connection its own
     * manifest declares under `connections`. The tenant is the credential's;
     * provider and scopes come from the declaration, and `scopes` can only narrow
     * them. The answer is never cached by the gateway and carries `Cache-Control:
     * no-store`.
     *
     * @param string $key
     * @param ?array $scopes
     * @throws RevenexxException
     * @return array
     */
    public function connectCreateToken(string $key, ?array $scopes = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/connect/tokens'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;

        if (!is_null($scopes)) {
            $apiParams['scopes'] = $scopes;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
