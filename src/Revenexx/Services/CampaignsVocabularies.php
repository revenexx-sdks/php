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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function campaignsVocabulariesGet(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [(string) $name],
            '/v1/campaigns/vocabularies/{name}'
        );

        $apiParams = [];
        $apiParams['name'] = $name;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
