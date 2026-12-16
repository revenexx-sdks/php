<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class Settings extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The tenant's effective settings for the app — the declared schema's
     * defaults merged with stored tenant/market values. Sensitive settings are
     * masked (listed in `masked`, omitted from `settings`).
     *
     * @param string $app
     * @param ?string $market
     * @throws RevenexxException
     * @return array
     */
    public function settingsGetAppSettings(string $app, ?string $market = null): array
    {
        $apiPath = str_replace(
            ['{app}'],
            [\rawurlencode(Client::simpleValue($app, false, false))],
            '/v1/settings/apps/{app}'
        );

        $apiQuery = [];
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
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
     * The domains the tenant bound to a Sales Portal theme in Experience Studio,
     * with the pages a sign-in, new-password and invitation link on each opens. A
     * sales rep's mailed links point at these. Never among the storefronts.
     *
     * @throws RevenexxException
     * @return array
     */
    public function settingsListPortals(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/settings/portals'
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
     * The shops the tenant runs: its active web domains in Experience Studio,
     * with the market each is bound to and the page a sign-in link on it lands
     * on. Sign-in and account links point at these.
     *
     * @throws RevenexxException
     * @return array
     */
    public function settingsListStorefronts(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/settings/storefronts'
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
     * The people who sign in to the tenant's Cockpit, for an app that offers one
     * of them — as the person responsible for a task, say. Read by an app only:
     * the request carries the platform's app context, and the app's installation
     * must hold `identity: team` with read access, consented to by the tenant;
     * otherwise the answer is 403 `identity_team_not_granted`. Each member's
     * e-mail address takes the separate grant `identity: team_email`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function settingsListTeam(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/settings/team'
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
