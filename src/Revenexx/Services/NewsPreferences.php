<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class NewsPreferences extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The person's settings per category and channel, quiet hours and digest, as
     * the messaging service keeps them for the person the gateway named.
     *
     * @throws RevenexxException
     * @return array
     */
    public function newsPreferencesGet(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/news/my/preferences'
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
     * Only what the body names changes: `choices[]` (`{app, category, channel,
     * enabled}`, `enabled: null` back to the default), `quiet_hours` (`{start,
     * end}` or null), `digest` (`{enabled}` or null). Any other field — a
     * person above all — is refused with 422.
     *
     * @param ?array $choices
     * @param array|\Revenexx\Omitted|null $digest
     * @param array|\Revenexx\Omitted|null $quietHours
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsPreferencesSet(?array $choices = null, array|\Revenexx\Omitted|null $digest = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $quietHours = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/news/my/preferences'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($choices)) {
            $apiParams['choices'] = $choices;
        }
        if ($digest !== \Revenexx\Omitted::Value) {
            $apiParams['digest'] = $digest;
        }
        if ($quietHours !== \Revenexx\Omitted::Value) {
            $apiParams['quiet_hours'] = $quietHours;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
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
