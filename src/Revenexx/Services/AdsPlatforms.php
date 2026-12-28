<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AdsPlatformsAccountsPlatform;
use Revenexx\Enums\PlatformAccountAddPlatform;

class AdsPlatforms extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Conversion actions for uploaded clicks at Google Ads, pixels at Meta,
     * nothing at LinkedIn.
     *
     * @param string $adAccountId
     * @throws RevenexxException
     * @return array
     */
    public function adsPlatformsTargets(string $adAccountId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/conversion-targets'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'ad_account_id', $adAccountId, 'form', true, false);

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
     * Read from the platform on every call. `added` marks an account that is
     * already here.
     *
     * @param AdsPlatformsAccountsPlatform $platform
     * @throws RevenexxException
     * @return array
     */
    public function adsPlatformsAccounts(AdsPlatformsAccountsPlatform $platform): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/platform-accounts'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'platform', $platform, 'form', true, false);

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
     * Name and currency are the platform's. From then on this app imports its
     * spend, sends its conversions and uploads its audiences itself.
     *
     * @param string $externalAccountId
     * @param PlatformAccountAddPlatform $platform
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsPlatformsAdd(string $externalAccountId, PlatformAccountAddPlatform $platform, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/platform-accounts'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['external_account_id'] = $externalAccountId;
        $apiParams['platform'] = $platform;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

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

    /**
     * One item per platform: `state` is `connected` or the reason it is not, and
     * what this app does there. Asks Connect, never the platform.
     *
     * @throws RevenexxException
     * @return array
     */
    public function adsPlatformsList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/platforms'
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
