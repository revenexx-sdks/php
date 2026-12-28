<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class LoyaltyVocabularies extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Lists the closed value sets of this app, such as programme kinds and
     * agreement states, with their names and titles. Read one by name for its
     * values.
     *
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/vocabularies'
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
     * Returns one value set: every value with its title, description, tone and
     * whether it is final. An unknown name answers 404.
     *
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyVocabulariesGet(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/loyalty/vocabularies/{name}'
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
