<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CampaignsVocabularies extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Lists the closed value sets this app uses, such as campaign statuses and
     * goal metrics, with their titles in English and German. Read one by name for
     * its values.
     *
     * @throws RevenexxException
     * @return array
     */
    public function campaignsVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/vocabularies'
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
     * Returns every value of one set with its title in English and German, a tone
     * and whether the value is final. An unknown name answers 404.
     *
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function campaignsVocabulariesGet(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/campaigns/vocabularies/{name}'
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
