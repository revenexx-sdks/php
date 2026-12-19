<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class HelpOnboarding extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Per contact the start checklist and the tours, whether a prepared list was
     * used, and the tours a sales user can show. A sales user needs
     * revenexx.help.onboarding.read and the customer in its scope.
     *
     * @param string $organizationId
     * @param ?string $lang
     * @throws RevenexxException
     * @return array
     */
    public function helpOnboardingGet(string $organizationId, ?string $lang = null): array
    {
        $apiPath = str_replace(
            ['{organization_id}'],
            [\rawurlencode(Client::simpleValue($organizationId, false, false))],
            '/v1/help/customers/{organization_id}/onboarding'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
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
