<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class AdsLinks extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?campaign_id=` for one campaign, `?campaign_id=` empty via the
     * Cockpit for unmapped ones, `?ad_account_id=`. Mapping books the imported
     * spend into the campaign.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $adAccountId
     * @param ?string $externalCampaignId
     * @param ?string $externalName
     * @param ?string $campaignId
     * @throws RevenexxException
     * @return array
     */
    public function adsLinksList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $adAccountId = null, ?string $externalCampaignId = null, ?string $externalName = null, ?string $campaignId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/campaign-links'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($adAccountId)) {
            Client::appendQuery($apiQuery, 'ad_account_id', $adAccountId, 'form', true, false);
        }
        if (!is_null($externalCampaignId)) {
            Client::appendQuery($apiQuery, 'external_campaign_id', $externalCampaignId, 'form', true, false);
        }
        if (!is_null($externalName)) {
            Client::appendQuery($apiQuery, 'external_name', $externalName, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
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
     * @param string $adAccountId
     * @param string $externalCampaignId
     * @param string|\Revenexx\Omitted|null $campaignId
     * @param string|\Revenexx\Omitted|null $externalName
     * @param ?mixed $externalRefs
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsLinksCreate(string $adAccountId, string $externalCampaignId, string|\Revenexx\Omitted|null $campaignId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalName = \Revenexx\Omitted::Value, mixed $externalRefs = null, mixed $metadata = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/campaign-links'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['ad_account_id'] = $adAccountId;
        if ($campaignId !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_id'] = $campaignId;
        }
        $apiParams['external_campaign_id'] = $externalCampaignId;
        if ($externalName !== \Revenexx\Omitted::Value) {
            $apiParams['external_name'] = $externalName;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }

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
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsLinksDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/campaign-links/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_DELETE,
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsLinksGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/campaign-links/{id}'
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
     * @param string $id
     * @param ?string $adAccountId
     * @param string|\Revenexx\Omitted|null $campaignId
     * @param ?string $externalCampaignId
     * @param string|\Revenexx\Omitted|null $externalName
     * @param ?mixed $externalRefs
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsLinksUpdate(string $id, ?string $adAccountId = null, string|\Revenexx\Omitted|null $campaignId = \Revenexx\Omitted::Value, ?string $externalCampaignId = null, string|\Revenexx\Omitted|null $externalName = \Revenexx\Omitted::Value, mixed $externalRefs = null, mixed $metadata = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/campaign-links/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($adAccountId)) {
            $apiParams['ad_account_id'] = $adAccountId;
        }
        if ($campaignId !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_id'] = $campaignId;
        }
        if (!is_null($externalCampaignId)) {
            $apiParams['external_campaign_id'] = $externalCampaignId;
        }
        if ($externalName !== \Revenexx\Omitted::Value) {
            $apiParams['external_name'] = $externalName;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
