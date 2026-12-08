<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\MarketplaceListInstalledKind;

class Marketplace extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The apps, Cubes, integrations and themes the tenant has installed, each
     * with the version it runs and whether it is active or suspended. The tenant
     * is the one the credential belongs to; there is no way to ask about another.
     * Kept for up to a minute.
     *
     * @param ?MarketplaceListInstalledKind $kind
     * @throws RevenexxException
     * @return array
     */
    public function marketplaceListInstalled(?MarketplaceListInstalledKind $kind = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketplace/installed'
        );

        $apiParams = [];

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
