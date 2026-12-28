<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysVocabularies extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Lists the closed lists this app enforces, such as journey statuses,
     * triggers and step kinds. The values are not included; read one list by name
     * for them.
     *
     * @throws RevenexxException
     * @return array
     */
    public function journeysVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/vocabularies'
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

    /**
     * Returns one list with its values in display order, each with its stored
     * key, its titles and a tone. An unknown name answers 404.
     *
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function journeysVocabulariesGet(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/journeys/vocabularies/{name}'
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
