<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class NewsAudiences extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * How many each entry of a draft's audience reaches, counted by the app that
     * knows it (customers, audiences, sales users). An entry whose app cannot be
     * asked is marked `counted: false`.
     *
     * @param ?string $announcementId
     * @throws RevenexxException
     * @return array
     */
    public function newsAudiencesPreview(?string $announcementId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/news/audiences/preview'
        );

        $apiQuery = [];
        if (!is_null($announcementId)) {
            Client::appendQuery($apiQuery, 'announcement_id', $announcementId, 'form', true, false);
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
}
